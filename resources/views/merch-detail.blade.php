@php($photos = array_map(\App\Support\Media::url(...), $merch->photos() ?: [null]))

<div class="pd" x-data="{ active: 0, zoom: false }" @keydown.escape.window="zoom = false">
    {{-- kiri: informasi, diam saat foto di-scroll --}}
    <aside class="pd-side pd-info">
    <div class="pd-side-inner">
        <a class="pd-back" href="{{ route('merch') }}">&larr; Souvenir</a>
        <p class="pd-brand">Broddyfae</p>
        <h1 class="pd-name">{{ $merch->nama }}</h1>
        @if ($merch->priceLabel())
            <p class="pd-price">{{ $merch->priceLabel() }}</p>
        @endif
        <p class="pd-line">Rilisan: {{ $merch->rilisan }}</p>

        @if ($merch->deskripsi)
            <h2 class="pd-heading">Details</h2>
            <p class="pd-desc">{{ $merch->deskripsi }}</p>
        @endif
    </div>
    </aside>

    {{-- tengah: foto --}}
    <div class="pd-photos">
        <div class="pd-track">
            @foreach ($photos as $i => $url)
                <img id="foto-{{ $i }}" src="{{ $url }}" alt="{{ $merch->nama }}, foto {{ $i + 1 }}"
                    @if ($i) loading="lazy" @endif decoding="async" x-intersect.margin.-50%.0px.-50%.0px="active = {{ $i }}">
            @endforeach
        </div>

        @if (count($photos) > 1)
            <div class="pd-thumbs">
                @foreach ($photos as $i => $url)
                    <button type="button" :class="{ on: active === {{ $i }} }" aria-label="Lihat foto {{ $i + 1 }}"
                        @click="document.getElementById('foto-{{ $i }}').scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' })">
                        <img src="{{ $url }}" alt="" loading="lazy">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- kanan: ukuran, size chart, beli --}}
    <aside class="pd-side pd-buy">
    <div class="pd-side-inner">
        @if ($merch->sizes())
            <h2 class="pd-heading">Size</h2>
            <ul class="pd-sizes">
                @foreach ($merch->sizes() as $size)
                    <li>{{ $size }}</li>
                @endforeach
            </ul>
        @endif

        @if ($merch->size_chart)
            <h2 class="pd-heading">Size chart</h2>
            <button type="button" class="pd-chart" @click="zoom = true" aria-label="Perbesar size chart">
                <img src="{{ \App\Support\Media::url($merch->size_chart) }}" alt="Size chart {{ $merch->nama }}" loading="lazy">
            </button>

            <div class="pd-zoom" x-show="zoom" x-cloak @click="zoom = false">
                <img src="{{ \App\Support\Media::url($merch->size_chart) }}" alt="">
            </div>
        @endif

        @if ($merch->sold)
            <span class="pd-button is-sold">Sold out</span>
        @elseif ($merch->link_shopee)
            <a class="pd-button" href="{{ \App\Support\Outbound::url('shopee', $merch) }}" target="_blank" rel="noopener nofollow">Beli di Shopee</a>
        @endif
    </div>
    </aside>
</div>
