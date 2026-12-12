<div class="collab-detail-page">

    {{-- 🔹 Banner dengan overlay & teks elegan --}}
    <section class="banner-section position-relative">
        <img 
            src="{{ \App\Support\Media::url($collab->banner) }}" 
            alt="{{ $collab->judul }}" 
            class="banner-img">

        <div class="banner-overlay"></div>

        <div class="banner-text position-absolute text-center w-100">
            <h1 class="fw-bold text-white text-uppercase mb-2 animate-fade">
                {{ $collab->judul }}
            </h1>
            <p class="text-light mb-0 fs-5 animate-fade">
                {{ $collab->tahun }}
            </p>
        </div>
    </section>

    {{-- 🔹 Konten Deskripsi --}}
    <section class="content-section text-center py-5 px-3 fade-section">
        <div class="container" style="max-width: 900px;">
            <p class="fst-italic text-secondary mb-4">
                {{ $collab->deskripsi }}
            </p>
            <p class="fw-semibold text-dark">Welcome, Broddy ❤️</p>
        </div>

         <div class="collab-gallery container d-flex flex-column align-items-center gap-4 mt-5">
             @foreach ($collab->photos() as $i => $photo)
                 <div class="gallery-item">
                     <img loading="lazy" decoding="async" 
                         src="{{ \App\Support\Media::url($photo) }}" 
                         alt="Collab Image {{ $i + 1 }}" 
                         class="gallery-img">
                 </div>
             @endforeach
         </div>
    </section>

</div>
