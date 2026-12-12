<?php

use Illuminate\Foundation\Inspiring;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cadangan terakhir bila lupa password dan email tidak bisa dipakai
Artisan::command('admin:reset-password {email?}', function (?string $email = null) {
    $email ??= $this->ask('Email akun');
    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error("Tidak ada akun dengan email {$email}.");

        return 1;
    }

    $password = $this->secret('Password baru (minimal 8 karakter)');

    if (mb_strlen((string) $password) < 8) {
        $this->error('Password minimal 8 karakter.');

        return 1;
    }

    $user->changePassword($password);
    $this->info("Password {$user->email} sudah diganti.");
})->purpose('Atur ulang password akun admin');

// Registrasi publik dimatikan; admin pertama dibuat lewat: php artisan admin:create
Artisan::command('admin:create', function () {
    $data = [
        'name' => $this->ask('Nama'),
        'email' => $this->ask('Email'),
        'password' => $this->secret('Password (minimal 8 karakter)'),
    ];

    $validator = Validator::make($data, [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    User::forceCreate($data + ['role' => User::SUPERADMIN]);
    $this->info('Akun super admin dibuat.');
})->purpose('Buat akun super admin baru');

// Hapus statistik lama setiap hari (butuh cron `php artisan schedule:run` di hosting)
Schedule::command('stats:prune')->daily();
