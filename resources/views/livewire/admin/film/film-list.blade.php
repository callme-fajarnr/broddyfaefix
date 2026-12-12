<div class="page">
    <x-admin.header title="Film" subtitle="Video YouTube yang tampil di halaman Film.">
        <a class="btn btn-primary" href="{{ route('admin.film.create') }}" wire:navigate>
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah film
        </a>
    </x-admin.header>

    <div class="panel">
        @if ($films->isEmpty())
            <x-admin.empty title="Belum ada film" :create="route('admin.film.create')" />
        @else
            <table class="table">
                <thead><tr><th>Video</th><th>Tahun</th><th class="end"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($films as $film)
                        {{-- cukup gambar mini; memuat pemutar YouTube per baris membuat halaman berat --}}
                        @php($videoId = preg_match('/(?:v=|youtu\.be\/|embed\/)([\w-]+)/', $film->link_youtube, $m) ? $m[1] : null)
                        <tr wire:key="film-{{ $film->id }}">
                            <td>
                                <div class="item">
                                    @if ($videoId)
                                        <img class="thumb thumb-wide" src="https://img.youtube.com/vi/{{ $videoId }}/mqdefault.jpg" alt="" loading="lazy">
                                    @endif
                                    <div>
                                        <strong>{{ $film->judul }}</strong>
                                        <span><a href="{{ $film->link_youtube }}" target="_blank" rel="noopener">Buka di YouTube</a></span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Tahun" class="num">{{ $film->tahun }}</td>
                            <td class="end"><x-admin.actions type="film" :id="$film->id" :name="$film->judul" :edit="route('admin.film.edit', $film)" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $films->links('vendor.pagination.admin') }}
        @endif
    </div>
</div>
