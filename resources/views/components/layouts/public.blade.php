@props(['title' => 'KajianKami'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if(config('demo.enabled'))
        <meta name="robots" content="noindex,nofollow">
    @endif
    <title>{{ config('demo.enabled') ? 'Demo · ' : '' }}{{ $title }} · KajianKami</title>
    @vite('resources/css/app.css')
</head>
<body class="public-site">
    <a href="#konten" class="sr-only focus:not-sr-only">Lewati ke konten</a>
    <header class="site-head">
        <div class="wrap">
            <x-ui.brand />
            <nav aria-label="Navigasi publik">
                @foreach(['home'=>'Beranda','events.index'=>'Kajian','mosques.index'=>'Masjid'] as $route=>$label)
                    <a href="{{ route($route) }}" @if(request()->routeIs(str_replace('.index','.*',$route))) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            @unless(config('demo.enabled'))
            @guest
                <a class="pill" href="{{ route('login') }}"><x-ui.icon name="user-round"/><span>Masuk<span class="long"> penyelenggara</span></span></a>
            @else
                @if(request()->routeIs('verification.notice'))
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="pill" type="submit">Keluar</button></form>
                @else
                    <x-ui.account-link />
                @endif
            @endguest
            @endunless
        </div>
    </header>
    @if(config('demo.enabled'))
        <p class="demo-note"><strong>Demo KajianKami</strong> · Jadwal, pemateri, dan verifikasi hanya simulasi. Gambar bersifat ilustratif. Hubungi masjid untuk jadwal resmi.</p>
    @elseif(app()->environment('staging'))
        <p class="demo-note">Uji coba privat · Gunakan data dan dokumen contoh. Email hanya masuk ke kotak uji lokal.</p>
    @elseif(app()->environment('local') && config('database.connections.pgsql.database') === 'kk_design' && request()->routeIs('home', 'events.*', 'mosques.*'))
        <p class="demo-note">Pratinjau lokal · Nama dan alamat masjid berasal dari direktori publik. Gambar, pemateri, dan jadwal hanya contoh.</p>
    @endif
    <main id="konten" class="wrap">{{ $slot }}</main>
    <footer class="site-foot"><div class="wrap"><x-ui.brand /><span>Direktori masjid dan kajian gratis</span></div></footer>
    @if(config('demo.enabled'))
        <details class="wrap py-4 text-sm"><summary>Kredit gambar dan lisensi di Wikimedia Commons</summary>
            @foreach(json_decode(file_get_contents(resource_path('demo-sources.json')), true) as $name => $files)
                <p>{{ $name }} ·
                    @foreach($files as $file)
                        <a class="underline" href="https://commons.wikimedia.org/wiki/{{ rawurlencode($file) }}">{{ $loop->first ? 'Foto' : 'Poster' }}</a>
                    @endforeach
                </p>
            @endforeach
        </details>
    @endif
</body>
</html>
