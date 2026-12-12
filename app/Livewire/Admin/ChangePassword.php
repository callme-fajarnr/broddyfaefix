<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ChangePassword extends Component
{
    public $current = '';
    public $password = '';
    public $password_confirmation = '';

    public function save()
    {
        $key = 'change-password|' . auth()->id();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('current', 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.');
            return;
        }

        RateLimiter::hit($key, 60);

        $this->validate([
            'current' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        RateLimiter::clear($key);

        // sesi yang sedang dipakai tetap masuk
        auth()->user()->changePassword($this->password, session()->getId());

        $this->reset();
        session()->flash('success', 'Password berhasil diganti. Perangkat lain otomatis keluar.');
    }

    #[Layout('layout.auth', ['title' => 'Ganti password'])]
    public function render()
    {
        return view('livewire.admin.change-password');
    }
}
