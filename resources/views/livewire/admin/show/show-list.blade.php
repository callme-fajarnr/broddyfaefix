<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    @php
                        $breadcrumbs = [
                            ['name' => 'Beranda', 'url' => route('admin.dashboard')],
                            ['name' => 'Data Show'],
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
                                <i class="bi bi-calendar-event me-2"></i>
                                Data Show
                            </h4>

                            <small class="text-muted">
                                Kelola seluruh data show dan event
                            </small>
                        </div>

                        <a wire:navigate href="{{ route('admin.show.create') }}"
                            class="btn btn-primary rounded-pill px-4">

                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Show

                        </a>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Acara</th>
                                    <th>Deskripsi</th>
                                    <th>Tempat</th>
                                    <th>Status Tiket</th>
                                    <th width="120">Aksi</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($shows as $item)
                                    <tr data-row-id="{{ $item->id }}">

                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $item->tanggal }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $item->name_acara }}
                                            </div>
                                        </td>

                                        <td style="max-width:300px;">
                                            {{ Str::limit($item->deskripsi, 80) }}
                                        </td>

                                        <td>
                                            {{ $item->tempat }}
                                        </td>

                                        <td>

                                            <div class="form-check form-switch d-inline-flex align-items-center gap-2"
                                                wire:key="tiket-{{ $item->id }}">

                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    wire:click="toggleTiket('{{ $item->id }}')"
                                                    {{ $item->tiket ? 'checked' : '' }}>

                                                <label class="form-check-label mb-0">

                                                    @if ($item->tiket)
                                                        <span class="badge bg-success">
                                                            Available
                                                        </span>
                                                    @else
                                                        <span class="badge bg-danger">
                                                            Sold
                                                        </span>
                                                    @endif

                                                </label>

                                            </div>

                                        </td>

                                        <td>

                                            <div class="d-flex gap-1">

                                                <a wire:navigate href="{{ route('admin.show.edit', $item) }}"
                                                    class="btn btn-warning btn-sm">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <button type="button" class="btn btn-danger btn-sm delete-show-btn"
                                                    data-id="{{ $item->id }}">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6" class="text-center py-5 text-muted">
                                            Belum ada data show
                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    @if ($shows->hasPages())
                        <div class="mt-4 d-flex justify-content-center">

                            {{ $shows->links('vendor.pagination.bootstrap-5') }}

                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>
