<x-layouts.dashboard title="Moderasi kegiatan" area="Super Admin" :sections="['Dashboard', 'Verifikasi organisasi', 'Moderasi kegiatan', 'Kategori', 'Akun']">
    <h1 class="text-3xl font-bold text-brand-900">Moderasi kegiatan</h1>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    <x-ui.card>
        @forelse ($events as $event)
            <article class="border-b border-slate-200 py-4 last:border-0"><h2 class="font-semibold">{{ $event->title }}</h2><p class="text-sm text-slate-600">{{ $event->organizer->name }} · {{ $event->publication_status->value }} · {{ $event->moderation_status->value }}</p>
                @if ($event->poster_path) <img class="mt-2 max-h-28 rounded-lg" src="{{ route('super.media.poster', $event) }}" alt="Poster {{ $event->title }}"> @endif
                @if ($event->moderation_status === \App\Enums\ModerationStatus::Visible)
                    <form method="POST" action="{{ route('super.events.hide', $event) }}" class="mt-3 flex flex-wrap gap-2">@csrf @method('PATCH')<input name="reason" required maxlength="2000" aria-label="Alasan sembunyikan" placeholder="Alasan sembunyikan" class="rounded-lg border border-slate-300 px-3 py-2"><x-ui.button type="submit">Sembunyikan</x-ui.button></form>
                @else
                    <p class="text-sm text-rose-700">Alasan: {{ $event->moderation_notes }}</p><form method="POST" action="{{ route('super.events.unhide', $event) }}">@csrf @method('PATCH')<x-ui.button type="submit">Tampilkan kembali</x-ui.button></form>
                @endif
            </article>
        @empty <x-ui.empty-state title="Belum ada kegiatan">Kegiatan baru akan tampil di sini.</x-ui.empty-state> @endforelse
        {{ $events->links() }}
    </x-ui.card>
</x-layouts.dashboard>
