<x-layouts.dashboard :title="$event->title" area="Penyelenggara" :sections="['Dashboard', 'Profil organisasi', 'Verifikasi', 'Kegiatan']">
    <h1 class="text-3xl font-bold text-brand-900">{{ $event->title }}</h1>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    <x-ui.card>
        <p class="text-sm text-slate-600">{{ $event->starts_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA · {{ $event->mode }} · {{ $event->event_status->value }}</p>
        <p class="mt-3">Publikasi: {{ $event->publication_status->value }} · Moderasi: {{ $event->moderation_status->value }}</p>
        @if ($event->moderation_notes) <p class="mt-2 text-sm text-rose-700">Alasan moderasi: {{ $event->moderation_notes }}</p> @endif
        <p class="mt-3 whitespace-pre-wrap">{{ $event->description }}</p>
        @if ($event->poster_path) <img class="mt-4 max-h-64 rounded-xl" src="{{ route('admin.media.poster', $event) }}" alt="Poster {{ $event->title }}"> @endif
        @can('update', $event)<a class="mt-4 inline-block text-brand-800 underline" href="{{ route('admin.events.edit', $event) }}">Edit kegiatan</a>@endcan
    </x-ui.card>
    <div class="flex flex-wrap gap-3">
        @can('publish', $event)<form method="POST" action="{{ route('admin.events.publish', $event) }}">@csrf @method('PATCH')<x-ui.button type="submit">Publikasikan</x-ui.button></form>@endcan
        @can('unpublish', $event)<form method="POST" action="{{ route('admin.events.unpublish', $event) }}">@csrf @method('PATCH')<x-ui.button type="submit">Kembali ke draft</x-ui.button></form>@endcan
        @can('delete', $event)<form method="POST" action="{{ route('admin.events.destroy', $event) }}">@csrf @method('DELETE')<x-ui.button type="submit">Hapus kegiatan</x-ui.button></form>@endcan
    </div>
    @can('changeStatus', $event)
        <x-ui.card><h2 class="mb-3 text-xl font-semibold">Status pelaksanaan</h2><form method="POST" action="{{ route('admin.events.status', $event) }}" class="grid gap-3 sm:grid-cols-2">@csrf @method('PATCH')<select name="event_status" class="rounded-lg border border-slate-300 p-3"><option value="postponed">Ditunda</option><option value="scheduled">Dijadwalkan kembali</option><option value="canceled">Dibatalkan</option><option value="completed">Selesai</option></select><x-ui.field name="starts_at" type="datetime-local" label="Mulai baru (WITA, jika dijadwalkan kembali)" /><x-ui.field name="ends_at" type="datetime-local" label="Selesai baru (WITA)" /><div><x-ui.button type="submit">Simpan status</x-ui.button></div></form></x-ui.card>
    @endcan
</x-layouts.dashboard>
