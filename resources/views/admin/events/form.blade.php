<x-layouts.dashboard :title="$event ? 'Edit kegiatan' : 'Buat kegiatan'" area="Penyelenggara" :sections="['Dashboard', 'Profil organisasi', 'Verifikasi', 'Kegiatan']">
    <h1 class="text-3xl font-bold text-brand-900">{{ $event ? 'Edit kegiatan' : 'Buat kegiatan' }}</h1>
    <x-ui.card>
        <form method="POST" action="{{ $event ? route('admin.events.update', $event) : route('admin.events.store') }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
            @csrf @if ($event) @method('PATCH') @endif
            <h2 class="form-title">Informasi kegiatan</h2>
            <x-ui.field name="title" label="Judul" :value="$event?->title" required />
            <x-ui.field name="theme" label="Tema" :value="$event?->theme" />
            <x-ui.field name="speaker" label="Pemateri" :value="$event?->speaker" />
            <div class="sm:col-span-2 space-y-1"><label for="description" class="block text-sm font-medium">Deskripsi</label><textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description', $event?->description) }}</textarea>@error('description')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <h2 class="form-title">Jadwal dan lokasi</h2>
            <x-ui.field name="starts_at" type="datetime-local" label="Mulai (WITA)" :value="$event?->starts_at?->timezone('Asia/Makassar')->format('Y-m-d\TH:i')" required />
            <x-ui.field name="ends_at" type="datetime-local" label="Selesai (WITA)" :value="$event?->ends_at?->timezone('Asia/Makassar')->format('Y-m-d\TH:i')" />
            <div class="space-y-1"><label for="mode" class="block text-sm font-medium">Mode</label><select id="mode" name="mode" required class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3"><option value="">Pilih mode</option>@foreach (['offline' => 'Offline', 'online' => 'Online', 'hybrid' => 'Hybrid'] as $value => $label)<option value="{{ $value }}" @selected(old('mode', $event?->mode) === $value)>{{ $label }}</option>@endforeach</select>@error('mode')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <x-ui.field name="venue" label="Tempat fisik" :value="$event?->venue" />
            <x-ui.field name="map_url" type="url" label="Tautan peta" :value="$event ? $event->map_url : auth()->user()->organizer?->google_maps_url" />
            <x-ui.field name="latitude" type="number" label="Lintang lokasi kegiatan (opsional; kosong = lokasi organisasi)" :value="$event?->latitude" step="0.000001" min="-90" max="90" />
            <x-ui.field name="longitude" type="number" label="Bujur lokasi kegiatan (opsional)" :value="$event?->longitude" step="0.000001" min="-180" max="180" />
            <x-ui.field name="online_url" type="url" label="Tautan online" :value="$event?->online_url" />
            <h2 class="form-title">Kontak jemaah</h2>
            <x-ui.field name="contact" label="Kontak kegiatan" :value="$event ? $event->contact : auth()->user()->organizer?->contact" />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_contact_public" value="1" @checked(old('is_contact_public', $event?->is_contact_public))> Tampilkan kontak kegiatan</label>
            <h2 class="form-title">Poster dan kategori</h2>
            <x-ui.field name="poster" type="file" label="Poster (JPG/PNG/WebP, maksimal 5 MB)" accept=".jpg,.jpeg,.png,.webp" />
            <fieldset class="sm:col-span-2"><legend class="mb-2 text-sm font-medium">Kategori</legend><div class="flex flex-wrap gap-4">@foreach ($categories as $category)<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked(in_array($category->id, old('category_ids', $event?->categories->pluck('id')->all() ?? [])))> {{ $category->name }}@unless($category->is_active) (nonaktif)@endunless</label>@endforeach</div>@error('category_ids')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror</fieldset>
            <div class="sm:col-span-2">
                @if($event?->publication_status === \App\Enums\PublicationStatus::Published)
                    <p class="mb-3 text-sm">Kegiatan ini sudah diterbitkan. Perubahan langsung berlaku setelah disimpan.</p>
                    <x-ui.button type="submit">Simpan perubahan</x-ui.button>
                @else
                    <x-ui.button type="submit">Simpan draft</x-ui.button>
                @endif
            </div>
        </form>
    </x-ui.card>
</x-layouts.dashboard>
