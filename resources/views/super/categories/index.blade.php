<x-layouts.dashboard title="Kategori" area="Super Admin" :sections="['Ringkasan', 'Verifikasi', 'Moderasi', 'Kategori', 'Akun']">
    <h1 class="text-3xl font-bold text-brand-900">Kategori</h1>
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    <x-ui.card>
        <form method="POST" action="{{ route('super.categories.store') }}" class="flex flex-wrap items-end gap-3">@csrf <div class="min-w-56 flex-1"><x-ui.field name="name" label="Nama kategori baru" required /></div><x-ui.button type="submit">Tambah</x-ui.button></form>
    </x-ui.card>
    @foreach ($categories as $category)
        <x-ui.card>
            <form method="POST" action="{{ route('super.categories.update', $category) }}" class="flex flex-wrap items-end gap-3">@csrf @method('PATCH')<div class="min-w-56 flex-1"><x-ui.field name="name" label="Nama" :value="$category->name" required :id="'category-'.$category->id" /></div><input type="hidden" name="is_active" value="0"><label class="text-sm"><input type="checkbox" name="is_active" value="1" @checked($category->is_active)> Aktif</label><x-ui.button type="submit" variant="secondary">Simpan</x-ui.button></form>
        </x-ui.card>
    @endforeach
    {{ $categories->links() }}
</x-layouts.dashboard>
