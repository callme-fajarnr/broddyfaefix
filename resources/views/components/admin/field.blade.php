@props(['label', 'for', 'hint' => null, 'error' => null])

<div {{ $attributes->class('field') }}>
    <label for="{{ $for }}">{{ $label }}</label>
    {{ $slot }}
    @if ($hint)
        <small class="hint">{{ $hint }}</small>
    @endif
    @error($error ?? $for)
        <small class="error" role="alert">{{ $message }}</small>
    @enderror
</div>
