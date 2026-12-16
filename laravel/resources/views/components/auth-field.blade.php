@props(['name', 'label', 'type' => 'text', 'hint' => null])

@php
    $value = $type === 'password' ? '' : old($name);
    $invalid = $errors->has($name);
    $description = $invalid ? "$name-error" : ($hint ? "$name-hint" : null);
@endphp

<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           @if ($type !== 'password' && is_string($value)) value="{{ $value }}" @endif
           @if ($description) aria-describedby="{{ $description }}" @endif
           @if ($invalid) aria-invalid="true" @endif
           {{ $attributes->class(['form-control', 'is-invalid' => $invalid]) }} required>
    @error($name)
        <div class="invalid-feedback" id="{{ $name }}-error">{{ $message }}</div>
    @enderror
    @if ($hint && ! $invalid)
        <div class="form-text" id="{{ $name }}-hint">{{ $hint }}</div>
    @endif
</div>
