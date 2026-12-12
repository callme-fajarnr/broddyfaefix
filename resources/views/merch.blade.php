<div class="mg page-fill mg-fill">
    <h2 class="section-title-merch page-head text-center" style="font-family: 'Jake Bitch Dude', sans-serif; font-size:20px">Souvenir</h2>

    <div class="mg-grid">
        @forelse ($merchs as $merch)
            <a class="mg-card {{ $merch->sold ? 'is-sold' : '' }}" href="{{ route('merch.detail', $merch->id) }}">
                <span class="mg-photo" data-photos="{{ json_encode(array_map(\App\Support\Media::url(...), $merch->photos())) }}">
                    <img loading="lazy" decoding="async" src="{{ \App\Support\Media::url($merch->image1) }}" alt="{{ $merch->nama }}">
                </span>
                <span class="mg-brand">Broddyfae</span>
                <span class="mg-name">{{ $merch->nama }}</span>
                <span class="mg-price">{{ $merch->priceLabel() ?? $merch->rilisan }}</span>
                <span class="mg-quick">{{ $merch->sold ? 'Sold out' : 'Quick shop' }}</span>
            </a>
        @empty
            <div class="text-center text-muted py-5 mg-empty">
                <i class="bi bi-box-seam fs-3 d-block mb-2"></i>
                Belum ada souvenir tersedia.
            </div>
        @endforelse
    </div>

    {{ $merchs->links('vendor.pagination.public') }}
</div>
