@php
    use App\Models\Logo;
    // Ambil logo terbaru dari database
    $logo = Logo::latest()->first();
@endphp
<div class="site-header">
    <nav class="custom-navbar">
        <!-- Left -->
        <div class="nav-left">
            <a href="{{ url('/info') }}" class="{{ request()->routeIs('info') ? 'active' : '' }}">INFO</a>
            <a href="{{ url('/musik') }}" class="{{ request()->routeIs('musik') ? 'active' : '' }}">MUSIC</a>
            <a href="{{ url('/film') }}" class="{{ request()->routeIs('film') ? 'active' : '' }}">FILM</a>
            <button class="nav-toggle" onclick="toggleMenu()">MENU</button>
        </div>

        <!-- Logo -->
        <div class="nav-logo">
            <a href="{{ url('/') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                {{-- BRODDYFAE<sup>®</sup> --}}
                @if ($logo && $logo->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists('img/' . $logo->logo))
                    <img 
                        src="{{ \App\Support\Media::url($logo->logo) }}" 
                        alt="Logo Broddyfae" 
                        class="img-fluid d-block mx-auto"
                        style="max-height: 250px; width: auto; object-fit: contain;"
                    >
                @else
                    <span class="fw-bold">BRODDYFAE<sup>®</sup></span>
                @endif
            </a>
        </div>

        <!-- Right -->
        <div class="nav-right">
            <a href="{{ url('/souvenir') }}" class="{{ request()->routeIs('merch*') ? 'active' : '' }}">SOUVENIR</a>
            <a href="{{ url('/collab') }}" class="{{ request()->routeIs('collab*') ? 'active' : '' }}">COLLAB</a>
            <a href="{{ url('/show') }}" class="{{ request()->routeIs('show') ? 'active' : '' }}">SHOW</a>
            <a href="{{ url('/show') }}" class="cart-mobile {{ request()->routeIs('show') ? 'active' : '' }}">SHOW</a>
        </div>
    </nav>

    <!-- Dropdown menu -->
    <div class="nav-menu" id="navMenu">
        <a href="{{ url('/info') }}" class="{{ request()->routeIs('info') ? 'active' : '' }}">INFO</a>
        <a href="{{ url('/musik') }}" class="{{ request()->routeIs('musik') ? 'active' : '' }}">MUSIC</a>
        <a href="{{ url('/film') }}" class="{{ request()->routeIs('film') ? 'active' : '' }}">FILM</a>
        <a href="{{ url('/souvenir') }}" class="{{ request()->routeIs('merch*') ? 'active' : '' }}">SOUVENIR</a>
        <a href="{{ url('/collab') }}" class="{{ request()->routeIs('collab*') ? 'active' : '' }}">COLLAB</a>
        <a href="{{ url('/show') }}" class="{{ request()->routeIs('show') ? 'active' : '' }}">SHOW</a>
    </div>
</div>
