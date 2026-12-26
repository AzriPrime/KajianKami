<x-layouts.dashboard title="Akun penyelenggara" area="Super Admin" :sections="['Ringkasan', 'Verifikasi', 'Moderasi', 'Kategori', 'Akun']">
    <h1 class="text-3xl font-bold text-brand-900">Akun penyelenggara</h1>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
        @forelse ($users as $user)
            <button
                type="button"
                data-open-dialog="user-modal-{{ $user->id }}"
                style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; width: 100%; padding: 0.75rem 1rem; border-radius: 0.75rem; border: 1px solid #d6d3cb; background: #fff; text-align: left; cursor: pointer;">
                <span style="min-width: 0; flex: 1; display: flex; flex-wrap: wrap; align-items: baseline; gap: 0.25rem 0.75rem;">
                    <strong style="font-size: 0.95rem; color: #2f2a22;">{{ $user->name }}</strong>
                    <span style="font-size: 0.85rem; color: #5f584d; overflow-wrap: anywhere;">{{ $user->email }}</span>
                </span>
                <span style="display: flex; align-items: center; gap: 0.65rem; flex-shrink: 0;">
                    <span style="font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.6rem; border-radius: 999px; {{ $user->is_active ? 'background: #e6f4ea; color: #1e6b3a;' : 'background: #fdecec; color: #a12727;' }}">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <span style="font-size: 0.8rem; color: #5f584d;">Kelola</span>
                </span>
            </button>

            <dialog
                id="user-modal-{{ $user->id }}"
                style="position: fixed; inset: 0; margin: auto; width: min(92vw, 30rem); max-height: 90vh; overflow: auto; border: 1px solid #d6d3cb; border-radius: 1rem; padding: 1.25rem; background: #fff; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1rem;">
                    <div style="min-width: 0;">
                        <h2 style="font-size: 1.15rem; font-weight: 700; color: #2f2a22; margin: 0;">{{ $user->name }}</h2>
                        <p style="font-size: 0.875rem; color: #5f584d; margin: 0.2rem 0 0; overflow-wrap: anywhere;">{{ $user->email }} · {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                    </div>
                    <button
                        type="button"
                        data-close-dialog
                        aria-label="Tutup"
                        style="border: 0; background: transparent; font-size: 1.4rem; line-height: 1; color: #5f584d; cursor: pointer; padding: 0.1rem 0.35rem;">&times;</button>
                </div>

                <form method="POST" action="{{ route('super.users.status', $user) }}" style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                    @if ($user->is_active)
                        <label for="reason-{{ $user->id }}" style="font-size: 0.875rem; font-weight: 600; color: #2f2a22;">Alasan penonaktifan</label>
                        <textarea id="reason-{{ $user->id }}" name="reason" required rows="3" placeholder="Tuliskan alasan penonaktifan akun…" class="w-full rounded-lg border border-slate-300 p-2"></textarea>
                    @else
                        <p style="font-size: 0.875rem; color: #5f584d; margin: 0;">Akun ini sedang nonaktif. Aktifkan kembali agar penyelenggara dapat masuk dan mengelola kajian.</p>
                    @endif
                    <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 0.25rem;">
                        <button
                            type="button"
                            data-close-dialog
                            style="padding: 0.55rem 1rem; border-radius: 0.5rem; border: 1px solid #d6d3cb; background: #fff; color: #2f2a22; font-size: 0.875rem; cursor: pointer;">Batal</button>
                        <x-ui.button type="submit" variant="secondary">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</x-ui.button>
                    </div>
                </form>
            </dialog>
        @empty
            <x-ui.empty-state title="Belum ada akun penyelenggara">Akun penyelenggara baru akan tampil di sini.</x-ui.empty-state>
        @endforelse
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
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
