<x-layouts.public :title="$mosque->name">
    <a href="{{ route('mosques.index') }}" class="text-brand-800 underline">← Direktori masjid</a>
    <div class="detail"><div class="cover">@if ($mosque->logo_path) <img class="mt-5 max-h-44 rounded-xl" src="{{ route('media.logo', $mosque->slug) }}" alt="Logo {{ $mosque->name }}"> @else<div class="editorial photo-4"></div>@endif</div>
    <div class="story"><h1 class="mt-5 text-3xl font-bold text-brand-900">{{ $mosque->name }}</h1><p class="text-slate-600">{{ $mosque->address }}, {{ $mosque->city }}, {{ $mosque->province }}</p>
    
    <p class="mt-5 whitespace-pre-wrap">{{ $mosque->description }}</p>
    @if ($mosque->is_contact_public && $mosque->contact)<p class="mt-3">Kontak: {{ $mosque->contact }}</p>@endif
    @if ($mosque->google_maps_url)
        <x-ui.map-embed :url="$mosque->google_maps_url" :query="$mosque->name.', '.$mosque->address.', '.$mosque->city.', '.$mosque->province" label="Lihat peta" />
    @endif
    </div></div>
    <h2 class="mt-9 text-2xl font-semibold">Kajian oleh {{ $mosque->name }}</h2><div class="listing mt-5">@forelse($events as $event)<x-ui.listing :event="$event" :index="$loop->index" :mosque-context="true"/>@empty <x-ui.empty-state title="Belum ada kajian publik">Kunjungi lagi nanti.</x-ui.empty-state>@endforelse</div>{{ $events->links() }}
</x-layouts.public>
