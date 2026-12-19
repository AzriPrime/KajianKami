@props(['province' => null, 'city' => null, 'required' => false])
@php
    $regions = [
        'Kalimantan Barat' => [],
        'Kalimantan Selatan' => ['Banjarmasin', 'Banjarbaru', 'Martapura'],
        'Kalimantan Tengah' => [],
        'Kalimantan Timur' => [],
        'Kalimantan Utara' => [],
    ];
    // Preserve an existing address when an organizer edits unrelated fields.
    if ($required && $province && $city && !in_array($city, $regions[$province] ?? [], true)) {
        $regions[$province][] = $city;
    }
    $selectedProvince = $required ? old('province', $province) : $province;
    $selectedCity = $required ? old('city', $city) : $city;
@endphp
<div data-region class="region-fields">
    <div>
        <label for="province">Provinsi{{ $required ? ' *' : '' }}</label>
        <select id="province" name="province" @required($required)
                @error('province') aria-invalid="true" aria-describedby="province-error" @enderror>
            <option value="">{{ $required ? 'Pilih provinsi' : 'Semua provinsi' }}</option>
            @foreach($regions as $name => $cities)
                <option value="{{ $name }}" @selected($name === $selectedProvince) @disabled($required && !$cities)>{{ $name }}</option>
            @endforeach
        </select>
        @error('province')<p id="province-error" class="text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="city">Kota{{ $required ? ' *' : '' }}</label>
        <select id="city" name="city" @required($required)
                @error('city') aria-invalid="true" aria-describedby="city-error" @enderror>
            <option value="">{{ $required ? 'Pilih kota' : 'Semua kota' }}</option>
            @foreach($regions as $name => $cities)
                @foreach($cities as $place)
                    <option value="{{ $place }}" data-province="{{ $name }}" @selected($place === $selectedCity)>{{ $place }}</option>
                @endforeach
            @endforeach
        </select>
        @error('city')<p id="city-error" class="text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <p data-region-note hidden aria-live="polite" class="text-sm text-slate-600">Pilihan kota baru tersedia untuk Kalimantan Selatan.</p>
</div>
@vite('resources/js/region.js')
