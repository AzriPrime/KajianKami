<x-layouts.public title="Atur ulang kata sandi">
    <div class="access"><div class="access-art"><h2>Bagikan jadwal kajian kepada jemaah.</h2></div><div class="space-y-6">
        <div><h1 class="text-3xl font-bold text-brand-900">Lupa kata sandi</h1><p class="mt-2 text-sm text-slate-600">Kami akan mengirim tautan pengaturan ulang jika email terdaftar.</p></div>
        @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
        <x-ui.card>
            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                <x-ui.field name="email" type="email" label="Email" required autocomplete="email" />
                <x-ui.button type="submit" class="w-full">Kirim tautan</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</div></x-layouts.public>
