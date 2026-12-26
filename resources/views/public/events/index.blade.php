<x-layouts.public title="Direktori kajian">
    <h1 class="mb-5 text-3xl font-bold text-brand-900">Direktori kajian</h1>
    <a class="jump" href="#hasil">Langsung ke hasil <x-ui.icon name="arrow-right"/></a>
    <div class="directory">
    <form method="GET" action="{{ route('events.index') }}" class="filters" id="filter">
        <h2><x-ui.icon name="sliders-horizontal"/>Filter pencarian</h2>
        <label>Kata kunci<input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Judul, tema, pemateri" aria-label="Kata kunci" class="rounded-lg border border-slate-300 p-3"></label>
        <x-ui.region :province="$filters['province'] ?? null" :city="$filters['city'] ?? null" />
        
        <label>Kategori<select name="category" aria-label="Kategori" class="rounded-lg border border-slate-300 p-3"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>@endforeach</select></label>
        <label class="text-sm">Dari tanggal (WITA)<input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 p-3"></label><label class="text-sm">Sampai tanggal (WITA)<input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 p-3"></label>
        <x-ui.geo-filter :filters="$filters" />
        <div class="flex gap-2"><x-ui.button type="submit">Cari</x-ui.button><a href="{{ route('events.index') }}" class="p-3 text-brand-800 underline">Reset</a></div>
    </form>
    <div class="results" id="hasil" tabindex="-1">
    @if (session('status')) <x-ui.alert tone="success">{{ session('status') }}</x-ui.alert> @endif
    @if($filterErrors->any()) <x-ui.alert tone="warning">Filter tidak valid: {{ $filterErrors->first() }}</x-ui.alert> @endif
    <div class="listing">@forelse ($events as $event)
        <x-ui.listing :event="$event" :geo="$geoActive" :index="$loop->index" />
    @empty <x-ui.empty-state title="Kajian tidak ditemukan">Coba ubah filter atau reset pencarian.</x-ui.empty-state> @endforelse</div>
    <div class="mt-5">{{ $events->links() }}</div>
    </div>
    </div>
</x-layouts.public>
