@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])
@php
    $styles = [
        'primary' => 'bg-brand-700 text-white hover:bg-brand-900',
        'secondary' => 'border border-brand-700 text-brand-700 hover:bg-brand-50',
        'quiet' => 'text-brand-700 hover:bg-brand-50',
    ];
    $class = 'control inline-flex min-h-11 items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors disabled:cursor-not-allowed disabled:opacity-50 ' . ($styles[$variant] ?? $styles['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$class]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$class]) }}>{{ $slot }}</button>
@endif
