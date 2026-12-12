<div class="page page-narrow">
    <x-admin.header :title="$mode === 'create' ? 'Tambah show' : 'Ubah show'" :back="route('admin.show.index')" />

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-body">
            <div class="fields">
                <x-admin.field label="Nama acara" for="name_acara" class="full">
                    <input wire:model="name_acara" type="text" id="name_acara" class="input" required aria-invalid="{{ $errors->has('name_acara') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Tanggal" for="tanggal" >
                    <input wire:model="tanggal" type="date" id="tanggal" class="input" required aria-invalid="{{ $errors->has('tanggal') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Tempat" for="tempat" >
                    <input wire:model="tempat" type="text" id="tempat" class="input" required aria-invalid="{{ $errors->has('tempat') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Deskripsi" for="deskripsi" class="full">
                    <textarea wire:model="deskripsi" id="deskripsi" class="input" rows="4" aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"></textarea>
                </x-admin.field>
                <x-admin.field label="Link beli tiket" for="link_tiket" class="full" hint="Opsional. Tombol BUY TICKET muncul bila diisi dan tiket tersedia.">
                    <input wire:model="link_tiket" type="url" id="link_tiket" class="input" placeholder="https://..." aria-invalid="{{ $errors->has('link_tiket') ? 'true' : 'false' }}">
                </x-admin.field>
                <div class="field full">
                    <label class="switch">
                        <input type="checkbox" role="switch" wire:model.live="tiket">
                        <span>{{ $tiket ? 'Tiket tersedia' : 'Tiket habis' }}</span>
                    </label>
                </div>
            </div>
        </div>
        <x-admin.form-actions :cancel="route('admin.show.index')" />
    </form>
</div>
