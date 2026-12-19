<x-layouts.public title="Pratinjau UI">
    <div class="space-y-10">
        <nav aria-label="Navigasi pratinjau" class="flex flex-wrap gap-5 text-sm font-medium text-brand-900">
            <a href="#komponen" class="hover:underline">Komponen</a>
            <a href="#keadaan" class="hover:underline">Keadaan</a>
        </nav>
        <div class="max-w-3xl space-y-4">
            <x-ui.badge tone="warning">Pratinjau lokal · belum final</x-ui.badge>
            <h1 class="text-3xl font-bold tracking-tight text-brand-900 sm:text-5xl">Fondasi tampilan KajianKami</h1>
            <p class="text-base leading-7 text-slate-700">Komponen ini memakai data sintetis. Halaman direktori dan alur admin akan dihubungkan setelah kontrak schema, route, dan desain disetujui.</p>
        </div>

        <section id="komponen" aria-labelledby="komponen-title" class="space-y-5">
            <h2 id="komponen-title" class="text-2xl font-bold text-brand-900">Komponen dasar</h2>
            <div class="grid gap-5 lg:grid-cols-2">
                <x-ui.card class="space-y-5">
                    <div class="space-y-2">
                        <x-ui.badge tone="success">Terverifikasi</x-ui.badge>
                        <h3 class="text-xl font-semibold text-ink">Kartu kegiatan contoh</h3>
                        <p class="text-sm leading-6 text-slate-600">Contoh hierarki judul, status, dan tindakan. Belum terhubung ke data kegiatan.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <x-ui.button disabled>Lihat detail</x-ui.button>
                        <x-ui.button variant="secondary" disabled>Bagikan</x-ui.button>
                    </div>
                </x-ui.card>
                <x-ui.card class="space-y-5">
                    <h3 class="text-xl font-semibold text-ink">Contoh field</h3>
                    <x-ui.field name="search_preview" label="Cari kajian" hint="Pencarian akan aktif setelah direktori tersedia." placeholder="Judul, tema, atau pemateri" disabled />
                    <div class="flex flex-wrap gap-2">
                        <x-ui.badge>Draft</x-ui.badge>
                        <x-ui.badge tone="warning">Menunggu</x-ui.badge>
                        <x-ui.badge tone="danger">Dibatalkan</x-ui.badge>
                    </div>
                </x-ui.card>
            </div>
        </section>

        <section id="keadaan" aria-labelledby="keadaan-title" class="space-y-5">
            <h2 id="keadaan-title" class="text-2xl font-bold text-brand-900">Keadaan antarmuka</h2>
            <x-ui.alert>Pesan informasi memiliki peran dan kontras yang dapat dibaca.</x-ui.alert>
            <x-ui.empty-state title="Belum ada kegiatan untuk ditampilkan">Ubah pencarian atau kembali saat kegiatan tersedia.</x-ui.empty-state>
        </section>
    </div>
</x-layouts.public>
