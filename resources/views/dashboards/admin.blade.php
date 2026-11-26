<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 fw-bold">Dashboard Administrator</h2>
    </x-slot>

    <div class="container py-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-1">Panel kendali sistem</p>
                <h1 class="h3 fw-bold mb-0">{{ $user->name }}</h1>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Pengguna</p>
                        <p class="h3 fw-bold mb-0">{{ $counts['users'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Peserta</p>
                        <p class="h3 fw-bold mb-0">{{ $counts['participants'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Organizer</p>
                        <p class="h3 fw-bold mb-0">{{ $counts['organizers'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Acara dipublikasi</p>
                        <p class="h3 fw-bold mb-0">{{ $counts['published_events'] }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Total acara</p>
                        <p class="h3 fw-bold mb-0">{{ $counts['events'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Pendaftaran</p>
                        <p class="h3 fw-bold mb-0">{{ $counts['registrations'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">Check-in</p>
                        <p class="h3 fw-bold mb-0">{{ $counts['checkins'] }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card border-0">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold">Pendaftaran 7 Hari Terakhir</h2>
                <canvas id="registrationChart" height="110"></canvas>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const chartCanvas = document.getElementById('registrationChart');

            if (chartCanvas && window.Chart) {
                new window.Chart(chartCanvas, {
                    type: 'line',
                    data: {
                        labels: @json($chart['labels']),
                        datasets: [{
                            label: 'Pendaftaran',
                            data: @json($chart['registrations']),
                            borderColor: '#2563EB',
                            backgroundColor: 'rgba(37,99,235,.12)',
                            fill: true,
                            tension: .35
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } }
                    }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
