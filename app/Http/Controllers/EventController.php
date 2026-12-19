<?php

namespace App\Http\Controllers;

use App\Enums\ExecutionStatus;
use App\Enums\PublicationStatus;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Organizer;
use App\Support\EventInput;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class EventController
{
    public function index(Request $request): View
    {
        $organizer = $request->user()->organizer()->first();
        $events = Event::with('categories')
            ->where('organizer_id', $organizer?->id ?? 0)
            ->orderByDesc('starts_at')->paginate(15);

        return view('admin.events.index', compact('events', 'organizer'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Event::class);
        return view('admin.events.form', [
            'event' => null,
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $input = $request->safe()->except(['poster', 'category_ids']);
        $ids = $request->validated('category_ids', []);
        $input = EventInput::normalize($input);
        $poster = $request->file('poster')?->store('public-candidates/posters', 'media');

        try {
            $event = DB::transaction(function () use ($request, $input, $ids, $poster): Event {
                $organizer = Organizer::where('user_id', $request->user()->id)->lockForUpdate()->firstOrFail();
                Gate::authorize('create', Event::class);
                EventInput::assertCategories($ids);
                $event = (new Event())->forceFill(array_merge($input, [
                    'organizer_id' => $organizer->id,
                    'slug' => Str::slug($input['title']).'-'.Str::lower(Str::random(8)),
                    'poster_path' => $poster,
                ]));
                $event->save();
                $event->categories()->sync($ids);
                return $event;
            });
        } catch (Throwable $error) {
            if ($poster) {
                Storage::disk('media')->delete($poster);
            }
            throw $error;
        }

        return redirect()->route('admin.events.show', $event)->with('status', 'Draft kegiatan dibuat.');
    }

    public function show(Request $request, int $event): View
    {
        return view('admin.events.show', ['event' => $this->own($request, $event)->load('categories')]);
    }

    public function edit(Request $request, int $event): View
    {
        $model = $this->own($request, $event)->load('categories');
        Gate::authorize('update', $model);
        $categories = Category::where('is_active', true)
            ->orWhereHas('events', fn ($query) => $query->whereKey($model->id))
            ->orderBy('name')->get();

        return view('admin.events.form', ['event' => $model, 'categories' => $categories]);
    }

    public function update(UpdateEventRequest $request, int $event): RedirectResponse
    {
        $input = EventInput::normalize($request->safe()->except(['poster', 'category_ids']));
        $ids = $request->validated('category_ids', []);
        $poster = $request->file('poster')?->store('public-candidates/posters', 'media');

        try {
            DB::transaction(function () use ($request, $event, $input, $ids, $poster): void {
                $model = $this->own($request, $event, true);
                Gate::authorize('update', $model);
                EventInput::assertCategories($ids, $model);
                if ($poster) {
                    $input['poster_path'] = $poster;
                }
                $model->forceFill($input);
                if ($model->publication_status === PublicationStatus::Published) {
                    EventInput::assertPublishable($model);
                }
                $model->save();
                $model->categories()->sync($ids);
            });
        } catch (Throwable $error) {
            if ($poster) {
                Storage::disk('media')->delete($poster);
            }
            throw $error;
        }

        return redirect()->route('admin.events.show', $event)->with('status', 'Kegiatan diperbarui.');
    }

    public function destroy(Request $request, int $event): RedirectResponse
    {
        DB::transaction(function () use ($request, $event): void {
            $model = $this->own($request, $event, true);
            Gate::authorize('delete', $model);
            $model->delete();
        });
        return redirect()->route('admin.events.index')->with('status', 'Kegiatan dihapus dari daftar.');
    }

    public function publish(Request $request, int $event): RedirectResponse
    {
        DB::transaction(function () use ($request, $event): void {
            $model = $this->own($request, $event, true);
            Gate::authorize('publish', $model);
            EventInput::assertPublishable($model);
            $model->publication_status = PublicationStatus::Published;
            $model->published_at = now();
            $model->save();
        });
        return $this->back($event, 'Kegiatan dipublikasikan.');
    }

    public function unpublish(Request $request, int $event): RedirectResponse
    {
        DB::transaction(function () use ($request, $event): void {
            $model = $this->own($request, $event, true);
            Gate::authorize('unpublish', $model);
            $model->publication_status = PublicationStatus::Draft;
            $model->published_at = null;
            $model->save();
        });
        return $this->back($event, 'Kegiatan kembali menjadi draft.');
    }

    public function status(Request $request, int $event): RedirectResponse
    {
        $input = $request->validate([
            'event_status' => ['required', Rule::enum(ExecutionStatus::class)],
            'starts_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
        ]);
        DB::transaction(function () use ($request, $event, $input): void {
            $model = $this->own($request, $event, true);
            Gate::authorize('changeStatus', $model);
            $from = $model->event_status;
            $to = ExecutionStatus::from($input['event_status']);
            $allowed = match ($from) {
                ExecutionStatus::Scheduled => in_array($to, [ExecutionStatus::Postponed, ExecutionStatus::Canceled, ExecutionStatus::Completed], true),
                ExecutionStatus::Postponed => in_array($to, [ExecutionStatus::Scheduled, ExecutionStatus::Canceled], true),
                default => false,
            };
            abort_unless($allowed, 403);
            if ($to === ExecutionStatus::Completed && $model->starts_at->isFuture()) {
                throw ValidationException::withMessages(['event_status' => 'Kegiatan belum dimulai.']);
            }
            if ($from === ExecutionStatus::Postponed && $to === ExecutionStatus::Scheduled) {
                if (empty($input['starts_at'])) {
                    throw ValidationException::withMessages(['starts_at' => 'Jadwal baru wajib diisi.']);
                }
                $dates = EventInput::normalize(['starts_at' => $input['starts_at'], 'ends_at' => $input['ends_at'] ?? null]);
                $model->starts_at = $dates['starts_at'];
                $model->ends_at = $dates['ends_at'];
            }
            $model->event_status = $to;
            $model->save();
        });

        return $this->back($event, 'Status pelaksanaan diperbarui.');
    }

    private function own(Request $request, int $id, bool $lock = false): Event
    {
        $organizer = $request->user()->organizer()->first();
        abort_unless($organizer, 404);
        $query = Event::where('organizer_id', $organizer->id)->with('organizer');
        return ($lock ? $query->lockForUpdate() : $query)->findOrFail($id);
    }

    private function back(int $id, string $message): RedirectResponse
    {
        return redirect()->route('admin.events.show', $id)->with('status', $message);
    }
}
