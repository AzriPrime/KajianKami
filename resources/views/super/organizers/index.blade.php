<x-layouts.dashboard title="Antrian verifikasi" area="Super Admin" :sections="['Ringkasan', 'Verifikasi', 'Moderasi', 'Kategori', 'Akun']">
    <h1 class="text-3xl font-bold text-brand-900">Antrian verifikasi</h1>
    @forelse ($organizers as $organizer)
        <x-ui.card>
            <h2 class="text-lg font-semibold">{{ $organizer->name }}</h2>
            <p class="text-sm text-slate-600">{{ $organizer->city }} · {{ $organizer->user->name }}</p>
            <a href="{{ route('super.organizers.show', $organizer) }}" class="mt-3 inline-block text-sm font-semibold text-brand-700 underline">Tinjau</a>
        </x-ui.card>
    @empty
        <x-ui.empty-state title="Tidak ada pengajuan">Pengajuan baru akan tampil di sini.</x-ui.empty-state>
    @endforelse
    {{ $organizers->links() }}
</x-layouts.dashboard>
