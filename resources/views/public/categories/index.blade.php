<x-public-layout title="Kategori Acara">
    <section class="py-5"><div class="container">
        <div class="text-center mb-5"><p class="text-primary fw-bold mb-1">Kategori</p><h1 class="fw-bold">Temukan Sesuai Minat Anda</h1></div>
        @if($categories->isEmpty())
            <div class="card border-0 p-5 text-center"><p class="text-secondary mb-0">Belum ada kategori acara.</p></div>
        @else
            <div class="row g-4">@foreach($categories as $category)<div class="col-sm-6 col-lg-4"><a class="card border-0 text-decoration-none h-100 p-4" href="{{ route('events.index', ['category' => $category->slug]) }}"><span class="category-icon mb-3">{{ strtoupper(substr($category->name,0,1)) }}</span><h2 class="h5 text-dark fw-bold">{{ $category->name }}</h2><p class="text-secondary small mb-3">{{ $category->description ?: 'Jelajahi semua acara dalam kategori ini.' }}</p><span class="small fw-semibold text-primary">{{ $category->published_events_count }} acara mendatang</span></a></div>@endforeach</div>
        @endif
    </div></section>
</x-public-layout>
