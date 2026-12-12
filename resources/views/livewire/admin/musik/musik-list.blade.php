<div class="page">
    <x-admin.header title="Musik" subtitle="Rilisan yang tampil di halaman Music.">
        <a class="btn btn-primary" href="{{ route('admin.musik.create') }}" wire:navigate>
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah musik
        </a>
    </x-admin.header>

    <div class="panel">
        @if ($musiks->isEmpty())
            <x-admin.empty title="Belum ada musik" :create="route('admin.musik.create')" />
        @else
            <table class="table">
                <thead><tr><th>Rilisan</th><th>Tautan</th><th class="end"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($musiks as $item)
                        <tr wire:key="musik-{{ $item->id }}">
                            <td>
                                <div class="item">
                                    <img class="thumb" src="{{ \App\Support\Media::url($item->cover) }}" alt="" loading="lazy">
                                    <div><strong>{{ $item->judul }}</strong><span>{{ $item->ciptaan }}</span></div>
                                </div>
                            </td>
                            <td data-label="Tautan">
                                <div class="links">
                                    @foreach (['link_direct' => ['Direct', 'bi-link-45deg'], 'link_spotify' => ['Spotify', 'bi-spotify'], 'link_itunes' => ['iTunes', 'bi-apple']] as $field => [$label, $icon])
                                        @if ($item->$field)
                                            <a class="icon-btn" href="{{ $item->$field }}" target="_blank" rel="noopener" title="{{ $label }}" aria-label="{{ $label }}"><i class="bi {{ $icon }}"></i></a>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="end"><x-admin.actions type="musik" :id="$item->id" :name="$item->judul" :edit="route('admin.musik.edit', $item)" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $musiks->links('vendor.pagination.admin') }}
        @endif
    </div>
</div>
