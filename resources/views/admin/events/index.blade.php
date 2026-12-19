<x-layouts.dashboard title="Kegiatan" area="Penyelenggara" :sections="['Dashboard', 'Profil organisasi', 'Verifikasi', 'Kegiatan']">
    <div class="flex flex-wrap items-center justify-between gap-4"><div><h1 class="text-3xl font-bold text-brand-900">Kegiatan saya</h1><p class="text-sm text-slate-600">Buat draft, atur jadwal, lalu publikasikan setelah organisasi terverifikasi.</p></div><a href="{{ route('admin.events.create') }}" class="rounded-lg bg-brand-800 px-4 py-3 text-white">Buat kegiatan</a></div>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    <x-ui.card>
        @forelse ($events as $event)
            <article class="border-b border-slate-200 py-4 last:border-0"><a class="font-semibold text-brand-900 underline" href="{{ route('admin.events.show', $event) }}">{{ $event->title }}</a><p class="text-sm text-slate-600">{{ $event->starts_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA · {{ $event->publication_status->value }} · {{ $event->event_status->value }} · {{ $event->moderation_status->value }}</p></article>
        @empty <x-ui.empty-state title="Belum ada kegiatan">Mulai dengan membuat draft kegiatan pertama.</x-ui.empty-state> @endforelse
        {{ $events->links() }}
    </x-ui.card>
</x-layouts.dashboard>
