@props(['title', 'area', 'sections' => []])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · KajianKami</title>
    @vite('resources/css/app.css')
</head>
<body class="workspace">
    <a href="#konten" class="sr-only rounded bg-white p-3 focus:not-sr-only focus:absolute focus:left-4 focus:top-4">Lewati ke konten</a>
    <header class="border-b border-brand-100 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <x-ui.brand />
            <div class="flex items-center gap-4"><a class="text-sm text-brand-700 underline" href="{{ route('home') }}">Lihat situs</a><span class="text-sm font-medium text-brand-700">{{ $area }}</span>@auth<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="text-sm text-brand-700 underline">Keluar</button></form>@endauth</div>
        </div>
    </header>
    <div class="mx-auto grid max-w-6xl gap-6 px-5 py-8 sm:px-8 lg:grid-cols-[13rem_minmax(0,1fr)]">
        <aside aria-label="Bagian dashboard" class="self-start rounded-2xl border border-brand-100 bg-white p-5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-brand-700">Area {{ $area }}</h2>
            @php
                $links = $area === 'Super Admin'
                    ? ['Ringkasan' => 'super.dashboard', 'Dashboard' => 'super.dashboard', 'Verifikasi' => 'super.organizers.index', 'Verifikasi organisasi' => 'super.organizers.index', 'Moderasi' => 'super.events.index', 'Moderasi kegiatan' => 'super.events.index', 'Kategori' => 'super.categories.index', 'Akun' => 'super.users.index']
                    : ['Dashboard' => 'admin.dashboard', 'Profil organisasi' => 'admin.organizer.show', 'Verifikasi' => 'admin.verification.show', 'Kegiatan' => 'admin.events.index'];
            @endphp
            <ul class="mt-4 space-y-3 text-sm text-slate-700">
                @foreach ($sections as $section)
                    <li><a @if(request()->routeIs($links[$section] ?? '') || ($section === 'Kegiatan' && request()->routeIs('admin.events.*')) || ($section === 'Verifikasi' && request()->routeIs('super.organizers.*'))) aria-current="page" @endif href="{{ route($links[$section] ?? ($area === 'Super Admin' ? 'super.dashboard' : 'admin.dashboard')) }}"><x-ui.icon :name="(['layout-dashboard', $area === 'Super Admin' ? 'shield-check' : 'landmark', $area === 'Super Admin' ? 'calendar-days' : 'shield-check', $area === 'Super Admin' ? 'tags' : 'calendar-days', 'users'][$loop->index] ?? 'house')" />{{ $section }}</a></li>
                @endforeach
            </ul>
        </aside>
        <main id="konten" class="min-w-0 space-y-6">
            @if(config('demo.enabled'))
                <x-ui.alert>Mode demo · Gunakan data contoh. Jangan unggah dokumen pribadi. Semua publikasi bersifat simulasi.</x-ui.alert>
            @endif
            {{ $slot }}</main>
    </div>
</body>
</html>
