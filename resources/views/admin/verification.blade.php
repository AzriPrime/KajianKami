<x-layouts.dashboard title="Verifikasi" area="Penyelenggara" :sections="['Dashboard', 'Profil organisasi', 'Verifikasi', 'Kegiatan']">
    <h1 class="text-3xl font-bold text-brand-900">Verifikasi organisasi</h1>
    @if (! $organizer)
        <x-ui.empty-state title="Profil belum dibuat">Buat profil organisasi sebelum mengajukan verifikasi.</x-ui.empty-state>
    @else
        @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
        <x-ui.alert>Status: {{ $organizer->verification_status->value }}. @if ($organizer->verification_notes) Alasan: {{ $organizer->verification_notes }} @endif</x-ui.alert>
        @if ($organizer->verification_status->value === 'verified')
            <x-ui.card>
                <h2 class="mb-2"><x-ui.icon name="shield-check"/> Organisasi terverifikasi</h2>
                <p>{{ $organizer->name }} dapat menerbitkan kajian untuk jemaah.</p>
                <x-ui.button class="mt-5" :href="route('admin.events.index')">Kelola kegiatan</x-ui.button>
            </x-ui.card>
        @endif
        @if ($errors->has('evidence')) <x-ui.alert tone="danger">{{ $errors->first('evidence') }}</x-ui.alert> @endif
        @if (in_array($organizer->verification_status->value, ['pending', 'rejected'], true) && ! $organizer->verification_submitted_at)
            <x-ui.card>
                <form method="POST" action="{{ route('admin.verification.submit') }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
                    @csrf
                    @if(config('demo.enabled'))
                        <div class="sm:col-span-2"><x-ui.alert>Untuk demo, sistem otomatis menyertakan contoh Kartu Tanda Penduduk dan Surat Keputusan Takmir Masjid. Lengkapi tautan peta untuk mengajukan verifikasi.</x-ui.alert></div>
                    @else
                    <div class="sm:col-span-2"><x-ui.alert tone="warning">Selama uji coba, gunakan dokumen contoh. Jangan unggah dokumen asli.</x-ui.alert></div>
                    <x-ui.field name="ktp" type="file" label="Kartu Tanda Penduduk" accept=".jpg,.jpeg,.png" />
                    <x-ui.field name="sk_takmir" type="file" label="Surat Keputusan Takmir Masjid" accept=".pdf,.jpg,.jpeg,.png" />
                    @endif
                    <div class="sm:col-span-2"><x-ui.field name="google_maps_url" type="url" label="Tautan Google Maps" :value="$organizer->google_maps_url" /></div>
                    <div class="sm:col-span-2"><x-ui.button type="submit">Ajukan verifikasi</x-ui.button></div>
                </form>
            </x-ui.card>
        @elseif ($organizer->verification_submitted_at && $organizer->verification_status->value === 'pending')
            <x-ui.alert>Pengajuan sedang menunggu review Super Admin.</x-ui.alert>
        @endif
    @endif
</x-layouts.dashboard>
