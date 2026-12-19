<x-layouts.public title="Kata sandi baru">
    <div class="access"><div class="access-art"><h2>Bagikan jadwal kajian kepada jemaah.</h2></div><div class="space-y-6">
        <h1 class="text-3xl font-bold text-brand-900">Buat kata sandi baru</h1>
        <x-ui.card>
            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <x-ui.field name="email" type="email" label="Email" required :value="$request->email" autocomplete="email" />
                <x-ui.field name="password" type="password" label="Kata sandi baru" required autocomplete="new-password" />
                <x-ui.field name="password_confirmation" type="password" label="Ulangi kata sandi" required autocomplete="new-password" />
                <x-ui.button type="submit" class="w-full">Simpan kata sandi</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</div></x-layouts.public>
