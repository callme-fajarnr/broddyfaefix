<div class="page">
    <x-admin.header title="Info" subtitle="Biografi dan kontak di halaman Info. Data pertama yang ditampilkan.">
        <a class="btn btn-primary" href="{{ route('admin.info.create') }}" wire:navigate>
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah info
        </a>
    </x-admin.header>

    @forelse ($infos as $item)
        <div class="panel" wire:key="info-{{ $item->id }}">
            <div class="profile">
                <img src="{{ \App\Support\Media::url($item->image) }}" alt="Foto profil">
                <div>
                    <p>{!! nl2br(e($item->deskripsi)) !!}</p>
                    <dl class="details">
                        @foreach (['email_bisnis' => 'Email bisnis', 'email_label' => 'Email label', 'email_booking' => 'Email booking', 'nomor_booking' => 'Nomor booking', 'instagram' => 'Instagram', 'spotify' => 'Spotify', 'itunes' => 'iTunes', 'youtube' => 'YouTube'] as $field => $label)
                            <dt>{{ $label }}</dt>
                            <dd>
                                @if (! $item->$field)
                                    <span class="muted">Belum diisi</span>
                                @elseif (str_starts_with($item->$field, 'http'))
                                    <a href="{{ $item->$field }}" target="_blank" rel="noopener">{{ $item->$field }}</a>
                                @else
                                    {{ $item->$field }}
                                @endif
                            </dd>
                        @endforeach
                    </dl>
                </div>
            </div>
            <div class="card-foot">
                <span class="muted">Diperbarui {{ $item->updated_at->locale('id')->diffForHumans() }}</span>
                <x-admin.actions type="info" :id="$item->id" name="info" :edit="route('admin.info.edit', $item)" />
            </div>
        </div>
    @empty
        <div class="panel"><x-admin.empty title="Belum ada info" :create="route('admin.info.create')" /></div>
    @endforelse

    @if ($infos->hasPages())
        <div class="panel">{{ $infos->links('vendor.pagination.admin') }}</div>
    @endif
</div>
