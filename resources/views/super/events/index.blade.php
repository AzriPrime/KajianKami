<x-layouts.dashboard title="Moderasi kegiatan" area="Super Admin" :sections="['Dashboard', 'Verifikasi organisasi', 'Moderasi kegiatan', 'Kategori', 'Akun']">
    <h1 class="text-3xl font-bold text-brand-900">Moderasi kegiatan</h1>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
        @forelse ($events as $event)
            @php
                $isVisible = $event->moderation_status === \App\Enums\ModerationStatus::Visible;
                $thumb = $event->poster_path
                    ? route('super.media.poster', $event)
                    : ($event->organizer->logo_path ? route('super.media.logo', $event->organizer) : asset('images/masjid.webp'));
            @endphp
            <button
                type="button"
                data-open-dialog="event-modal-{{ $event->id }}"
                style="display: flex; align-items: center; gap: 0.85rem; width: 100%; padding: 0.65rem 0.9rem; border-radius: 0.75rem; border: 1px solid #d6d3cb; background: #fff; text-align: left; cursor: pointer;">
                <img
                    src="{{ $thumb }}"
                    alt="Gambar {{ $event->title }}"
                    loading="lazy"
                    style="width: 4.5rem; height: 3.15rem; object-fit: cover; border-radius: 0.45rem; flex-shrink: 0; background: #f2efe9;">
                <span style="min-width: 0; flex: 1; display: flex; flex-direction: column; gap: 0.15rem;">
                    <strong style="font-size: 0.95rem; color: #2f2a22; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $event->title }}</strong>
                    <span style="font-size: 0.82rem; color: #5f584d; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $event->organizer->name }}@if($event->speaker) · {{ $event->speaker }}@endif · {{ $event->starts_at->timezone('Asia/Makassar')->locale('id')->translatedFormat('D, j M Y · H:i') }} WITA
                    </span>
                </span>
                <span style="display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0;">
                    <span style="font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.6rem; border-radius: 999px; {{ $isVisible ? 'background: #e6f4ea; color: #1e6b3a;' : 'background: #fdecec; color: #a12727;' }}">
                        {{ $isVisible ? 'Terlihat' : 'Disembunyikan' }}
                    </span>
                    <span style="font-size: 0.8rem; color: #5f584d;">Moderasi</span>
                </span>
            </button>

            <dialog
                id="event-modal-{{ $event->id }}"
                style="position: fixed; inset: 0; margin: auto; width: min(92vw, 32rem); max-height: 90vh; overflow: auto; border: 1px solid #d6d3cb; border-radius: 1rem; padding: 1.25rem; background: #fff; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 0.85rem;">
                    <div style="min-width: 0;">
                        <h2 style="font-size: 1.15rem; font-weight: 700; color: #2f2a22; margin: 0;">{{ $event->title }}</h2>
                        <p style="font-size: 0.85rem; color: #5f584d; margin: 0.2rem 0 0;">{{ $event->organizer->name }} · {{ $event->publication_status->value }} · {{ $event->moderation_status->value }}</p>
                    </div>
                    <button
                        type="button"
                        data-close-dialog
                        aria-label="Tutup"
                        style="border: 0; background: transparent; font-size: 1.4rem; line-height: 1; color: #5f584d; cursor: pointer; padding: 0.1rem 0.35rem;">&times;</button>
                </div>

                @if ($event->poster_path)
                    <img src="{{ route('super.media.poster', $event) }}" alt="Poster {{ $event->title }}" style="width: 100%; max-height: 16rem; object-fit: contain; border-radius: 0.65rem; background: #f5f3ee; margin-bottom: 0.9rem;">
                @endif

                @if ($isVisible)
                    <form method="POST" action="{{ route('super.events.hide', $event) }}" style="display: flex; flex-direction: column; gap: 0.65rem;">
                        @csrf
                        @method('PATCH')
                        <label for="reason-{{ $event->id }}" style="font-size: 0.875rem; font-weight: 600; color: #2f2a22;">Alasan sembunyikan / take down</label>
                        <textarea id="reason-{{ $event->id }}" name="reason" required maxlength="2000" rows="3" placeholder="Tuliskan alasan take down kegiatan…" class="w-full rounded-lg border border-slate-300 p-2"></textarea>
                        <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                            <button type="button" data-close-dialog style="padding: 0.55rem 1rem; border-radius: 0.5rem; border: 1px solid #d6d3cb; background: #fff; color: #2f2a22; font-size: 0.875rem; cursor: pointer;">Batal</button>
                            <x-ui.button type="submit">Sembunyikan</x-ui.button>
                        </div>
                    </form>
                @else
                    <p style="font-size: 0.875rem; color: #a12727; margin: 0 0 0.85rem;"><strong>Alasan:</strong> {{ $event->moderation_notes }}</p>
                    <form method="POST" action="{{ route('super.events.unhide', $event) }}" style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                        @csrf
                        @method('PATCH')
                        <button type="button" data-close-dialog style="padding: 0.55rem 1rem; border-radius: 0.5rem; border: 1px solid #d6d3cb; background: #fff; color: #2f2a22; font-size: 0.875rem; cursor: pointer;">Batal</button>
                        <x-ui.button type="submit">Tampilkan kembali</x-ui.button>
                    </form>
                @endif
            </dialog>
        @empty
            <x-ui.empty-state title="Belum ada kegiatan">Kegiatan baru akan tampil di sini.</x-ui.empty-state>
        @endforelse
    </div>
    <div class="mt-5">{{ $events->links() }}</div>
    <script>
        document.querySelectorAll('[data-open-dialog]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const dialog = document.getElementById(btn.dataset.openDialog);
                if (dialog && typeof dialog.showModal === 'function') {
                    dialog.showModal();
                }
            });
        });
        document.querySelectorAll('dialog').forEach((dialog) => {
            dialog.querySelectorAll('[data-close-dialog]').forEach((btn) => {
                btn.addEventListener('click', () => dialog.close());
            });
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        });
    </script>
</x-layouts.dashboard>
