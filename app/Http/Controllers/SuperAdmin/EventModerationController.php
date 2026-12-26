<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\ModerationStatus;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class EventModerationController
{
    public function index(): View
    {
        return view('super.events.index', [
            'events' => Event::with('organizer')->orderByDesc('created_at')->paginate(15),
        ]);
    }

    public function hide(Request $request, int $event): RedirectResponse
    {
        $input = $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $this->transition($event, $request, ModerationStatus::Visible, ModerationStatus::Hidden, $input['reason']);
        $previousPath = (string) parse_url(url()->previous(), PHP_URL_PATH);
        if (str_starts_with($previousPath, '/kajian/')) {
            return redirect()->route('events.index')->with('status', 'Kegiatan disembunyikan.');
        }
        return back()->with('status', 'Kegiatan disembunyikan.');
    }

    public function unhide(Request $request, int $event): RedirectResponse
    {
        $this->transition($event, $request, ModerationStatus::Hidden, ModerationStatus::Visible, null);
        return back()->with('status', 'Kegiatan kembali terlihat jika memenuhi syarat publikasi.');
    }

    private function transition(int $id, Request $request, ModerationStatus $from, ModerationStatus $to, ?string $reason): void
    {
        DB::transaction(function () use ($id, $request, $from, $to, $reason): void {
            $event = Event::lockForUpdate()->findOrFail($id);
            abort_unless($event->moderation_status === $from, 403);
            $event->moderation_status = $to;
            $event->moderation_notes = $reason;
            $event->moderated_by = $request->user()->id;
            $event->moderated_at = now();
            $event->save();
            Log::info('event.moderation', ['event_id' => $event->id, 'actor_id' => $request->user()->id, 'to' => $to->value]);
        });
    }
}
