<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class ForgotPassword extends Component
{
    public $email = '';
    public $sent = false;

    public function send()
    {
        $this->validate(['email' => 'required|email']);

        if (! $this->mailReady()) {
            return;
        }

        $key = 'forgot-password|' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Terlalu banyak permintaan. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.');
            return;
        }

        RateLimiter::hit($key, 600);

        // Jawaban selalu sama, supaya orang luar tidak bisa menebak email mana yang terdaftar.
        try {
            Password::sendResetLink(['email' => $this->email]);
        } catch (\Throwable $e) {
            report($e);
        }

        $this->sent = true;
    }

    /** Mailer "log" dan "array" tidak benar-benar mengirim email. */
    public function mailReady(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array'], true);
    }

    public function render()
    {
        return view('livewire.auth.forgot-password', ['mailReady' => $this->mailReady()])
            ->layout('layout.guest', ['title' => 'Lupa password']);
    }
}
