<x-layouts.dashboard title="Akun penyelenggara" area="Super Admin" :sections="['Ringkasan', 'Verifikasi', 'Moderasi', 'Kategori', 'Akun']">
    <h1 class="text-3xl font-bold text-brand-900">Akun penyelenggara</h1>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    @foreach ($users as $user)
        <x-ui.card class="space-y-3">
            <h2 class="text-lg font-semibold">{{ $user->name }}</h2><p class="text-sm text-slate-600">{{ $user->email }} · {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</p>
            <form method="POST" action="{{ route('super.users.status', $user) }}" class="space-y-2">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">@if ($user->is_active)<label for="reason-{{ $user->id }}" class="block text-sm">Alasan penonaktifan</label><textarea id="reason-{{ $user->id }}" name="reason" required class="w-full rounded-lg border border-slate-300 p-2"></textarea>@endif<x-ui.button type="submit" variant="secondary">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</x-ui.button></form>
        </x-ui.card>
    @endforeach
    {{ $users->links() }}
</x-layouts.dashboard>
