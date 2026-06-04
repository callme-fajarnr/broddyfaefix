<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    @php
                        $breadcrumbs = [
                            ['name' => 'Beranda', 'url' => route('admin.dashboard')],
                            ['name' => 'Data Info'],
                        ];
                    @endphp
                    <x-breadcrumb :items="$breadcrumbs" class="float-sm-end" />
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div
                        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

                        <div>
                            <h4 class="fw-bold mb-1">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Data Info
                            </h4>

                            <small class="text-muted">
                                Kelola seluruh data informasi
                            </small>
                        </div>

                        <a wire:navigate href="{{ route('admin.info.create') }}"
                            class="btn btn-primary rounded-pill px-4">

                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Info

                        </a>

                    </div>
                    <!-- Table -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">

                                <tr>
                                    <th width="90">Image</th>
                                    <th>Deskripsi</th>
                                    <th>Email Bisnis</th>
                                    <th>Email Label</th>
                                    <th>Email Booking</th>
                                    <th>Nomor Booking</th>
                                    <th>Youtube</th>
                                    <th>iTunes</th>
                                    <th>Spotify</th>
                                    <th>Instagram</th>
                                    <th width="120">Aksi</th>
                                </tr>

                            </thead>
                            <tbody>

                                @forelse ($infos as $item)
                                    <tr data-row-id="{{ $item->id }}">

                                        <td>

                                            @if ($item->image)
                                                <img src="{{ asset('storage/img/' . $item->image) }}" alt="Info Image"
                                                    width="60" height="60" class="rounded border shadow-sm"
                                                    style="object-fit:cover;">
                                            @else
                                                <span class="badge bg-secondary">
                                                    No Image
                                                </span>
                                            @endif

                                        </td>

                                        <td style="min-width:250px; max-width:350px;">

                                            <div class="text-start">
                                                {{ Str::limit($item->deskripsi, 100) }}
                                            </div>

                                        </td>

                                        <td>{{ $item->email_bisnis ?: '-' }}</td>

                                        <td>{{ $item->email_label ?: '-' }}</td>

                                        <td>{{ $item->email_booking ?: '-' }}</td>

                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $item->nomor_booking ?: '-' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($item->youtube)
                                                <a href="{{ $item->youtube }}" target="_blank"
                                                    class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-youtube"></i>
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            @if ($item->itunes)
                                                <a href="{{ $item->itunes }}" target="_blank"
                                                    class="btn btn-outline-dark btn-sm">
                                                    <i class="bi bi-music-note"></i>
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            @if ($item->spotify)
                                                <a href="{{ $item->spotify }}" target="_blank"
                                                    class="btn btn-outline-success btn-sm">
                                                    <i class="bi bi-spotify"></i>
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            @if ($item->instagram)
                                                <a href="{{ $item->instagram }}" target="_blank"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-instagram"></i>
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>

                                            <div class="d-flex justify-content-center gap-1">

                                                <a wire:navigate href="{{ route('admin.info.edit', $item) }}"
                                                    class="btn btn-warning btn-sm">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <button type="button" class="btn btn-danger btn-sm delete-info-btn"
                                                    data-id="{{ $item->id }}">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="11" class="text-center py-5 text-muted">

                                            <i class="bi bi-info-circle fs-1 d-block mb-2"></i>

                                            Belum ada data info

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($infos->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $infos->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>
