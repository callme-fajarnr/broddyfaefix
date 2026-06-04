<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    @php
                        $breadcrumbs = [
                            ['name' => 'Beranda', 'url' => route('admin.dashboard')],
                            ['name' => 'Data Collab'],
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
                                <i class="bi bi-people-fill me-2"></i>
                                Data Collab
                            </h4>

                            <small class="text-muted">
                                Kelola seluruh data kolaborasi
                            </small>
                        </div>

                        <a wire:navigate href="{{ route('admin.collab.create') }}"
                            class="btn btn-primary rounded-pill px-4">

                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Collab

                        </a>

                    </div>

                    {{-- Desktop --}}
                    <div class="d-none d-lg-block">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th width="120">Banner</th>
                                        <th>Judul</th>
                                        <th width="100">Tahun</th>
                                        <th width="180">Gallery</th>
                                        <th>Deskripsi</th>
                                        <th width="120">Aksi</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($collabs as $item)

                                        <tr data-row-id="{{ $item->id }}">

                                            <td>

                                                @if ($item->banner)
                                                    <img src="{{ asset('storage/img/' . $item->banner) }}"
                                                        class="rounded border shadow-sm"
                                                        style="width:100px;height:60px;object-fit:cover;">
                                                @endif

                                            </td>

                                            <td>
                                                <div class="fw-semibold">
                                                    {{ $item->judul }}
                                                </div>
                                            </td>

                                            <td>
                                                <span class="badge bg-primary">
                                                    {{ $item->tahun }}
                                                </span>
                                            </td>

                                            <td>

                                                <div class="d-flex gap-1">

                                                    @foreach ([$item->image1, $item->image2, $item->image3] as $img)
                                                        @if ($img)
                                                            <img src="{{ asset('storage/img/' . $img) }}"
                                                                class="rounded border" width="45" height="45"
                                                                style="object-fit:cover;">
                                                        @endif
                                                    @endforeach

                                                </div>

                                            </td>

                                            <td style="max-width:300px;">
                                                {{ Str::limit($item->deskripsi, 80) }}
                                            </td>

                                            <td>

                                                <div class="d-flex gap-1">

                                                    <a wire:navigate href="{{ route('admin.collab.edit', $item) }}"
                                                        class="btn btn-warning btn-sm">

                                                        <i class="bi bi-pencil-square"></i>

                                                    </a>

                                                    <button type="button"
                                                        class="btn btn-danger btn-sm delete-collab-btn"
                                                        data-id="{{ $item->id }}">

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </div>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                Belum ada data collab
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                    {{-- Mobile --}}
                    <div class="d-lg-none">

                        <div class="row g-3">

                            @forelse($collabs as $item)

                                <div class="col-12">

                                    <div class="card border-0 shadow-sm">

                                        @if ($item->banner)
                                            <img src="{{ asset('storage/img/' . $item->banner) }}" class="card-img-top"
                                                style="height:180px;object-fit:cover;">
                                        @endif

                                        <div class="card-body">

                                            <div class="d-flex justify-content-between align-items-start mb-2">

                                                <h6 class="fw-bold mb-0">
                                                    {{ $item->judul }}
                                                </h6>

                                                <span class="badge bg-primary">
                                                    {{ $item->tahun }}
                                                </span>

                                            </div>

                                            <p class="text-muted small mb-3">
                                                {{ Str::limit($item->deskripsi, 100) }}
                                            </p>

                                            <div class="d-flex gap-2 mb-3">

                                                @foreach ([$item->image1, $item->image2, $item->image3] as $img)
                                                    @if ($img)
                                                        <img src="{{ asset('storage/img/' . $img) }}" width="60"
                                                            height="60" class="rounded border"
                                                            style="object-fit:cover;">
                                                    @endif
                                                @endforeach

                                            </div>

                                            <div class="d-flex gap-2">

                                                <a wire:navigate href="{{ route('admin.collab.edit', $item) }}"
                                                    class="btn btn-warning btn-sm flex-fill">

                                                    <i class="bi bi-pencil-square me-1"></i>
                                                    Edit

                                                </a>

                                                <button type="button"
                                                    class="btn btn-danger btn-sm flex-fill delete-collab-btn"
                                                    data-id="{{ $item->id }}">

                                                    <i class="bi bi-trash me-1"></i>
                                                    Hapus

                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            @empty

                                <div class="col-12">

                                    <div class="card">

                                        <div class="card-body text-center text-muted py-5">

                                            Belum ada data collab

                                        </div>

                                    </div>

                                </div>

                            @endforelse

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>
