<div class="guest">
    <div class="login">
        <form wire:submit.prevent="send" class="panel">
            <div class="panel-body">
                <h1>Lupa password</h1>

                @if (! $mailReady)
                    <p class="muted" style="margin-top: 12px">Pengiriman email belum diaktifkan di server ini.</p>
                    <p style="margin-top: 12px">Minta <strong>Super Admin</strong> mengatur ulang password Anda lewat menu <strong>Akun</strong>.</p>
                    <p class="muted" style="margin-top: 12px">Kalau Anda sendiri Super Admin dan tidak ada Super Admin lain, minta pengelola server menjalankan <code>php artisan admin:reset-password</code>.</p>
                @elseif ($sent)
                    <div class="notice" role="status" style="margin: 16px 0 0">
                        Kalau email itu terdaftar, tautan untuk membuat password baru sudah dikirim. Periksa juga folder spam.
                    </div>
                @else
                    <p class="muted">Kami kirim tautan ke email akun Anda.</p>

                    <x-admin.field label="Email" for="email">
                        <input wire:model="email" type="email" id="email" class="input" autocomplete="username" required autofocus
                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                    </x-admin.field>

                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="send">Kirim tautan</span>
                        <span wire:loading wire:target="send">Mengirim…</span>
                    </button>
                @endif
            </div>
        </form>

        <a class="login-back" href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </div>
</div>
