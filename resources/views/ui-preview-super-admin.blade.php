<x-layouts.dashboard title="Pratinjau Super Admin" area="Super Admin" :sections="['Ringkasan', 'Verifikasi', 'Moderasi', 'Kategori', 'Akun']">
    <x-ui.badge tone="warning">Pratinjau lokal · belum final</x-ui.badge>
    <div class="space-y-2">
        <h1 class="text-3xl font-bold text-brand-900">Dashboard Super Admin</h1>
        <p class="text-slate-700">Shell ini tidak menampilkan dokumen privat atau data akun nyata.</p>
    </div>
    <x-ui.alert tone="warning">Antrian verifikasi, moderasi, dan audit tetap menunggu kontrak serta otorisasi backend.</x-ui.alert>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-ui.card>
            <h2 class="text-lg font-semibold text-ink">Verifikasi organisasi</h2>
            <p class="mt-2 text-sm text-slate-600">Ringkasan sintetis tanpa tautan dokumen.</p>
        </x-ui.card>
        <x-ui.card>
            <h2 class="text-lg font-semibold text-ink">Moderasi kegiatan</h2>
            <p class="mt-2 text-sm text-slate-600">Keputusan moderasi akan memerlukan alasan dan pencatatan tindakan.</p>
        </x-ui.card>
    </div>
</x-layouts.dashboard>
