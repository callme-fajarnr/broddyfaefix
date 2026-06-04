<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    @php
                        $breadcrumbs = [
                            ['name' => 'Beranda', 'url' => route('admin.dashboard')],
                            ['name' => 'Data Utama'],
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
                                <i class="bi bi-images me-2"></i>
                                Data Foto Utama
                            </h4>

                            <small class="text-muted">
                                Kelola seluruh foto utama yang ditampilkan pada website
                            </small>
                        </div>

                        <a wire:navigate href="{{ route('admin.utama.create') }}"
                            class="btn btn-primary rounded-pill px-4">

                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Foto

                        </a>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th width="80">No</th>
                                    <th>Gallery Foto</th>
                                    <th width="130">Jumlah</th>
                                    <th width="120">Aksi</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($utamas as $index => $utama)

                                    <tr data-row-id="{{ $utama->id }}">

                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $utamas->firstItem() + $index }}
                                            </span>
                                        </td>

                                        <td>

                                            <div class="d-flex flex-wrap gap-2">

                                                @foreach (range(1, 6) as $i)
                                                    @php
                                                        $foto = 'foto' . $i;
                                                    @endphp

                                                    @if ($utama->$foto)
                                                        <img src="{{ asset('storage/img/' . $utama->$foto) }}"
                                                            alt="Foto {{ $i }}"
                                                            class="rounded border shadow-sm zoomable"
                                                            style="width:70px;height:110px;object-fit:cover;cursor:pointer;"
                                                            data-src="{{ asset('storage/img/' . $utama->$foto) }}">
                                                    @endif
                                                @endforeach

                                            </div>

                                        </td>

                                        <td>

                                            <span class="badge bg-primary fs-6">

                                                {{ collect([$utama->foto1, $utama->foto2, $utama->foto3, $utama->foto4, $utama->foto5, $utama->foto6])->filter()->count() }}
                                                Foto

                                            </span>

                                        </td>

                                        <td>

                                            <div class="d-flex gap-1">

                                                <a wire:navigate href="{{ route('admin.utama.edit', $utama) }}"
                                                    class="btn btn-warning btn-sm">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <button type="button" class="btn btn-danger btn-sm delete-utama-btn"
                                                    data-id="{{ $utama->id }}">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="4" class="text-center py-5 text-muted">

                                            <i class="bi bi-images me-2"></i>
                                            Belum ada data foto utama

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    @if ($utamas->hasPages())
                        <div class="mt-4 d-flex justify-content-center">

                            {{ $utamas->links('vendor.pagination.bootstrap-5') }}

                        </div>
                    @endif

                    {{-- Modal Zoom --}}
                    {{-- Modal Zoom --}}
                    <div class="modal fade" id="zoomModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content border-0 bg-transparent">

                                <button type="button"
                                    class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                                    data-bs-dismiss="modal">
                                </button>

                                <div class="text-center">
                                    <img id="zoomImage" src="" class="img-fluid rounded shadow-lg"
                                        style="max-height:90vh;" alt="Zoomed Image">
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>
