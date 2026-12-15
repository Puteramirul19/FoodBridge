@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default', 'optional' => false, 'rows' => 3])
@php
    $id = $attributes->get('id', $name);
    $error = $errors->getBag($bag)->first($name);
    $described = trim(($hint ? "$id-hint " : '').($error ? "$id-error" : ''));
    $shared = $attributes->except(['id', 'class'])->class('input')->merge([
        'id' => $id, 'name' => $name, 'required' => ! $optional,
        'aria-invalid' => $error ? 'true' : null, 'aria-describedby' => $described ?: null,
    ]);
    $current = $type === 'password' ? null : old($name, $value);
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="mb-1.5 block font-semibold">{{ $label }}@if ($optional) <span class="font-normal text-muted">({{ __('app.optional') }})</span>@endif</label>
    @if ($type === 'textarea')
        <textarea {{ $shared }} rows="{{ $rows }}">{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select {{ $shared }}>{{ $slot }}</select>
    @else
        <input {{ $shared }} type="{{ $type }}" value="{{ $current }}">
    @endif
    @if ($hint)<p id="{{ $id }}-hint" class="mt-1.5 text-sm text-muted">{{ $hint }}</p>@endif
    @if ($error)<p id="{{ $id }}-error" class="mt-1.5 text-sm font-semibold text-chilli-700">{{ $error }}</p>@endif
</div>
