<x-layouts.dashboard title="Review organisasi" area="Super Admin" :sections="['Ringkasan', 'Verifikasi', 'Moderasi', 'Kategori', 'Akun']">
    <h1 class="text-3xl font-bold text-brand-900">{{ $organizer->name }}</h1>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    <x-ui.card class="space-y-3">
        <p>Status: <strong>{{ $organizer->verification_status->value }}</strong></p>
        <p>Pemilik: {{ $organizer->user->name }} · {{ $organizer->city }}</p>
        @if ($organizer->google_maps_url) <p><a href="{{ $organizer->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="text-brand-700 underline">Buka tautan Google Maps</a></p> @endif
        @if ($organizer->logo_path) <img class="max-h-28 rounded-xl" src="{{ route('super.media.logo', $organizer) }}" alt="Logo {{ $organizer->name }}"> @endif
        @if ($organizer->ktp_path) <a href="{{ route('super.organizers.document', [$organizer, 'ktp']) }}" class="block text-brand-700 underline">Unduh Kartu Tanda Penduduk</a> @endif
        @if ($organizer->sk_takmir_path) <a href="{{ route('super.organizers.document', [$organizer, 'sk_takmir']) }}" class="block text-brand-700 underline">Unduh Surat Keputusan Takmir Masjid</a> @endif
    </x-ui.card>
    @if ($organizer->verification_status->value === 'pending' && $organizer->verification_submitted_at)
        <form method="POST" action="{{ route('super.organizers.approve', $organizer) }}">@csrf @method('PATCH') <x-ui.button type="submit">Setujui</x-ui.button></form>
        <form method="POST" action="{{ route('super.organizers.reject', $organizer) }}" class="space-y-2">@csrf @method('PATCH')<label for="reject-reason" class="block text-sm">Alasan penolakan</label><textarea id="reject-reason" name="reason" required class="w-full rounded-lg border border-slate-300 p-2"></textarea><x-ui.button type="submit" variant="secondary">Tolak</x-ui.button></form>
    @elseif ($organizer->verification_status->value === 'verified')
        <form method="POST" action="{{ route('super.organizers.suspend', $organizer) }}" class="space-y-2">@csrf @method('PATCH')<label for="suspend-reason" class="block text-sm">Alasan penangguhan</label><textarea id="suspend-reason" name="reason" required class="w-full rounded-lg border border-slate-300 p-2"></textarea><x-ui.button type="submit" variant="secondary">Tangguhkan</x-ui.button></form>
    @elseif ($organizer->verification_status->value === 'suspended')
        <form method="POST" action="{{ route('super.organizers.restore', $organizer) }}">@csrf @method('PATCH')<x-ui.button type="submit">Pulihkan</x-ui.button></form>
    @endif
</x-layouts.dashboard>
