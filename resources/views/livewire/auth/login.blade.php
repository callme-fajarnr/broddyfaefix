<div class="guest">
    <div class="login">
        <form wire:submit.prevent="login" class="panel">
            <div class="panel-body">
                <h1>Masuk ke panel admin</h1>
                <p class="muted">Broddyfae</p>

                @if (session('status'))
                    <div class="notice" role="status" style="margin: 16px 0 0">{{ session('status') }}</div>
                @endif

                <x-admin.field label="Email" for="email">
                    <input wire:model="email" type="email" id="email" class="input" autocomplete="username" required autofocus
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                </x-admin.field>

                <x-admin.field label="Password" for="password">
                    <input wire:model="password" type="password" id="password" class="input" autocomplete="current-password" required
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                </x-admin.field>

                <div class="login-row">
                    <label class="check">
                        <input wire:model="remember" type="checkbox"> Ingat saya
                    </label>
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="login">Masuk</span>
                    <span wire:loading wire:target="login">Memeriksa…</span>
                </button>
            </div>
        </form>

        <a class="login-back" href="{{ route('home') }}">Kembali ke website</a>
    </div>
</div>
