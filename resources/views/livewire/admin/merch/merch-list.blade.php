<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    @php
                        $breadcrumbs = [
                            ['name' => 'Beranda', 'url' => route('admin.dashboard')],
                            ['name' => 'Data Merch'],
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
                                <i class="bi bi-bag-check-fill me-2"></i>
                                Data Merch
                            </h4>

                            <small class="text-muted">
                                Kelola seluruh data merchandise
                            </small>
                        </div>

                        <a wire:navigate href="{{ route('admin.merch.create') }}"
                            class="btn btn-primary rounded-pill px-4">

                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Merch

                        </a>

                    </div>

                    <!-- Table -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">

                                <tr>
                                    <th width="90">Image 1</th>
                                    <th width="90">Image 2</th>
                                    <th>Nama</th>
                                    <th width="120">Rilisan</th>
                                    <th width="150">Status</th>
                                    <th>Link Shopee</th>
                                    <th width="120">Aksi</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($merchs as $item)
                                    <tr data-row-id="{{ $item->id }}">

                                        <td>

                                            @if ($item->image1)
                                                <img src="{{ asset('storage/img/' . $item->image1) }}"
                                                    alt="Merch Image 1" width="60" height="60"
                                                    class="rounded border shadow-sm" style="object-fit:cover;">
                                            @else
                                                <span class="badge bg-secondary">
                                                    No Image
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            @if ($item->image2)
                                                <img src="{{ asset('storage/img/' . $item->image2) }}"
                                                    alt="Merch Image 2" width="60" height="60"
                                                    class="rounded border shadow-sm" style="object-fit:cover;">
                                            @else
                                                <span class="badge bg-secondary">
                                                    No Image
                                                </span>
                                            @endif

                                        </td>

                                        <td class="fw-semibold">
                                            {{ $item->nama }}
                                        </td>

                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $item->rilisan }}
                                            </span>
                                        </td>

                                        <td>

                                            <div class="form-check form-switch d-inline-flex align-items-center gap-2"
                                                wire:key="sold-{{ $item->id }}">

                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    wire:click="toggleSold('{{ $item->id }}')"
                                                    {{ $item->sold ? 'checked' : '' }}>

                                                <label class="form-check-label mb-0">

                                                    @if ($item->sold)
                                                        <span class="badge bg-danger">
                                                            Sold
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            Available
                                                        </span>
                                                    @endif

                                                </label>

                                            </div>

                                        </td>

                                        <td>

                                            @if ($item->link_shopee)
                                                <a href="{{ $item->link_shopee }}" target="_blank"
                                                    class="btn btn-outline-success btn-sm">

                                                    <i class="bi bi-bag-fill"></i>

                                                </a>
                                            @else
                                                -
                                            @endif

                                        </td>

                                        <td>

                                            <div class="d-flex justify-content-center gap-1">

                                                <a wire:navigate href="{{ route('admin.merch.edit', $item) }}"
                                                    class="btn btn-warning btn-sm">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <button type="button" class="btn btn-danger btn-sm delete-merch-btn"
                                                    data-id="{{ $item->id }}">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="text-center py-5 text-muted">

                                            <i class="bi bi-bag-x fs-1 d-block mb-2"></i>

                                            Belum ada data merch

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->
                    @if ($merchs->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $merchs->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>
