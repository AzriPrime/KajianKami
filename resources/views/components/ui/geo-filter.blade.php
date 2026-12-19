@props(['filters' => []])
<fieldset data-geo-filter class="space-y-3 rounded-lg border border-brand-100 p-3 sm:col-span-3">
    <legend class="px-1 text-sm font-medium text-brand-900">Cari dekat lokasi</legend>
    <div class="grid gap-3 sm:grid-cols-3">
        <label class="text-sm">Lintang<input data-geo-lat name="near_lat" type="number" step="any" min="-90" max="90" value="{{ $filters['near_lat'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 p-3"></label>
        <label class="text-sm">Bujur<input data-geo-lon name="near_lon" type="number" step="any" min="-180" max="180" value="{{ $filters['near_lon'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 p-3"></label>
        <label class="text-sm">Radius<select name="radius" class="mt-1 w-full rounded-lg border border-slate-300 p-3">@foreach ([1, 5, 10, 25] as $km)<option value="{{ $km }}" @selected((int) ($filters['radius'] ?? 10) === $km)>{{ $km }} km</option>@endforeach</select></label>
    </div>
    <button data-geo-current type="button" class="rounded-lg border border-brand-700 px-3 py-2 text-sm font-medium text-brand-800"><x-ui.icon name="map-pin"/>Gunakan lokasi perangkat</button>
    <p data-geo-status role="status" aria-live="polite" class="text-sm text-slate-600">Isi koordinat manual, atau izinkan lokasi perangkat. Jika izin ditolak, filter kota tetap tersedia.</p>
</fieldset>
@vite('resources/js/geo.js')
