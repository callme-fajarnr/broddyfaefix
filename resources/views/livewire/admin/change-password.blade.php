<div class="page page-narrow">
    <x-admin.header title="Ganti password" :subtitle="auth()->user()->email" />

    @if (session()->has('success'))
        <div class="notice" role="status">{{ session('success') }}</div>
    @endif

    <form class="panel" wire:submit.prevent="save">
        <div class="panel-body">
            <div class="fields">
                <x-admin.field label="Password saat ini" for="current" class="full">
                    <input wire:model="current" type="password" id="current" class="input" autocomplete="current-password" required>
                </x-admin.field>
                <x-admin.field label="Password baru" for="password" hint="Minimal 8 karakter.">
                    <input wire:model="password" type="password" id="password" class="input" autocomplete="new-password" required minlength="8">
                </x-admin.field>
                <x-admin.field label="Ulangi password baru" for="password_confirmation">
                    <input wire:model="password_confirmation" type="password" id="password_confirmation" class="input" autocomplete="new-password" required>
                </x-admin.field>
            </div>
        </div>
        <div class="panel-foot">
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">Simpan password</button>
        </div>
    </form>
</div>
