<div class="container-3">
    <div class="section-left">
      
    </div>
    <div class="section-center">
        <!-- Konten scroll (foto + bio) -->
        <div class="scroll-content">
            <!-- Menu atas -->
            <div class="top-menu">
                <div class="section-title" style="font-family: 'Jake Bitch Dude', sans-serif; font-size:20px">
                    <a href="#bio" class="active">Biography</a> /
                    <a href="#contact">Contact</a>
                </div>
            </div>
            
            <div class="image-center">
                {{-- <img src="https://placebear.com/420/590"  alt="Foto Profil"> --}}
                @if ($info && $info->image)
                    <img src="{{ \App\Support\Media::url($info->image) }}" 
                         alt="Profile photo" 
                         class="img-fluid rounded shadow-sm"
                         style="max-width: 420px; height: auto; object-fit: cover;">
                @else
                    <img src="https://placehold.co/420x590" alt="Default photo" class="rounded">
                @endif
            </div>
        
            <!-- BIO SECTION -->
            <div id="bio" class="content-text">
                @if ($info && $info->deskripsi)
                    {{-- paragraf dipisah baris kosong; enter tunggal dianggap spasi supaya teks bisa rata kanan-kiri --}}
                    @foreach (preg_split('/\R{2,}/', trim($info->deskripsi)) as $paragraph)
                        <p>{{ preg_replace('/\s*\R\s*/', ' ', $paragraph) }}</p>
                    @endforeach
                @else
                    <p>No biography information yet.</p>
                @endif
            </div>
        
            <!-- CONTACT SECTION -->
            <div id="contact" class="contact-links">
                {{-- <p class="text-center">
                    <strong>Instagram / Spotify / iTunes / Youtube</strong>
                </p> --}}
                <p>
                    @if(!empty($info->instagram))
                        <a href="{{ \App\Support\Outbound::url('info-instagram', $info) }}" target="_blank" rel="noopener nofollow"><strong>Instagram</strong></a>
                    @endif

                    @if(!empty($info->spotify))
                        @if(!empty($info->instagram)) / @endif
                        <a href="{{ \App\Support\Outbound::url('info-spotify', $info) }}" target="_blank" rel="noopener nofollow"><strong>Spotify</strong></a>
                    @endif

                    @if(!empty($info->itunes))
                        @if(!empty($info->instagram) || !empty($info->spotify)) / @endif
                        <a href="{{ \App\Support\Outbound::url('info-itunes', $info) }}" target="_blank" rel="noopener nofollow"><strong>iTunes</strong></a>
                    @endif

                    @if(!empty($info->youtube))
                        @if(!empty($info->instagram) || !empty($info->spotify) || !empty($info->itunes)) / @endif
                        <a href="{{ \App\Support\Outbound::url('info-youtube', $info) }}" target="_blank" rel="noopener nofollow"><strong>Youtube</strong></a>
                    @endif
                </p>

                {{-- hanya nama tombolnya yang tampil; isinya (email, akun, nomor) terbuka saat diklik --}}
                @if (!empty($info->email_bisnis))
                    <p>
                        <a href="mailto:{{ $info->email_bisnis }}"><strong>Business Enquiries</strong></a>
                    </p>
                @endif

                @if (!empty($info->instagram))
                    <p>
                        <a href="{{ \App\Support\Outbound::url('info-instagram', $info) }}" target="_blank" rel="noopener nofollow"><strong>Social Media Business</strong></a>
                    </p>
                @endif

                @if (!empty($info->nomor_booking))
                    @php
                        // nomor -> format internasional untuk WhatsApp: 0812... menjadi 62812..., "+62 821-..." menjadi 62821...
                        $wa = preg_replace('/\D+/', '', $info->nomor_booking);
                        $wa = str_starts_with($wa, '0') ? '62' . substr($wa, 1) : $wa;
                    @endphp
                    @if ($wa !== '')
                        <p>
                            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener nofollow"><strong>Contact</strong></a>
                        </p>
                    @endif
                @endif
            </div>
        </div>        
    </div>
    <div class="section-right">
      
    </div>
  </div>