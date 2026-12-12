<div class="page page-narrow">
    <x-admin.header :title="$mode === 'create' ? 'Tambah musik' : 'Ubah musik'" :back="route('admin.musik.index')" />

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-body">
            <div class="fields">
                <x-admin.image class="full" style="max-width: 260px" name="cover" label="Cover" :file="$cover" :existing="$existingCover" />
                <x-admin.field label="Judul" for="judul" >
                    <input wire:model="judul" type="text" id="judul" class="input" required aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Ciptaan" for="ciptaan" >
                    <input wire:model="ciptaan" type="text" id="ciptaan" class="input" required aria-invalid="{{ $errors->has('ciptaan') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Link direct" for="link_direct" class="full">
                    <input wire:model="link_direct" type="url" id="link_direct" class="input" placeholder="https://..." aria-invalid="{{ $errors->has('link_direct') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Link Spotify" for="link_spotify" >
                    <input wire:model="link_spotify" type="url" id="link_spotify" class="input" placeholder="https://open.spotify.com/..." aria-invalid="{{ $errors->has('link_spotify') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Link iTunes / Apple Music" for="link_itunes" >
                    <input wire:model="link_itunes" type="url" id="link_itunes" class="input" placeholder="https://music.apple.com/..." aria-invalid="{{ $errors->has('link_itunes') ? 'true' : 'false' }}">
                </x-admin.field>
            </div>
        </div>
        <x-admin.form-actions :cancel="route('admin.musik.index')" uploads="cover" />
    </form>
</div>
