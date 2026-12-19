<x-layouts.dashboard title="Profil organisasi" area="Penyelenggara" :sections="['Dashboard', 'Profil organisasi', 'Verifikasi', 'Kegiatan']">
    <div class="space-y-2">
        <h1 class="text-3xl font-bold text-brand-900">Profil organisasi</h1>
        <p class="text-sm text-slate-600">Satu akun hanya dapat memiliki satu organisasi. Slug tidak berubah setelah dibuat.</p>
    </div>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    @if ($organizer)
        <x-ui.alert>Verifikasi: {{ $organizer->verification_status->value }}. Perubahan identitas, alamat, lokasi atau bukti membatalkan persetujuan aktif dan memerlukan pengajuan ulang.</x-ui.alert>
        @if ($organizer->logo_path) <img class="max-h-32 rounded-xl" src="{{ route('admin.media.logo') }}" alt="Logo {{ $organizer->name }}"> @endif
    @endif
    <x-ui.card>
        <form method="POST" action="{{ $organizer ? route('admin.organizer.update') : route('admin.organizer.store') }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @if ($organizer) @method('PATCH') @endif
            <h2 class="form-title">Identitas organisasi</h2>
            <x-ui.field name="name" label="Nama organisasi" :value="$organizer?->name" required />
            <div class="space-y-1.5"><label for="type" class="block text-sm font-medium">Jenis organisasi</label><select id="type" name="type" required class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3"><option value="">Pilih jenis</option>@foreach (['masjid' => 'Masjid', 'majelis_taklim' => 'Majelis Taklim', 'komunitas' => 'Komunitas'] as $value => $label)<option value="{{ $value }}" @selected(old('type', $organizer?->type) === $value)>{{ $label }}</option>@endforeach</select>@error('type')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <h2 class="form-title">Alamat dan kontak</h2>
            <x-ui.region :province="$organizer?->province" :city="$organizer?->city" :required="true" />
            <x-ui.field name="district" label="Kecamatan" :value="$organizer?->district" />
            <x-ui.field name="contact" label="Kontak" :value="$organizer?->contact" />
            <div class="sm:col-span-2 space-y-1.5"><label for="address" class="block text-sm font-medium">Alamat</label><textarea id="address" name="address" required rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address', $organizer?->address) }}</textarea>@error('address')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <div class="sm:col-span-2 space-y-1.5"><label for="description" class="block text-sm font-medium">Deskripsi</label><textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description', $organizer?->description) }}</textarea></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_contact_public" value="1" @checked(old('is_contact_public', $organizer?->is_contact_public))> Tampilkan kontak secara publik</label>
            <h2 class="form-title">Gambar profil dan lokasi</h2>
            <x-ui.field name="logo" type="file" label="Foto masjid atau logo (JPG/PNG/WebP, maksimal 2 MB)" hint="Gambar ini tampil pada kartu kajian dan profil. Gunakan foto mendatar dengan masjid di tengah." accept=".jpg,.jpeg,.png,.webp" />
            <x-ui.field name="latitude" label="Lintang masjid" :value="$organizer?->latitude" />
            <x-ui.field name="longitude" label="Bujur masjid" :value="$organizer?->longitude" />
            <div class="sm:col-span-2"><x-ui.field name="google_maps_url" type="url" label="Tautan Google Maps" :value="$organizer?->google_maps_url" /></div>
            @if ($organizer)
                <div class="sm:col-span-2"><x-ui.alert tone="warning">Selama uji coba, gunakan dokumen contoh. Jangan unggah dokumen asli.</x-ui.alert></div>
                <x-ui.field name="ktp" type="file" label="Kartu Tanda Penduduk (JPG/PNG, maksimal 2 MB)" accept=".jpg,.jpeg,.png" />
                <x-ui.field name="sk_takmir" type="file" label="Surat Keputusan Takmir Masjid (PDF/JPG/PNG, maksimal 5 MB)" accept=".pdf,.jpg,.jpeg,.png" />
            @endif
            <div class="sm:col-span-2"><x-ui.button type="submit">{{ $organizer ? 'Simpan perubahan' : 'Buat organisasi' }}</x-ui.button></div>
        </form>
    </x-ui.card>
</x-layouts.dashboard>
