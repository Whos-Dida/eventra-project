<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 fw-bold">Dashboard Organizer</h2>
    </x-slot>

    <div class="container py-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-1">Area pengelolaan acara</p>
                <h1 class="h3 fw-bold mb-0">{{ $user->name }}</h1>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Total acara</p>
                        <p class="h3 fw-bold mb-0">{{ $stats['events'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Pendaftaran</p>
                        <p class="h3 fw-bold mb-0">{{ $stats['registrations'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Peserta hadir</p>
                        <p class="h3 fw-bold mb-0">{{ $stats['checkins'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Persentase hadir</p>
                        <p class="h3 fw-bold mb-0">{{ $stats['attendance'] }}%</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold">Acara Terbaru</h2>
                @forelse($recentEvents as $event)
                    <div class="d-flex justify-content-between border-bottom py-3">
                        <div>
                            <strong>{{ $event->title }}</strong><br>
                            <small class="text-secondary">{{ $event->registrations_count }} pendaftaran •
                                {{ $event->checkins_count }} hadir</small>
                        </div>
                        <a class="btn btn-sm btn-outline-primary"
                            href="{{ route('organizer.events.show', $event) }}">Kelola</a>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada acara.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
