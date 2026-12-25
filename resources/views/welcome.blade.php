<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('color-scheme');
                if (stored === 'light' || stored === 'dark') {
                    document.querySelector('meta[name="color-scheme"]').content = stored;
                }
            } catch (e) {}
        })();
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $pageDescription ?? 'Rayaji Studio — Solusi IT Terpadu: Dari Coding, AI Bot, Website & Portofolio, Tugas Kuliah TI, hingga Instalasi CCTV & Jaringan Access Point (AP).' }}">
    <meta name="theme-color" content="#0E1C36">
    <link rel="icon" type="image/png" href="/brand/logo/clean_logo">
    @if (empty($profile['activeProject']))
    <link rel="preload" as="image" href="/images/hero-isometric.webp" type="image/webp" fetchpriority="high">
    @endif
    <title>{{ $pageTitle ?? 'Rayaji Studio — Solusi IT Terpadu: Coding, AI Bot & Jaringan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page text-ink selection:bg-sky-soft selection:text-ink antialiased">
    <a href="#main-content" class="visually-hidden focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:bg-btn-primary focus:px-4 focus:py-2 focus:text-btn-primary-text">
        Lompat ke konten utama
    </a>

    <script id="profile-data" type="application/json">@json($profile)</script>
    <div id="app"></div>
</body>
</html>
