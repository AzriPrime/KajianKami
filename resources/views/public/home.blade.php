<x-layouts.public title="Beranda">
    <section class="hero">
        <div class="intro">
            <h1>Temukan masjid dan kajian <em>di dekatmu</em></h1>
            <p>Jelajahi {{ $mosqueCount }} masjid terverifikasi dan {{ $eventCount }} kegiatan yang tersedia. Cari berdasarkan kota atau jarak dari lokasimu.</p>
            <div class="actions">
                <a class="pill light" href="{{ route('events.index') }}"><x-ui.icon name="search"/>Cari kajian</a>
                <a class="pill outline-link" href="{{ route('mosques.index') }}">Lihat masjid <x-ui.icon name="arrow-up-right"/></a>
            </div>
        </div>
        <img src="/images/masjid.webp" alt="" fetchpriority="high">
    </section>
    <section class="upcoming">
        <div class="section-head">
            <h2>Kajian mendatang</h2>
            <a href="{{ route('events.index') }}">Lihat semua <x-ui.icon name="arrow-right"/></a>
        </div>
        <div class="listing">
            @forelse($events as $event)
                <x-ui.listing :event="$event" :index="$loop->index" />
            @empty
                <x-ui.empty-state title="Belum ada kajian mendatang">Coba lihat seluruh daftar kegiatan.</x-ui.empty-state>
            @endforelse
        </div>
    </section>
    <section class="invite">
        @guest
        <div><h2>Punya jadwal kajian?</h2><p>Daftarkan organisasimu untuk membagikan jadwal kepada jemaah.</p></div>
        <a class="pill" href="{{ route('register') }}">Daftar penyelenggara <x-ui.icon name="arrow-right"/></a>
        @else
            @if(auth()->user()->role === \App\Enums\UserRole::OrganizerAdmin && !auth()->user()->hasVerifiedEmail())
                <div><h2>Verifikasi emailmu</h2><p>Buka halaman verifikasi untuk meminta tautan baru.</p></div>
            @else
                <div><h2>Kelola KajianKami</h2><p>Buka dasbor untuk mengelola kegiatan.</p></div>
            @endif
            <x-ui.account-link />
        @endguest
    </section>
</x-layouts.public>
