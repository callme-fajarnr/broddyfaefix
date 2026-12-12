<div class="guest">
    <div class="login">
        <form wire:submit.prevent="save" class="panel">
            <div class="panel-body">
                <h1>Buat password baru</h1>
                <p class="muted">Minimal 8 karakter.</p>

                <x-admin.field label="Email" for="email">
                    <input wire:model="email" type="email" id="email" class="input" autocomplete="username" required
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                </x-admin.field>
                <x-admin.field label="Password baru" for="password">
                    <input wire:model="password" type="password" id="password" class="input" autocomplete="new-password" required minlength="8" autofocus>
                </x-admin.field>
                <x-admin.field label="Ulangi password baru" for="password_confirmation">
                    <input wire:model="password_confirmation" type="password" id="password_confirmation" class="input" autocomplete="new-password" required>
                </x-admin.field>

                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">Simpan password</button>
            </div>
        </form>

        <a class="login-back" href="{{ route('password.request') }}">Minta tautan baru</a>
    </div>
</div>
