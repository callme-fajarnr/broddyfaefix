<div class="page page-narrow">
    <x-admin.header :title="$mode === 'create' ? 'Tambah collab' : 'Ubah collab'" :back="route('admin.collab.index')" />

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-body">
            <div class="fields">
                <x-admin.image class="full" name="banner" label="Banner" ratio="16 / 6" :file="$banner" :existing="$existingBanner" />
                <x-admin.photos class="full" :slots="$slots" :uploads="$uploads" :max="\App\Support\Media::MAX_PHOTOS" :min="\App\Support\Media::MIN_PHOTOS" />
                <x-admin.field label="Judul" for="judul" >
                    <input wire:model="judul" type="text" id="judul" class="input" required aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Tahun" for="tahun" >
                    <input wire:model="tahun" type="text" id="tahun" class="input" required inputmode="numeric" aria-invalid="{{ $errors->has('tahun') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Deskripsi" for="deskripsi" class="full">
                    <textarea wire:model="deskripsi" id="deskripsi" class="input" rows="5" aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"></textarea>
                </x-admin.field>
            </div>
        </div>
        <x-admin.form-actions :cancel="route('admin.collab.index')" uploads="banner,uploads" />
    </form>
</div>
