@props(['title', 'subtitle' => null, 'back' => null])

<div class="page-head">
    <div>
        @if ($back)
            <a class="back" href="{{ $back }}" wire:navigate><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali</a>
        @endif
        <h1>{{ $title }}</h1>
        @if ($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>
    @if (! $slot->isEmpty())
        <div class="page-actions">{{ $slot }}</div>
    @endif
</div>
