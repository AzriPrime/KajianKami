<x-layouts.public title="Direktori masjid">
    <h1 class="mb-5 text-3xl font-bold text-brand-900">Direktori masjid</h1>
    <a class="jump" href="#hasil">Langsung ke hasil <x-ui.icon name="arrow-right"/></a>
    <div class="directory">
    <form method="GET" action="{{ route('mosques.index') }}" class="filters" id="filter">
        <h2><x-ui.icon name="sliders-horizontal"/>Filter pencarian</h2><label>Nama masjid<input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama masjid" aria-label="Nama masjid" class="rounded-lg border border-slate-300 p-3"></label>
        <x-ui.region :province="$filters['province'] ?? null" :city="$filters['city'] ?? null" />
        <x-ui.geo-filter :filters="$filters" /><div class="flex gap-2"><x-ui.button type="submit">Cari</x-ui.button><a href="{{ route('mosques.index') }}" class="p-3 text-brand-800 underline">Reset</a></div></form>
    <div class="results" id="hasil" tabindex="-1">
    @if($filterErrors->any()) <x-ui.alert tone="warning">Filter tidak valid: {{ $filterErrors->first() }}</x-ui.alert> @endif
    <div class="listing">@forelse ($mosques as $mosque)
        <x-ui.listing :mosque="$mosque" :geo="$geoActive" :index="$loop->index" />
    @empty <x-ui.empty-state title="Masjid tidak ditemukan">Coba ubah filter atau reset pencarian.</x-ui.empty-state> @endforelse</div>
    <div class="mt-5">{{ $mosques->links() }}</div>
    </div>
    </div>
</x-layouts.public>
