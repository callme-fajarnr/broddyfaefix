<?php

namespace App\Livewire\Auth;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\RateLimiter;

use Illuminate\Support\Str;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $key = Str::lower($this->email) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.');
            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::clear($key);
            session()->regenerate();
            Auth::user()->forceFill(['last_login_at' => now()])->saveQuietly();

            // arahkan ke dashboard
            return redirect()->route('admin.dashboard');
        }

        RateLimiter::hit($key, 60);
        ActivityLog::create(['action' => 'login_failed', 'subject' => 'Akun', 'label' => mb_substr((string) $this->email, 0, 255)]);
        $this->addError('email', 'Email atau password salah.');
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('layout.guest');
    }
}
