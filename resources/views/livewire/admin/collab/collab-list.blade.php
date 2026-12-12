<div class="page">
    <x-admin.header title="Collab" subtitle="Dokumentasi kolaborasi di halaman Collab.">
        <a class="btn btn-primary" href="{{ route('admin.collab.create') }}" wire:navigate>
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah collab
        </a>
    </x-admin.header>

    <div class="panel">
        @if ($collabs->isEmpty())
            <x-admin.empty title="Belum ada collab" :create="route('admin.collab.create')" />
        @else
            <table class="table">
                <thead><tr><th>Kolaborasi</th><th>Galeri</th><th>Tahun</th><th class="end"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($collabs as $item)
                        <tr wire:key="collab-{{ $item->id }}">
                            <td>
                                <div class="item">
                                    <img class="thumb thumb-wide" src="{{ \App\Support\Media::url($item->banner) }}" alt="" loading="lazy">
                                    <div><strong>{{ $item->judul }}</strong><span class="clamp">{{ $item->deskripsi }}</span></div>
                                </div>
                            </td>
                            <td data-label="Galeri">
                                <div class="thumbs">
                                    @foreach (array_slice($item->photos(), 0, 4) as $image)
                                        <img class="thumb" src="{{ \App\Support\Media::url($image) }}" alt="" loading="lazy">
                                    @endforeach
                                </div>
                            </td>
                            <td data-label="Tahun" class="num">{{ $item->tahun }}</td>
                            <td class="end"><x-admin.actions type="collab" :id="$item->id" :name="$item->judul" :edit="route('admin.collab.edit', $item)" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $collabs->links('vendor.pagination.admin') }}
        @endif
    </div>
</div>
