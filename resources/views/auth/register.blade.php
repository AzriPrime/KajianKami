<x-layouts.public title="Daftar">
    <div class="access"><div class="access-art"><h2>Bagikan jadwal kajian kepada jemaah.</h2></div><div class="space-y-6">
        <div><h1 class="text-3xl font-bold text-brand-900">Daftar penyelenggara</h1><p class="mt-2 text-sm text-slate-600">Akun baru selalu menjadi admin penyelenggara. Profil organisasi dibuat setelah email diverifikasi.</p></div>
        <x-ui.card>
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <x-ui.field name="name" label="Nama pengelola" required autocomplete="name" />
                <x-ui.field name="email" type="email" label="Email" required autocomplete="email" />
                <x-ui.field name="password" type="password" label="Kata sandi" required autocomplete="new-password" hint="Minimal 8 karakter." />
                <x-ui.field name="password_confirmation" type="password" label="Ulangi kata sandi" required autocomplete="new-password" />
                <x-ui.button type="submit" class="w-full">Buat akun</x-ui.button>
            </form>
        </x-ui.card>
        <a href="{{ route('login') }}" class="text-sm text-brand-700 underline">Sudah memiliki akun? Masuk</a>
    </div>
</div></x-layouts.public>
