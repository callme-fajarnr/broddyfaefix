<div class="page">
    <x-admin.header title="Show" subtitle="Jadwal penampilan di halaman Show.">
        <a class="btn btn-primary" href="{{ route('admin.show.create') }}" wire:navigate>
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah show
        </a>
    </x-admin.header>

    <div class="panel">
        @if ($shows->isEmpty())
            <x-admin.empty title="Belum ada jadwal show" :create="route('admin.show.create')" />
        @else
            <table class="table">
                <thead><tr><th>Acara</th><th>Tempat</th><th>Tiket</th><th class="end"><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($shows as $item)
                        @php($date = \Carbon\Carbon::parse($item->tanggal))
                        <tr wire:key="show-{{ $item->id }}">
                            <td>
                                <div class="item">
                                    <div class="date"><b>{{ $date->format('d') }}</b><small>{{ $date->locale('id')->translatedFormat('M Y') }}</small></div>
                                    <div><strong>{{ $item->name_acara }}</strong><span class="clamp">{{ $item->deskripsi }}</span></div>
                                </div>
                            </td>
                            <td data-label="Tempat">{{ $item->tempat }}</td>
                            <td data-label="Tiket">
                                <label class="switch" wire:key="tiket-{{ $item->id }}-{{ (int) $item->tiket }}">
                                    <input type="checkbox" role="switch" wire:click="toggleTiket('{{ $item->id }}')" @checked($item->tiket)>
                                    <span>{{ $item->tiket ? 'Tersedia' : 'Habis' }}</span>
                                </label>
                            </td>
                            <td class="end"><x-admin.actions type="show" :id="$item->id" :name="$item->name_acara" :edit="route('admin.show.edit', $item)" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $shows->links('vendor.pagination.admin') }}
        @endif
    </div>
</div>
