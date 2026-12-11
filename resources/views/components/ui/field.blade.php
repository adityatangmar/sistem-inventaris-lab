@props(['name', 'label', 'required' => false, 'hint' => null, 'span' => false])
<div {{ $attributes->class(['field', 'span-2' => $span]) }}>
    <label class="form-label" for="{{ $name }}">
        {{ $label }}@if ($required)<span class="req" aria-hidden="true">*</span>@endif
    </label>
    {{ $slot }}
    @if ($hint)
        <div class="field-hint" id="{{ $name }}-hint">{{ $hint }}</div>
    @endif
    @error($name)
        <div class="field-error" role="alert">
            <x-ui.icon name="alert" :size="14" />
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>
