@props(['event'=>null, 'mosque'=>null, 'index'=>0, 'geo'=>false])
@php
    $organizer = $event?->organizer ?? $mosque;
    $image = $organizer->logo_path ? route('media.logo', $organizer->slug) : null;
    $illustration = !$image || str_starts_with($organizer->logo_path, 'demo-mosques/');
    $caption = $illustration ? 'Ilustrasi masjid' : 'Gambar profil '.$organizer->name;
@endphp
@if($event)
    <article class="entry event-row">
        <div class="event-thumb">
            <img src="{{ $image ?? asset('images/masjid.webp') }}" loading="lazy" alt="{{ $caption }}" title="{{ $caption }}">
        </div>
        <div class="event-info">
            <h3><a href="{{ route('events.show', $event->slug) }}">{{ $organizer->name }}</a></h3>
            @if($event->speaker)
                <p class="event-speaker"><x-ui.icon name="user-round"/>{{ $event->speaker }}</p>
            @endif
            <p class="event-address"><x-ui.icon name="map-pin"/><span>{{ $organizer->address }}, {{ $organizer->city }}@if($geo) · {{ number_format($event->distance_km, 1, ',', '.') }} km @endif</span></p>
            <time datetime="{{ $event->starts_at->toIso8601String() }}">
                <x-ui.icon name="calendar-days"/>
                {{ $event->starts_at->timezone('Asia/Makassar')->locale('id')->translatedFormat('D, j M Y · H:i') }} WITA
            </time>
            @if(!request()->routeIs('home'))
                <span class="event-state">{{ $event->publicStatusLabel() }} · {{ ['offline'=>'Luring', 'online'=>'Daring', 'hybrid'=>'Hibrida'][$event->mode] ?? $event->mode }}</span>
            @endif
        </div>
        <x-ui.icon name="arrow-up-right"/>
    </article>
@else
<article class="entry">
    <img class="entry-image" src="{{ $image ?? asset('images/masjid.webp') }}" loading="lazy" alt="{{ $caption }}" title="{{ $caption }}">
    <div class="entry-copy">
        <h3><a href="{{ route('mosques.show', $mosque->slug) }}">{{ $mosque->name }}</a><x-ui.icon name="arrow-up-right"/></h3>
        <p class="event-address"><x-ui.icon name="map-pin"/><span>{{ $mosque->address }}, {{ $mosque->city }}, {{ $mosque->province }}
            @if($geo) · {{ number_format($mosque->distance_km, 1, ',', '.') }} km @endif
        </span></p>
    </div>
</article>
@endif
