<div class="page">
    <x-admin.header title="Logo" subtitle="Logo terbaru dipakai di navbar website.">
        <a class="btn btn-primary" href="{{ route('admin.logo.create') }}" wire:navigate>
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah logo
        </a>
    </x-admin.header>

    @if ($logos->isEmpty())
        <div class="panel"><x-admin.empty title="Belum ada logo" :create="route('admin.logo.create')" /></div>
    @else
        <div class="cards">
            @foreach ($logos as $item)
                <div class="panel" wire:key="logo-{{ $item->id }}">
                    <div class="logo-box"><img src="{{ \App\Support\Media::url($item->logo) }}" alt="Logo"></div>
                    <div class="card-foot">
                        @if ($logos->onFirstPage() && $loop->first)
                            <span class="tag">Sedang dipakai</span>
                        @else
                            <span class="muted">{{ $item->created_at->locale('id')->translatedFormat('j M Y') }}</span>
                        @endif
                        <x-admin.actions type="logo" :id="$item->id" name="logo" :edit="route('admin.logo.edit', $item)" />
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if ($logos->hasPages())
        <div class="panel">{{ $logos->links('vendor.pagination.admin') }}</div>
    @endif
</div>
