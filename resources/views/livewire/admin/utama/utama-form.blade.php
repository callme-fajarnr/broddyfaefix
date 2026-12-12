<div class="page page-narrow">
    <x-admin.header :title="$mode === 'create' ? 'Tambah galeri beranda' : 'Ubah galeri beranda'" :back="route('admin.utama.index')" />

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-body">
            <div class="fields">
                @foreach ([1 => 'Collab', 2 => 'Info', 3 => 'Film', 4 => 'Souvenir', 5 => 'Musik', 6 => 'Show'] as $i => $target)
                    <x-admin.image wire:key="foto-{{ $i }}" name="foto{{ $i }}" label="Foto {{ $i }} · menuju {{ $target }}" ratio="4 / 3"
                        :file="$this->{'foto' . $i}" :existing="$this->{'existingFoto' . $i}" />
                @endforeach
            </div>
        </div>
        <x-admin.form-actions :cancel="route('admin.utama.index')" uploads="foto1,foto2,foto3,foto4,foto5,foto6" />
    </form>
</div>
