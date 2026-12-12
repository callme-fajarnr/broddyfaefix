<div class="page page-narrow">
    <x-admin.header :title="$mode === 'create' ? 'Tambah info' : 'Ubah info'" :back="route('admin.info.index')" />

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-head"><h2>Profil</h2></div>
        <div class="panel-body">
            <div class="fields">
                <x-admin.image class="full" style="max-width: 240px" name="image" label="Foto profil" ratio="3 / 4" :file="$image" :existing="$existingImage" />
                <x-admin.field label="Biografi" for="deskripsi" class="full">
                    <textarea wire:model="deskripsi" id="deskripsi" class="input" rows="7" aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"></textarea>
                </x-admin.field>
            </div>
        </div>
        <div class="panel-head" style="border-top: 1px solid var(--line)"><h2>Kontak</h2></div>
        <div class="panel-body">
            <div class="fields">
                <x-admin.field label="Email bisnis" for="email_bisnis" >
                    <input wire:model="email_bisnis" type="email" id="email_bisnis" class="input"  aria-invalid="{{ $errors->has('email_bisnis') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Email label" for="email_label" >
                    <input wire:model="email_label" type="email" id="email_label" class="input"  aria-invalid="{{ $errors->has('email_label') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Email booking" for="email_booking" >
                    <input wire:model="email_booking" type="email" id="email_booking" class="input"  aria-invalid="{{ $errors->has('email_booking') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Nomor booking" for="nomor_booking" >
                    <input wire:model="nomor_booking" type="tel" id="nomor_booking" class="input" maxlength="20" aria-invalid="{{ $errors->has('nomor_booking') ? 'true' : 'false' }}">
                </x-admin.field>
            </div>
        </div>
        <div class="panel-head" style="border-top: 1px solid var(--line)"><h2>Media sosial</h2></div>
        <div class="panel-body">
            <div class="fields">
                <x-admin.field label="Instagram" for="instagram" >
                    <input wire:model="instagram" type="url" id="instagram" class="input" placeholder="https://instagram.com/..." aria-invalid="{{ $errors->has('instagram') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Spotify" for="spotify" >
                    <input wire:model="spotify" type="url" id="spotify" class="input" placeholder="https://open.spotify.com/..." aria-invalid="{{ $errors->has('spotify') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="iTunes / Apple Music" for="itunes" >
                    <input wire:model="itunes" type="url" id="itunes" class="input" placeholder="https://music.apple.com/..." aria-invalid="{{ $errors->has('itunes') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="YouTube" for="youtube" >
                    <input wire:model="youtube" type="url" id="youtube" class="input" placeholder="https://youtube.com/..." aria-invalid="{{ $errors->has('youtube') ? 'true' : 'false' }}">
                </x-admin.field>
            </div>
        </div>
        <x-admin.form-actions :cancel="route('admin.info.index')" uploads="image" />
    </form>
</div>
