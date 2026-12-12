@props(['name', 'label', 'file' => null, 'existing' => null, 'ratio' => '1', 'hint' => 'JPG, PNG, atau WebP. Maksimal 5 MB.'])

{{-- file yang bukan gambar tidak punya pratinjau; jangan panggil temporaryUrl() untuk itu --}}
@php($preview = $file && $file->isPreviewable() ? $file->temporaryUrl() : ($existing ? \App\Support\Media::url($existing) : null))

<div {{ $attributes->class('field') }}>
    <span class="label">{{ $label }}</span>

    <label class="upload" for="{{ $name }}">
        <input type="file" id="{{ $name }}" wire:model="{{ $name }}" accept="image/png,image/jpeg,image/webp">
        <span class="upload-box" style="--ratio: {{ $ratio }}">
            @if ($preview)
                <img src="{{ $preview }}" alt="Pratinjau {{ $label }}">
                <span class="upload-badge">Ganti gambar</span>
            @else
                <span class="upload-empty"><i class="bi bi-image" aria-hidden="true"></i> Pilih gambar</span>
            @endif
            <span class="upload-busy" wire:loading.grid wire:target="{{ $name }}">Mengunggah…</span>
        </span>
    </label>

    <small class="hint">{{ $hint }}</small>
    @error($name)
        <small class="error" role="alert">{{ $message }}</small>
    @enderror
</div>
