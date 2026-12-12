@props(['title', 'create' => null])

<div class="empty">
    <strong>{{ $title }}</strong>
    Data yang Anda tambahkan akan tampil di sini.
    @if ($create)
        <div><a class="btn" href="{{ $create }}" wire:navigate><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah</a></div>
    @endif
</div>
