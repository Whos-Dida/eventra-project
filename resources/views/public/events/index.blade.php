<x-public-layout title="Jelajahi Acara">
    <section class="py-5"><div class="container">
        <div class="mb-4"><p class="text-primary fw-bold mb-1">Jelajahi</p><h1 class="fw-bold mb-0">Temukan Acara</h1></div>
        <form class="card border-0 p-3 mb-4" method="GET" action="{{ route('events.index') }}">
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label fw-semibold" for="search">Judul acara</label><input id="search" class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Cari acara"></div>
                <div class="col-md-3"><label class="form-label fw-semibold" for="category">Kategori</label><select id="category" class="form-select" name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label fw-semibold" for="date">Tanggal</label><input id="date" class="form-control" type="date" name="date" value="{{ request('date') }}"></div>
                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Terapkan</button></div>
            </div>
        </form>
        @if($events->isEmpty())
            <div class="card border-0 p-5 text-center"><h2 class="h5 fw-bold">Acara tidak ditemukan</h2><p class="text-secondary mb-3">Coba ubah kata pencarian atau filter Anda.</p><a class="btn btn-outline-primary" href="{{ route('events.index') }}">Reset Filter</a></div>
        @else
            <div class="row g-4">@foreach($events as $event)<div class="col-md-6 col-lg-4">@include('public.partials.event-card', ['event' => $event])</div>@endforeach</div>
            <div class="mt-4 d-flex justify-content-center eventra-pagination">{{ $events->links('pagination::bootstrap-5') }}</div>
        @endif
    </div></section>
</x-public-layout>
