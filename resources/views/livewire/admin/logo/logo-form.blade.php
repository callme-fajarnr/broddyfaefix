<div class="page page-narrow">
    <x-admin.header :title="$mode === 'create' ? 'Tambah logo' : 'Ubah logo'" :back="route('admin.logo.index')" />

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-body">
            <x-admin.image style="max-width: 320px" name="uploadedLogo" label="Logo" ratio="2" :file="$uploadedLogo" :existing="$existingLogo"
                hint="PNG berlatar transparan paling bagus. Maksimal 5 MB." />
        </div>
        <x-admin.form-actions :cancel="route('admin.logo.index')" uploads="uploadedLogo" />
    </form>
</div>
