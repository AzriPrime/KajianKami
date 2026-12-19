<x-layouts.public title="Verifikasi email">
    <div class="access"><div class="access-art"><h2>Bagikan jadwal kajian kepada jemaah.</h2></div><div class="space-y-6">
        <h1 class="text-3xl font-bold text-brand-900">Verifikasi email</h1>
        <x-ui.alert>Periksa email dan buka tautan verifikasi sebelum mengakses dashboard.</x-ui.alert>
        @if (session('status') === 'verification-link-sent') <x-ui.alert tone="success">Tautan baru telah dikirim.</x-ui.alert> @endif
        <x-ui.card class="space-y-4">
            <form method="POST" action="{{ route('verification.send') }}">@csrf <x-ui.button type="submit" class="w-full">Kirim ulang tautan</x-ui.button></form>
            <form method="POST" action="{{ route('logout') }}">@csrf <x-ui.button type="submit" variant="quiet" class="w-full">Keluar</x-ui.button></form>
        </x-ui.card>
    </div>
</div></x-layouts.public>
