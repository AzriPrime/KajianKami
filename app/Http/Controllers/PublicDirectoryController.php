<?php

namespace App\Http\Controllers;

use App\Enums\OrganizerType;
use App\Models\Category;
use App\Models\Event;
use App\Models\Organizer;
use App\Support\GeoFilter;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PublicDirectoryController
{
    public function home(): View
    {
        return view('public.home', [
            'mosqueCount' => Organizer::publicEligible()->where('type', OrganizerType::Masjid->value)->count(),
            'eventCount' => Event::publicEligible()->count(),
            'events' => Event::publicEligible()->upcoming()->with('organizer')->orderBy('starts_at')->limit(6)->get(),
        ]);
    }

    public function mosques(Request $request): View
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            ...GeoFilter::rules(),
        ]);
        $filters = $validator->fails() ? [] : $validator->validated();
        $query = Organizer::publicEligible()->where('type', OrganizerType::Masjid->value);
        if (filled($filters['q'] ?? null)) {
            $query->where('name', 'ilike', '%'.addcslashes($filters['q'], '%_').'%' );
        }
        foreach (['province', 'city'] as $key) {
            if (filled($filters[$key] ?? null)) {
                $query->where($key, 'ilike', $filters[$key]);
            }
        }
        $geo = ! $validator->fails() && GeoFilter::active($filters);
        if ($geo) {
            $query->select('organizers.*');
            GeoFilter::apply($query, $filters, 'organizers.latitude', 'organizers.longitude');
        }
        return view('public.mosques.index', [
            'mosques' => $validator->fails() ? $this->empty($request) : $query->orderBy($geo ? 'id' : 'name')->paginate(12)->withQueryString(),
            'filters' => $request->only('q', 'province', 'city', 'near_lat', 'near_lon', 'radius'),
            'filterErrors' => $validator->errors(),
            'geoActive' => $geo,
        ]);
    }

    public function mosque(string $slug): View
    {
        $mosque = Organizer::publicEligible()->where('type', OrganizerType::Masjid->value)->where('slug', $slug)->firstOrFail();
        return view('public.mosques.show', [
            'mosque' => $mosque,
            'events' => $mosque->events()->publicEligible()->orderBy('starts_at')->paginate(12),
        ]);
    }

    public function events(Request $request): View
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:150'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'page' => ['nullable', 'integer', 'min:1'],
            ...GeoFilter::rules(),
        ]);
        $filters = $validator->fails() ? [] : $validator->validated();
        $query = Event::publicEligible()->with(['organizer', 'categories']);
        if (filled($filters['q'] ?? null)) {
            $term = '%'.addcslashes($filters['q'], '%_').'%';
            $query->where(fn ($q) => $q->where('title', 'ilike', $term)->orWhere('theme', 'ilike', $term)->orWhere('speaker', 'ilike', $term));
        }
        foreach (['province', 'city'] as $key) {
            if (filled($filters[$key] ?? null)) {
                $query->whereHas('organizer', fn ($q) => $q->where($key, 'ilike', $filters[$key]));
            }
        }
        if (filled($filters['category'] ?? null)) {
            $query->whereHas('categories', fn ($q) => $q->where('slug', $filters['category']));
        }
        if (filled($filters['date_from'] ?? null)) {
            $query->where('starts_at', '>=', Carbon::parse($filters['date_from'], 'Asia/Makassar')->startOfDay()->utc());
        }
        if (filled($filters['date_to'] ?? null)) {
            $query->where('starts_at', '<=', Carbon::parse($filters['date_to'], 'Asia/Makassar')->endOfDay()->utc());
        }
        $geo = ! $validator->fails() && GeoFilter::active($filters);
        if ($geo) {
            $query->join('organizers as geo_organizers', 'geo_organizers.id', '=', 'events.organizer_id')
                ->select('events.*')->whereIn('events.mode', ['offline', 'hybrid']);
            GeoFilter::apply($query, $filters, 'COALESCE(events.latitude, geo_organizers.latitude)', 'COALESCE(events.longitude, geo_organizers.longitude)');
        }
        return view('public.events.index', [
            'events' => $validator->fails() ? $this->empty($request) : $query->orderBy($geo ? 'events.id' : 'starts_at')->paginate(12)->withQueryString(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'filters' => $request->only('q', 'province', 'city', 'category', 'date_from', 'date_to', 'near_lat', 'near_lon', 'radius'),
            'filterErrors' => $validator->errors(),
            'geoActive' => $geo,
        ]);
    }

    public function event(string $slug): View
    {
        return view('public.events.show', [
            'event' => Event::publicEligible()->with(['organizer', 'categories'])->where('slug', $slug)->firstOrFail(),
        ]);
    }

    private function empty(Request $request): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, 12, 1, ['path' => $request->url()]);
    }
}
