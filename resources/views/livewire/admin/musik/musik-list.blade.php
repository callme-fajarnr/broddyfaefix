<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    @php
                        $breadcrumbs = [
                            ['name' => 'Beranda', 'url' => route('admin.dashboard')],
                            ['name' => 'Data Musik'],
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
                                <i class="bi bi-music-note-beamed me-2"></i>
                                Data Musik
                            </h4>

                            <small class="text-muted">
                                Kelola seluruh data musik
                            </small>
                        </div>

                        <a wire:navigate href="{{ route('admin.musik.create') }}"
                            class="btn btn-primary rounded-pill px-4">

                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Musik

                        </a>

                    </div>

                    <!-- Table -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">

                                <tr>
                                    <th width="80">Cover</th>
                                    <th>Judul</th>
                                    <th>Ciptaan</th>
                                    <th width="100">Direct</th>
                                    <th width="100">Spotify</th>
                                    <th width="100">iTunes</th>
                                    <th width="120">Aksi</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($musiks as $item)
                                    <tr data-row-id="{{ $item->id }}">

                                        <td>

                                            @if ($item->cover)
                                                <img src="{{ asset('storage/img/' . $item->cover) }}" alt="Cover"
                                                    width="60" height="60" class="rounded border shadow-sm"
                                                    style="object-fit:cover;">
                                            @else
                                                <span class="badge bg-secondary">
                                                    No Image
                                                </span>
                                            @endif

                                        </td>

                                        <td class="fw-semibold">
                                            {{ $item->judul ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $item->ciptaan ?? '-' }}
                                        </td>

                                        <td>

                                            @if ($item->link_direct)
                                                <a href="{{ $item->link_direct }}" target="_blank"
                                                    class="btn btn-outline-primary btn-sm">

                                                    <i class="bi bi-play-circle"></i>

                                                </a>
                                            @else
                                                -
                                            @endif

                                        </td>

                                        <td>

                                            @if ($item->link_spotify)
                                                <a href="{{ $item->link_spotify }}" target="_blank"
                                                    class="btn btn-outline-success btn-sm">

                                                    <i class="bi bi-spotify"></i>

                                                </a>
                                            @else
                                                -
                                            @endif

                                        </td>

                                        <td>

                                            @if ($item->link_itunes)
                                                <a href="{{ $item->link_itunes }}" target="_blank"
                                                    class="btn btn-outline-dark btn-sm">

                                                    <i class="bi bi-music-note"></i>

                                                </a>
                                            @else
                                                -
                                            @endif

                                        </td>

                                        <td>

                                            <div class="d-flex justify-content-center gap-1">

                                                <a wire:navigate href="{{ route('admin.musik.edit', $item) }}"
                                                    class="btn btn-warning btn-sm">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <button type="button" class="btn btn-danger btn-sm delete-musik-btn"
                                                    data-id="{{ $item->id }}">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="text-center py-5 text-muted">

                                            <i class="bi bi-music-note-list fs-1 d-block mb-2"></i>

                                            Belum ada data musik

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->
                    @if ($musiks->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $musiks->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>
