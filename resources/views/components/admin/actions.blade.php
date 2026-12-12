@props(['edit', 'type', 'id', 'name'])

<div class="actions">
    <a class="icon-btn" href="{{ $edit }}" wire:navigate title="Ubah" aria-label="Ubah {{ $name }}">
        <i class="bi bi-pencil"></i>
    </a>
    <button type="button" class="icon-btn danger delete-{{ $type }}-btn" data-id="{{ $id }}" title="Hapus" aria-label="Hapus {{ $name }}">
        <i class="bi bi-trash3"></i>
    </button>
</div>
