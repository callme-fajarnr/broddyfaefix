@php
    $logo = \App\Models\Logo::latest()->first()?->logo;

    $menus = [
        'Ringkasan' => [
            ['admin.dashboard', 'admin.dashboard', 'Dashboard', 'bi-grid'],
        ],
        'Konten' => [
            ['admin.musik.index', 'admin.musik.*', 'Musik', 'bi-music-note-beamed'],
            ['admin.film.index', 'admin.film.*', 'Film', 'bi-play-btn'],
            ['admin.merch.index', 'admin.merch.*', 'Souvenir', 'bi-bag'],
            ['admin.collab.index', 'admin.collab.*', 'Collab', 'bi-people'],
            ['admin.show.index', 'admin.show.*', 'Show', 'bi-calendar-event'],
        ],
        'Tampilan website' => [
            ['admin.utama.index', 'admin.utama.*', 'Halaman Utama', 'bi-images'],
            ['admin.info.index', 'admin.info.*', 'Info', 'bi-person-vcard'],
            ['admin.logo.index', 'admin.logo.*', 'Logo', 'bi-badge-tm'],
        ],
    ];

    if (auth()->user()->can('manage-users')) {
        $menus['Pengaturan'] = [
            ['admin.auth.index', 'admin.auth.*', 'Akun', 'bi-shield-lock'],
            ['admin.aktivitas', 'admin.aktivitas', 'Aktivitas', 'bi-clock-history'],
        ];
    }
@endphp

<aside class="sidebar" :class="{ open: menu }">
    <a class="brand" href="{{ route('admin.dashboard') }}" wire:navigate>
        <img src="{{ \App\Support\Media::url($logo) }}" alt="">
        Broddyfae
    </a>

    <nav class="nav" aria-label="Menu admin">
        @foreach ($menus as $label => $items)
            <div class="nav-label">{{ $label }}</div>
            @foreach ($items as [$route, $pattern, $name, $icon])
                <a href="{{ route($route) }}" wire:navigate @if (request()->routeIs($pattern)) aria-current="page" @endif>
                    <i class="bi {{ $icon }}" aria-hidden="true"></i> {{ $name }}
                </a>
            @endforeach
        @endforeach

        <div class="nav-label">Website</div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Lihat website
        </a>
    </nav>

    <div class="account">
        <div class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="account-name">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ auth()->user()->roleLabel() }}</span>
            <a href="{{ route('admin.password') }}" wire:navigate>Ganti password</a>
        </div>
        <livewire:auth.logout />
    </div>
</aside>
