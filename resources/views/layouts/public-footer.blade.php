<footer class="bg-navy text-white py-5 mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-5"><h2 class="h4 fw-bold">EVENTRA</h2><p class="text-white-50 mb-0">Temukan acara berkualitas, daftarkan kehadiran Anda, dan ciptakan pengalaman berkesan.</p></div>
            <div class="col-6 col-lg-3"><h3 class="h6">Navigasi</h3><div class="d-grid gap-2"><a class="text-white-50 text-decoration-none" href="{{ route('events.index') }}">Cari acara</a><a class="text-white-50 text-decoration-none" href="{{ route('categories.index') }}">Kategori</a></div></div>
            <div class="col-6 col-lg-3"><h3 class="h6">Perusahaan</h3><div class="d-grid gap-2"><a class="text-white-50 text-decoration-none" href="{{ route('about') }}">Tentang kami</a><a class="text-white-50 text-decoration-none" href="{{ route('contact') }}">Hubungi kami</a></div></div>
        </div>
        <hr class="border-light opacity-25 mt-4"><p class="small text-white-50 mb-0">&copy; {{ date('Y') }} EVENTRA. Semua hak dilindungi.</p>
    </div>
</footer>
