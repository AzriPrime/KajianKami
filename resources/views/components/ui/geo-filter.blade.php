@props(['filters' => []])
<fieldset data-geo-filter class="space-y-3 rounded-lg border border-brand-100 p-3 sm:col-span-3">
    <legend class="px-1 text-sm font-medium text-brand-900">Cari dekat lokasi</legend>
    <input data-geo-lat name="near_lat" type="hidden" value="{{ $filters['near_lat'] ?? '' }}">
    <input data-geo-lon name="near_lon" type="hidden" value="{{ $filters['near_lon'] ?? '' }}">
    <div class="flex flex-wrap items-end gap-3">
        <button data-geo-current type="button" class="min-h-11 rounded-lg border border-brand-700 px-3 py-2 text-sm font-medium text-brand-800"><x-ui.icon name="map-pin"/>Gunakan lokasi perangkat</button>
        <label class="text-sm">Radius<select name="radius" class="mt-1 block min-h-11 w-full rounded-lg border border-slate-300 px-3">@foreach ([1, 5, 10, 25] as $km)<option value="{{ $km }}" @selected((int) ($filters['radius'] ?? 10) === $km)>{{ $km }} km</option>@endforeach</select></label>
    </div>
    <p data-geo-status role="status" aria-live="polite" class="text-sm text-slate-600">Izinkan lokasi perangkat untuk mencari kajian terdekat. Jika izin ditolak, filter kota tetap tersedia.</p>
</fieldset>
@vite('resources/js/geo.js')
