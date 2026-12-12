@if ($paginator->hasPages())
    <nav class="pager" aria-label="Navigasi halaman">
        <span class="num">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</span>
        <div class="pager-links">
            @if ($paginator->onFirstPage())
                <span class="off" aria-hidden="true">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" wire:click.prevent="previousPage" aria-label="Sebelumnya">‹</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="off">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" wire:click.prevent="gotoPage({{ $page }})" wire:key="page-{{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" wire:click.prevent="nextPage" aria-label="Berikutnya">›</a>
            @else
                <span class="off" aria-hidden="true">›</span>
            @endif
        </div>
    </nav>
@endif
