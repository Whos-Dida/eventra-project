<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Check-in Acara</h2></x-slot>

    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <p class="text-secondary mb-1">Pilih acara untuk mulai memindai tiket</p>
                <h1 class="h3 fw-bold mb-0">Daftar Acara</h1>
            </div>
            @if(auth()->user()->hasRole('organizer'))
                <a class="btn btn-outline-primary" href="{{ route('organizer.events.create') }}">Buat Acara</a>
            @endif
        </div>

        @if($events->isEmpty())
            <div class="alert alert-info mb-0">Belum ada acara yang bisa dipindai.</div>
        @else
            <div class="row g-3">
                @foreach($events as $event)
                    <div class="col-md-6 col-xl-4">
                        <div class="card border-0 h-100">
                            <div class="card-body d-flex flex-column">
                                <h2 class="h5 fw-bold">{{ $event->title }}</h2>
                                <p class="text-secondary mb-4">{{ $event->starts_at->translatedFormat('d M Y • H:i') }}</p>
                                <a class="btn btn-primary mt-auto" href="{{ route('organizer.scanner.events.show', $event) }}">Buka Check-in</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
