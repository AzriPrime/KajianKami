<x-layouts.public :title="$event->title">
    <a href="{{ route('events.index') }}" class="text-brand-800 underline">← Direktori kajian</a>
    <div class="detail"><div class="cover">@if ($event->poster_path) <img class="mt-5 max-h-96 rounded-xl" src="{{ route('media.poster', $event->slug) }}" alt="Poster {{ $event->title }}"> @else<div class="editorial photo-1"></div>@endif</div>
    <div class="story"><h1 class="mt-5 text-3xl font-bold text-brand-900">{{ $event->title }}</h1><p class="mt-2 text-slate-600">Oleh @if($event->organizer->type === 'masjid')<a class="text-brand-800 underline" href="{{ route('mosques.show', $event->organizer->slug) }}">{{ $event->organizer->name }}</a>@else{{ $event->organizer->name }}@endif</p>
    <div class="mt-5 grid gap-3 rounded-xl bg-white p-5 sm:grid-cols-2"><p><strong>Waktu:</strong> {{ $event->starts_at->timezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y H:i') }} WITA</p><p><strong>Status:</strong> {{ $event->publicStatusLabel() }}</p><p><strong>Mode:</strong> {{ ['offline'=>'Luring', 'online'=>'Daring', 'hybrid'=>'Hibrida'][$event->mode] ?? $event->mode }}</p>@if($event->venue)<p><strong>Tempat:</strong> {{ $event->venue }}</p>@endif</div>
    
    <p class="mt-5 whitespace-pre-wrap">{{ $event->description }}</p>@if($event->speaker)<p class="mt-3">Pemateri: {{ $event->speaker }}</p>@endif
    @if($event->is_contact_public && $event->contact)<p class="mt-3">Kontak: {{ $event->contact }}</p>@endif
    @if($event->map_url)
        <x-ui.map-embed :url="$event->map_url" :query="$event->venue ?: ($event->organizer->name.', '.$event->organizer->address.', '.$event->organizer->city.', '.$event->organizer->province)" label="Peta lokasi" />
    @endif
    @if($event->online_url)<p class="mt-3"><a class="text-brand-800 underline" rel="noopener noreferrer" target="_blank" href="{{ $event->online_url }}">Tautan online</a></p>@endif
    <div class="mt-5 flex flex-wrap gap-2">@foreach($event->categories as $category)<span class="rounded-full bg-brand-100 px-3 py-1 text-sm text-brand-900">{{ $category->name }}</span>@endforeach</div>
    <div class="share actions mt-6"><a class="text-brand-800 underline" href="{{ route('events.ics', $event->slug) }}">Tambahkan ke kalender</a><a class="text-brand-800 underline" target="_blank" rel="noopener noreferrer" href="https://wa.me/?text={{ rawurlencode((config('demo.enabled') && !str_starts_with($event->title, '[Demo]') ? '[Demo] ' : '').$event->title.' '.route('events.show', $event->slug)) }}">Bagikan lewat WhatsApp</a></div>
    @if(auth()->user()?->role === \App\Enums\UserRole::SuperAdmin && $event->moderation_status === \App\Enums\ModerationStatus::Visible)
        <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4">
            <p class="mb-2 text-sm font-semibold text-rose-800">Moderasi Super Admin</p>
            <form method="POST" action="{{ route('super.events.hide', $event) }}" class="flex flex-wrap gap-2">
                @csrf @method('PATCH')
                <input name="reason" required maxlength="2000" aria-label="Alasan take down" placeholder="Alasan take down" class="min-h-11 flex-1 rounded-lg border border-rose-300 bg-white px-3 text-sm">
                <x-ui.button type="submit" variant="secondary">Take down</x-ui.button>
            </form>
        </div>
    @endif
</div></div>
    </x-layouts.public>
