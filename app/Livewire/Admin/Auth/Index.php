<?php

namespace App\Livewire\Admin\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Index extends Component
{
    public $name, $email, $password;
    public $role = User::ADMIN;
    public $users;

    // akun yang sedang diatur ulang passwordnya
    public ?int $resetId = null;
    public $newPassword = '';

    // dicek juga di setiap request Livewire, bukan hanya di route
    public function boot()
    {
        Gate::authorize('manage-users');
    }

    public function mount()
    {
        $this->loadUsers();
    }

    public function loadUsers()
    {
        $this->users = User::all();
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        User::forceCreate([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        $this->reset(['name', 'email', 'password', 'role']);
        $this->loadUsers();

        session()->flash('success', 'Akun baru berhasil ditambahkan!');
    }

    public function changeRole($id, $role)
    {
        // role sendiri tidak bisa diubah, jadi selalu tersisa minimal satu super admin
        if ((int) $id === auth()->id() || ! array_key_exists($role, User::ROLES)) {
            session()->flash('error', 'Role akun ini tidak bisa diubah.');
            $this->loadUsers();
            return;
        }

        User::find($id)?->forceFill(['role' => $role])->save();
        session()->flash('success', 'Role akun diperbarui.');
        $this->loadUsers();
    }

    public function startReset($id)
    {
        $this->resetErrorBag();
        $this->newPassword = '';
        $this->resetId = (int) $id === auth()->id() ? null : (int) $id;
    }

    public function cancelReset()
    {
        $this->reset(['resetId', 'newPassword']);
        $this->resetErrorBag();
    }

    public function generatePassword()
    {
        $this->newPassword = Str::password(12, symbols: false);
    }

    public function resetPassword()
    {
        // password sendiri diganti lewat halaman "Ganti password" (wajib password lama)
        $user = $this->resetId !== auth()->id() ? User::find($this->resetId) : null;

        if (! $user) {
            $this->cancelReset();
            return;
        }

        $this->validate(['newPassword' => 'required|string|min:8']);

        $user->changePassword($this->newPassword);
        $this->cancelReset();

        session()->flash('success', "Password {$user->email} sudah diganti. Berikan password baru itu ke pemilik akun.");
    }

    public function delete($id)
    {
        if ((int) $id === auth()->id()) {
            session()->flash('error', 'Akun yang sedang dipakai tidak bisa dihapus.');
            return;
        }

        User::find($id)?->delete();
        session()->flash('success', 'Akun berhasil dihapus.');
        $this->loadUsers();
    }

    #[Layout('layout.auth')]
    public function render()
    {
        return view('livewire.admin.auth.index');
    }
}
