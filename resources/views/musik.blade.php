<div class="container-show-merch py-5 page-fill">
    <h2 class="section-title-merch page-head text-center mb-5" style="font-family: 'Jake Bitch Dude', sans-serif; font-size:20px">Releases</h2>

    <div class="product-container-merch">
        @forelse ($musiks as $musik)
            <div class="product-item-merch card border-0 shadow-sm">
                <div class="position-relative">
                    <img loading="lazy" decoding="async" 
                        src="{{ \App\Support\Media::url($musik->cover) }}" 
                        alt="{{ $musik->judul }}" 
                        class="d-block w-100 rounded-top"
                        style="height: auto; max-height: 460px; object-fit: contain;">
                </div>

                <div class="card-body-merch text-center">
                    <h5 class="fw-bold text-uppercase mb-2 text-dark">
                        {{ $musik->judul }}
                    </h5>
                    <p class="text-muted small mb-3">
                        {{ $musik->ciptaan }}
                    </p>

                    <!-- 🔗 Tombol Link Musik -->
                    <div class="d-flex justify-content-center flex-wrap gap-2 music-links">
                        @if(!empty($musik->link_direct))
                            <a href="{{ \App\Support\Outbound::url('direct', $musik) }}" target="_blank" rel="noopener nofollow" 
                            class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1 rounded-pill px-3">
                                <i class="bi bi-link-45deg"></i> Direct
                            </a>
                        @endif

                        @if(!empty($musik->link_spotify))
                            <a href="{{ \App\Support\Outbound::url('spotify', $musik) }}" target="_blank" rel="noopener nofollow" 
                            class="btn btn-outline-success btn-sm d-flex align-items-center gap-1 rounded-pill px-3">
                                <i class="bi bi-spotify"></i> Spotify
                            </a>
                        @endif

                        @if(!empty($musik->link_itunes))
                            <a href="{{ \App\Support\Outbound::url('itunes', $musik) }}" target="_blank" rel="noopener nofollow" 
                            class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1 rounded-pill px-3">
                                <i class="bi bi-apple"></i> iTunes
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5 w-100">
                <i class="bi bi-music-note-list fs-3 d-block mb-2"></i>
                No music releases yet.
            </div>
        @endforelse
    </div>

    {{ $musiks->links('vendor.pagination.public') }}</div>
