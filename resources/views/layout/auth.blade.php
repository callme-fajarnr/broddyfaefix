<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Panel Admin' }} · Broddyfae</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    @livewireStyles
</head>
<body x-data="{ menu: false }" @keydown.escape.window="menu = false">
    <header class="topbar">
        <button type="button" class="icon-btn" @click="menu = true" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        Broddyfae
    </header>

    @include('layout.slide')

    <div class="backdrop" x-show="menu" x-cloak @click="menu = false"></div>

    <main class="main">
        {{ $slot }}
    </main>

    <script data-navigate-once src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script data-navigate-once src="{{ asset('js/livewire-alert.js') }}?v={{ filemtime(public_path('js/livewire-alert.js')) }}"></script>
    <script data-navigate-once src="{{ asset('js/admin-delete.js') }}?v={{ filemtime(public_path('js/admin-delete.js')) }}"></script>
    @livewireScripts
</body>
</html>
