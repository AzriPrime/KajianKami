@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => false, 'hint' => null])
@php
    $inputId = $attributes->get('id', $name);
    $error = $errors->first($name);
@endphp
<div class="space-y-1.5">
    <label for="{{ $inputId }}" class="block text-sm font-medium text-ink">{{ $label }}@if ($required) <span class="text-rose-700" aria-label="wajib">*</span>@endif</label>
    <input id="{{ $inputId }}" name="{{ $name }}" type="{{ $type }}" value="{{ in_array($type, ['password', 'file'], true) ? '' : old($name, $value) }}" @required($required) @if ($error) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif ($hint) aria-describedby="{{ $inputId }}-hint" @endif {{ $attributes->except('id')->class(['block min-h-11 w-full rounded-lg border bg-white px-3 py-2 text-sm text-ink placeholder:text-slate-400 focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-100', $error ? 'border-rose-600' : 'border-slate-300']) }}>
    @if ($error)
        <p id="{{ $inputId }}-error" class="text-sm text-rose-700">{{ $error }}</p>
    @elseif ($hint)
        <p id="{{ $inputId }}-hint" class="text-sm text-slate-600">{{ $hint }}</p>
    @endif
</div>
