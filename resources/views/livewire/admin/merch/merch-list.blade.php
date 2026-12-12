<div class="page">
    <x-admin.header title="Souvenir" subtitle="Produk yang tampil di halaman Souvenir.">
        <a class="btn btn-primary" href="{{ route('admin.merch.create') }}" wire:navigate>
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah souvenir
        </a>
    </x-admin.header>

    <div class="panel">
        @if ($merchs->isEmpty())
            <x-admin.empty title="Belum ada souvenir" :create="route('admin.merch.create')" />
        @else
            <table class="table">
                <thead><tr><th>Produk</th><th>Rilisan</th><th>Terjual habis</th><th class="end"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($merchs as $item)
                        <tr wire:key="merch-{{ $item->id }}">
                            <td>
                                <div class="item">
                                    <div class="thumbs">
                                        <img class="thumb" src="{{ \App\Support\Media::url($item->image1) }}" alt="" loading="lazy">
                                        <img class="thumb" src="{{ \App\Support\Media::url($item->image2) }}" alt="" loading="lazy">
                                    </div>
                                    <div>
                                        <strong>{{ $item->nama }}</strong>
                                        @if ($item->link_shopee)
                                            <span><a href="{{ $item->link_shopee }}" target="_blank" rel="noopener">Lihat di Shopee</a></span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="Rilisan" class="num">{{ $item->rilisan }}</td>
                            <td data-label="Terjual habis">
                                <label class="switch" wire:key="sold-{{ $item->id }}-{{ (int) $item->sold }}">
                                    <input type="checkbox" role="switch" wire:click="toggleSold('{{ $item->id }}')" @checked($item->sold)>
                                    <span>{{ $item->sold ? 'Sold out' : 'Tersedia' }}</span>
                                </label>
                            </td>
                            <td class="end"><x-admin.actions type="merch" :id="$item->id" :name="$item->nama" :edit="route('admin.merch.edit', $item)" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $merchs->links('vendor.pagination.admin') }}
        @endif
    </div>
</div>
