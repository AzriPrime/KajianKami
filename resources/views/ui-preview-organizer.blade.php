<x-layouts.dashboard title="Pratinjau organizer" area="Penyelenggara" :sections="['Dashboard', 'Profil organisasi', 'Verifikasi', 'Kegiatan']">
    <x-ui.badge tone="warning">Pratinjau lokal · belum final</x-ui.badge>
    <div class="space-y-2">
        <h1 class="text-3xl font-bold text-brand-900">Dashboard penyelenggara</h1>
        <p class="text-slate-700">Shell ini belum terhubung ke akun, organisasi, atau data kegiatan.</p>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-ui.card>
            <h2 class="text-lg font-semibold text-ink">Status organisasi</h2>
            <p class="mt-2 text-sm text-slate-600">Keadaan verifikasi akan ditampilkan setelah alur disetujui.</p>
        </x-ui.card>
        <x-ui.card>
            <h2 class="text-lg font-semibold text-ink">Kegiatan Anda</h2>
            <p class="mt-2 text-sm text-slate-600">Daftar kegiatan akan memakai data milik akun yang masuk.</p>
        </x-ui.card>
    </div>
    <x-ui.empty-state title="Belum ada data contoh">Tindakan dashboard belum aktif pada pratinjau lokal.</x-ui.empty-state>
</x-layouts.dashboard>
