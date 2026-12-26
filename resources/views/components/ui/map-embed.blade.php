@props(['url', 'query' => null, 'label' => 'Peta lokasi'])
@php
    $embedQuery = trim((string) $query);
    if ($embedQuery === '' && is_string($url)) {
        $parsedQuery = parse_url($url, PHP_URL_QUERY);
        if (is_string($parsedQuery)) {
            parse_str($parsedQuery, $params);
            $embedQuery = trim((string) ($params['query'] ?? $params['q'] ?? ''));
        }
    }
    $embedSrc = $embedQuery !== ''
        ? 'https://maps.google.com/maps?q=' . rawurlencode($embedQuery) . '&z=16&output=embed'
        : null;
@endphp
<div class="mt-4 space-y-2">
    <p><a class="text-brand-800 underline" rel="noopener noreferrer" target="_blank" href="{{ $url }}">{{ $label }}</a></p>
    @if ($embedSrc)
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-100" style="position: relative; width: 100%; max-width: 100%;">
            <iframe
                src="{{ $embedSrc }}"
                style="display: block; width: 100%; height: 224px; border: 0; pointer-events: none;"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                tabindex="-1"
                aria-hidden="true"
                title="Pratinjau {{ $label }}"></iframe>
            <a
                href="{{ $url }}"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Buka {{ $label }} di Google Maps"
                style="position: absolute; inset: 0; display: block;">
                <span class="sr-only">Buka {{ $label }} di Google Maps</span>
            </a>
        </div>
    @endif
</div>
