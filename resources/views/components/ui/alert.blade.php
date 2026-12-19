@props(['tone' => 'info'])
@php
    $styles = [
        'info' => 'border-brand-600 bg-brand-50 text-brand-900',
        'success' => 'border-emerald-600 bg-emerald-50 text-emerald-900',
        'warning' => 'border-amber-600 bg-amber-50 text-amber-900',
        'danger' => 'border-rose-600 bg-rose-50 text-rose-900',
    ];
@endphp
<div role="status" {{ $attributes->class(['rounded-lg border-l-4 p-4 text-sm', $styles[$tone] ?? $styles['info']]) }}>{{ $slot }}</div>
