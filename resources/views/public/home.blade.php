<x-public-layout title="Beranda">
    <section class="hero-section hero-pattern text-white py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center gy-5 py-4">
                <div class="col-lg-7">
                    <span class="badge rounded-pill text-bg-light text-primary px-3 py-2 mb-3">Temukan pengalaman berikutnya</span>
                    <h1 class="display-4 fw-bold mb-3">Discover Events.<br><span class="text-sky">Create Memories.</span></h1>
                    <p class="lead text-white-50 mb-4">Temukan acara pilihan, daftar dengan mudah, dan dapatkan tiket digital aman langsung dari EVENTRA.</p>
                    <form class="card border-0 p-2 shadow-soft" action="{{ route('events.index') }}" method="GET">
                        <div class="row g-2">
                            <div class="col-md-9"><input class="form-control border-0" type="search" name="search" placeholder="Cari acara berdasarkan judul" aria-label="Cari acara"></div>
                            <div class="col-md-3"><button class="btn btn-primary w-100 h-100" type="submit">Cari Acara</button></div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0 bg-white text-dark shadow-soft p-4">
                        <p class="small text-primary fw-bold mb-2">ACARA TERPOPULER</p>
                        <h2 class="h4 fw-bold">Satu platform untuk setiap momen berharga.</h2>
                        <div class="d-flex gap-4 mt-4"><div><strong class="h4 d-block mb-0">{{ $featuredEvents->count() }}+</strong><small class="text-secondary">Acara unggulan</small></div><div><strong class="h4 d-block mb-0">{{ $categories->count() }}+</strong><small class="text-secondary">Kategori</small></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-lg-4">
            <div class="d-flex justify-content-between align-items-end mb-4"><div><p class="text-primary fw-bold mb-1">Pilihan untuk Anda</p><h2 class="fw-bold mb-0">Acara Unggulan</h2></div><a class="text-decoration-none fw-semibold" href="{{ route('events.index') }}">Lihat semua</a></div>
            @if($featuredEvents->isEmpty())
                <div class="card border-0 p-5 text-center"><h3 class="h5">Belum ada acara tersedia</h3><p class="text-secondary mb-0">Acara yang dipublikasikan akan tampil di sini.</p></div>
            @else
                <div class="row g-4">
                    @foreach($featuredEvents as $event)
                        <div class="col-md-6 col-lg-4">
                            @include('public.partials.event-card', ['event' => $event])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="text-center mb-4"><p class="text-primary fw-bold mb-1">Eksplorasi</p><h2 class="fw-bold">Kategori Acara</h2></div>
            @if($categories->isEmpty())
                <p class="text-center text-secondary">Belum ada kategori.</p>
            @else
                <div class="row g-3">
                    @foreach($categories as $category)
                        <div class="col-6 col-md-4 col-lg-3"><a class="card border-0 text-decoration-none p-3 h-100" href="{{ route('events.index', ['category' => $category->slug]) }}"><div class="d-flex align-items-center gap-3"><span class="category-icon">{{ strtoupper(substr($category->name, 0, 1)) }}</span><div><h3 class="h6 text-dark mb-1">{{ $category->name }}</h3><small class="text-secondary">Lihat acara</small></div></div></a></div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="py-5"><div class="container"><div class="card border-0 bg-navy text-white p-4 p-lg-5"><div class="row align-items-center"><div class="col-lg-8"><h2 class="fw-bold">Siap menemukan acara berikutnya?</h2><p class="text-white-50 mb-lg-0">Temukan pengalaman terbaik dan kelola kehadiran Anda dalam satu platform.</p></div><div class="col-lg-4 text-lg-end"><a class="btn btn-primary px-4" href="{{ route('events.index') }}">Jelajahi Acara</a></div></div></div></div></section>
</x-public-layout>
