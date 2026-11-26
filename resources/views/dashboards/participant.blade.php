<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 fw-bold">Dashboard Peserta</h2>
    </x-slot>

    <div class="container py-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-1">Selamat datang kembali</p>
                <h1 class="h3 fw-bold mb-0">{{ $user->name }}</h1>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Total pendaftaran</p>
                        <p class="h3 fw-bold mb-0">{{ $stats['registrations'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Acara mendatang</p>
                        <p class="h3 fw-bold mb-0">{{ $stats['upcoming'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Tiket aktif</p>
                        <p class="h3 fw-bold mb-0">{{ $stats['tickets'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Acara dihadiri</p>
                        <p class="h3 fw-bold mb-0">{{ $stats['attended'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold">Aktivitas Terbaru</h2>
                @forelse($recentRegistrations as $registration)
                    <div class="border-bottom py-3">
                        <strong>{{ $registration->event->title }}</strong><br>
                        <small class="text-secondary">{{ $registration->status }} • {{ $registration->event->starts_at->translatedFormat('d M Y • H:i') }}</small>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada aktivitas pendaftaran.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
