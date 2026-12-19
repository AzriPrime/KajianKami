@props(['title'])
<div {{ $attributes->class(['empty rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center']) }}>
    <x-ui.icon name="compass" /><h3 class="text-lg font-semibold text-ink">{{ $title }}</h3>
    <div class="mt-2 text-sm text-slate-600">{{ $slot }}</div>
</div>
