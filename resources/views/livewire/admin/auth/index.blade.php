<div class="page">
    <x-admin.header title="Akun" subtitle="Orang yang bisa masuk ke panel ini." />

    @if (session()->has('success'))
        <div class="notice" role="status">{{ session('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="notice danger" role="alert">{{ session('error') }}</div>
    @endif

    <div class="panel">
        <table class="table">
            <thead><tr><th>Pengguna</th><th>Role</th><th>Login terakhir</th><th class="end"><span class="sr-only">Aksi</span></th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr wire:key="user-{{ $user->id }}">
                        <td>
                            <div class="item">
                                <div class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                                <div>
                                    <strong>{{ $user->name }}@if ($user->id === auth()->id()) <span class="tag" style="display:inline-block">Anda</span>@endif</strong>
                                    <span>{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td data-label="Role">
                            <select class="input" style="width: auto" aria-label="Role {{ $user->name }}"
                                wire:key="role-{{ $user->id }}-{{ $user->role }}"
                                wire:change="changeRole({{ $user->id }}, $event.target.value)" @disabled($user->id === auth()->id())>
                                @foreach (\App\Models\User::ROLES as $value => $label)
                                    <option value="{{ $value }}" @selected($user->role === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td data-label="Login terakhir" class="nowrap">{{ $user->last_login_at ? $user->last_login_at->locale('id')->diffForHumans() : 'Belum pernah' }}</td>
                        <td class="end">
                            <div class="actions">
                                <button type="button" class="icon-btn" wire:click="startReset({{ $user->id }})"
                                    @disabled($user->id === auth()->id())
                                    title="Atur ulang password" aria-label="Atur ulang password {{ $user->name }}">
                                    <i class="bi bi-key"></i>
                                </button>
                                <button type="button" class="icon-btn danger" wire:click="delete({{ $user->id }})"
                                    wire:confirm="Yakin hapus akun {{ $user->email }}?" @disabled($user->id === auth()->id())
                                    title="Hapus" aria-label="Hapus {{ $user->name }}">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @if ($resetId === $user->id)
                        <tr class="reset-row" wire:key="reset-{{ $user->id }}">
                            <td colspan="4">
                                <form class="reset-form" wire:submit.prevent="resetPassword">
                                    <x-admin.field label="Password baru untuk {{ $user->name }}" for="newPassword"
                                        hint="Minimal 8 karakter. Salin sebelum menyimpan; akun ini akan keluar dari semua perangkat.">
                                        <input wire:model="newPassword" type="text" id="newPassword" class="input"
                                            autocomplete="off" required minlength="8" autofocus>
                                    </x-admin.field>
                                    <div class="actions reset-actions">
                                        <button type="button" class="btn" wire:click="generatePassword">Buat acak</button>
                                        <button type="button" class="btn" wire:click="cancelReset">Batal</button>
                                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="resetPassword">Simpan password</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>

    <form class="panel" wire:submit.prevent="store">
        <div class="panel-head"><h2>Tambah Akun</h2></div>
        <div class="panel-body">
            <div class="fields">
                <x-admin.field label="Nama lengkap" for="name">
                    <input wire:model="name" type="text" id="name" class="input" autocomplete="off" required>
                </x-admin.field>
                <x-admin.field label="Email" for="email">
                    <input wire:model="email" type="email" id="email" class="input" autocomplete="off" required>
                </x-admin.field>
                <x-admin.field label="Password" for="password" hint="Minimal 8 karakter.">
                    <input wire:model="password" type="password" id="password" class="input" autocomplete="new-password" required minlength="8">
                </x-admin.field>
                <x-admin.field label="Role" for="role" hint="Admin hanya mengelola konten.">
                    <select wire:model="role" id="role" class="input">
                        @foreach (\App\Models\User::ROLES as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </x-admin.field>
            </div>
        </div>
        <div class="panel-foot">
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="store">Tambah akun</button>
        </div>
    </form>
</div>
