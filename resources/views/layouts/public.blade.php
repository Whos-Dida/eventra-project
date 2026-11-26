<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Acara' }} — EVENTRA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg eventra-navbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="{{ route('home') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white me-2" style="width:38px;height:38px">E</span>
                EVENTRA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavigation" aria-controls="publicNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNavigation">
                <ul class="navbar-nav mx-auto gap-lg-3">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}">Acara</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
                </ul>
                <div class="d-flex gap-2 mt-3 mt-lg-0">
                    @auth
                        <a class="btn btn-primary" href="{{ route('dashboard') }}">Dashboard</a>
                    @else
                        <a class="btn btn-outline-primary" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>{{ $slot }}</main>

    <footer class="bg-navy text-white py-5 mt-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-5">
                    <h2 class="h4 fw-bold">EVENTRA</h2>
                    <p class="text-white-50 mb-0">Temukan acara berkualitas, daftarkan kehadiran Anda, dan ciptakan pengalaman yang berkesan.</p>
                </div>
                <div class="col-6 col-lg-3"><h3 class="h6">Navigasi</h3><div class="d-grid gap-2"><a class="text-white-50 text-decoration-none" href="{{ route('events.index') }}">Cari acara</a><a class="text-white-50 text-decoration-none" href="{{ route('categories.index') }}">Kategori</a></div></div>
                <div class="col-6 col-lg-3"><h3 class="h6">Perusahaan</h3><div class="d-grid gap-2"><a class="text-white-50 text-decoration-none" href="{{ route('about') }}">Tentang kami</a><a class="text-white-50 text-decoration-none" href="{{ route('contact') }}">Hubungi kami</a></div></div>
            </div>
            <hr class="border-light opacity-25 mt-4">
            <p class="small text-white-50 mb-0">&copy; {{ date('Y') }} EVENTRA. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>
</html>
