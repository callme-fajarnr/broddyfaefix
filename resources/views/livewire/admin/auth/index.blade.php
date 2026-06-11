<div class="container-fluid">

    <div class="card shadow-sm border-0">

        {{-- Header --}}
        <div class="card-body border-bottom">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <div>
                    <h4 class="fw-bold mb-1">
                        <i class="bi bi-people-fill me-2 text-primary"></i>
                        Manajemen Akun
                    </h4>

                    <small class="text-muted">
                        Kelola akun administrator yang dapat mengakses dashboard
                    </small>
                </div>

                <span class="badge bg-primary fs-6 px-3 py-2">
                    {{ $users->count() }} Akun
                </span>

            </div>

        </div>

        {{-- Alert --}}
        @if (session()->has('success'))
            <div class="px-4 pt-4">
                <div class="alert alert-success border-0 shadow-sm">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{-- Form --}}
        <div class="card-body">

            <form wire:submit.prevent="store">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Nama Lengkap
                        </label>

                        <input type="text" class="form-control" placeholder="Masukkan nama" wire:model="name">

                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Email
                        </label>

                        <input type="email" class="form-control" placeholder="Masukkan email" wire:model="email">

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Password
                        </label>

                        <input type="password" class="form-control" placeholder="Masukkan password"
                            wire:model="password">

                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="mt-4">

                    <button class="btn btn-primary px-4 rounded-pill">

                        <i class="bi bi-person-plus-fill me-2"></i>
                        Tambah Akun

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- Table --}}
    <div class="card shadow-sm border-0 mt-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th>Dibuat</th>
                            <th width="120">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $user)
                            <tr>

                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="user-avatar-table">

                                            {{ strtoupper(substr($user->name, 0, 1)) }}

                                        </div>

                                        <div>

                                            <div class="fw-semibold">
                                                {{ $user->name }}
                                            </div>

                                            <small class="text-muted">
                                                Administrator
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>

                                    <span class="badge bg-light text-dark">

                                        {{ $user->created_at->format('d M Y') }}

                                    </span>

                                </td>

                                <td>

                                    <button class="btn btn-danger btn-sm rounded-pill"
                                        wire:click="delete({{ $user->id }})">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center py-5 text-muted">

                                    <i class="bi bi-person-x fs-3 d-block mb-2"></i>

                                    Belum ada akun

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
