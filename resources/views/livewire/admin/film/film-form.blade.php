<div class="page page-narrow">
    <x-admin.header :title="$mode === 'create' ? 'Tambah film' : 'Ubah film'" :back="route('admin.film.index')" />

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-body">
            <div class="fields">
                <x-admin.field label="Judul film" for="judul" class="full">
                    <input wire:model="judul" type="text" id="judul" class="input" required aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Link YouTube" for="link_youtube">
                    <input wire:model.blur="link_youtube" type="url" id="link_youtube" class="input" required placeholder="https://youtube.com/watch?v=..."
                        aria-invalid="{{ $errors->has('link_youtube') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Tahun rilis" for="tahun" >
                    <input wire:model="tahun" type="number" id="tahun" class="input" required min="1900" max="2100" aria-invalid="{{ $errors->has('tahun') ? 'true' : 'false' }}">
                </x-admin.field>
                @if (preg_match('/(?:v=|youtu\.be\/)([\w-]+)/', $link_youtube, $match))
                    <div class="field full">
                        <iframe class="video" src="https://www.youtube.com/embed/{{ $match[1] }}" title="Pratinjau video" allowfullscreen></iframe>
                    </div>
                @endif
            </div>
        </div>
        <x-admin.form-actions :cancel="route('admin.film.index')" />
    </form>
</div>
