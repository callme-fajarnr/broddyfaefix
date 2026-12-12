<div class="page">
    <x-admin.header title="Halaman Utama" subtitle="Enam foto galeri di beranda website.">
        <a class="btn btn-primary" href="{{ route('admin.utama.create') }}" wire:navigate>
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah galeri
        </a>
    </x-admin.header>

    <div x-data="{ zoom: null }" @keydown.escape.window="zoom = null">
        @forelse ($utamas as $utama)
            <div class="panel" wire:key="utama-{{ $utama->id }}">
                <div class="gallery-row">
                    @foreach (range(1, 6) as $i)
                        @php($url = \App\Support\Media::url($utama->{'foto' . $i}))
                        <button type="button" data-src="{{ $url }}" @click="zoom = $el.dataset.src" aria-label="Perbesar foto {{ $i }}">
                            <img src="{{ $url }}" alt="Foto {{ $i }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
                <div class="card-foot">
                    <span class="muted">Ditambahkan {{ $utama->created_at->locale('id')->translatedFormat('j F Y') }}</span>
                    <x-admin.actions type="utama" :id="$utama->id" name="galeri beranda" :edit="route('admin.utama.edit', $utama)" />
                </div>
            </div>
        @empty
            <div class="panel"><x-admin.empty title="Belum ada foto beranda" :create="route('admin.utama.create')" /></div>
        @endforelse

        <div class="lightbox" x-show="zoom" x-cloak @click="zoom = null">
            <img :src="zoom" alt="">
        </div>
    </div>

    @if ($utamas->hasPages())
        <div class="panel">{{ $utamas->links('vendor.pagination.admin') }}</div>
    @endif
</div>
