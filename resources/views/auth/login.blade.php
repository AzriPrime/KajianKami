<x-layouts.public title="Masuk">
    <div class="access"><div class="access-art"><h2>Bagikan jadwal kajian kepada jemaah.</h2></div><div class="space-y-6">
        <div><h1 class="text-3xl font-bold text-brand-900">Masuk</h1><p class="mt-2 text-sm text-slate-600">Untuk admin penyelenggara dan Super Admin.</p></div>
        @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
        @if ($errors->any()) <x-ui.alert tone="danger">Periksa kembali email dan kata sandi Anda.</x-ui.alert> @endif
        <x-ui.card>
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <x-ui.field name="email" type="email" label="Email" autocomplete="email" required />
                <x-ui.field name="password" type="password" label="Kata sandi" autocomplete="current-password" required />
                <label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <x-ui.button type="submit" class="w-full">Masuk</x-ui.button>
            </form>
        </x-ui.card>
        <div class="flex flex-wrap justify-between gap-3 text-sm text-brand-700"><a href="{{ route('password.request') }}" class="underline">Lupa kata sandi?</a><a href="{{ route('register') }}" class="underline">Daftar sebagai penyelenggara</a></div>
    </div>
</div></x-layouts.public>
