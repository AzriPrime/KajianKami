@props(['tone' => 'neutral'])
@php
    $styles = [
        'neutral' => 'bg-slate-100 text-slate-700',
        'success' => 'bg-brand-100 text-brand-900',
        'warning' => 'bg-amber-100 text-amber-900',
        'danger' => 'bg-rose-100 text-rose-900',
    ];
@endphp
<span {{ $attributes->class(['inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold', $styles[$tone] ?? $styles['neutral']]) }}>{{ $slot }}</span>
