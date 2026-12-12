<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ResetPassword extends Component
{
    #[Locked]
    public $token = '';

    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    public function mount(string $token)
    {
        $this->token = $token;
        $this->email = (string) request()->query('email', '');
    }

    public function save()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $this->only(['email', 'password', 'password_confirmation', 'token']),
            fn (User $user, string $password) => $user->changePassword($password),
        );

        if ($status !== Password::PASSWORD_RESET) {
            $this->addError('email', 'Tautan tidak berlaku atau sudah kedaluwarsa. Minta tautan baru.');
            return;
        }

        session()->flash('status', 'Password sudah diganti. Silakan masuk.');

        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.reset-password')
            ->layout('layout.guest', ['title' => 'Password baru']);
    }
}
