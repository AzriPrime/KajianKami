<x-layouts.dashboard title="Dashboard penyelenggara" area="Penyelenggara" :sections="['Dashboard', 'Profil organisasi', 'Verifikasi', 'Kegiatan']">
    <div class="welcome"><h1 class="text-3xl font-bold text-brand-900">Selamat datang, {{ auth()->user()->name }}</h1></div>
    @php $organizer = auth()->user()->organizer()->first(); @endphp
    @if ($organizer?->verification_status?->value !== 'verified')
        <x-ui.alert>Lengkapi profil organisasi dan verifikasi sebelum menerbitkan kegiatan.</x-ui.alert>
    @endif
    <div class="metrics grid gap-4 sm:grid-cols-3"><x-ui.card><p class="text-sm text-slate-600">Organisasi</p><p class="text-xl font-semibold">{{ $organizer?->name ?? 'Belum dibuat' }}</p></x-ui.card><x-ui.card><p class="text-sm text-slate-600">Verifikasi</p><p class="text-xl font-semibold">{{ match ($organizer?->verification_status?->value) { 'verified' => 'Terverifikasi', 'pending' => $organizer->verification_submitted_at ? 'Menunggu' : 'Belum diajukan', 'rejected' => 'Ditolak', 'suspended' => 'Ditangguhkan', default => 'Belum diajukan' } }}</p></x-ui.card><x-ui.card><p class="text-sm text-slate-600">Kegiatan</p><p class="text-xl font-semibold">{{ $organizer?->events()->count() ?? 0 }}</p></x-ui.card></div>
    <div class="shortcuts flex flex-wrap gap-3"><a class="text-brand-800 underline" href="{{ route('admin.organizer.show') }}">Kelola profil</a><a class="text-brand-800 underline" href="{{ route('admin.verification.show') }}">Lihat verifikasi</a><a class="text-brand-800 underline" href="{{ route('admin.events.index') }}">Kelola kegiatan</a></div>
</x-layouts.dashboard>
