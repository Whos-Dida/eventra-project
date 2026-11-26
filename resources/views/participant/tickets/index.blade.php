<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Tiket Saya</h2></x-slot>
    <div class="container py-4">
        <div class="mb-4"><p class="text-secondary mb-1">Tiket digital Anda</p><h1 class="h3 fw-bold mb-0">Tiket Acara</h1></div>
        @if($tickets->isEmpty())
            <div class="card border-0 p-5 text-center"><h2 class="h5 fw-bold">Belum ada tiket</h2><p class="text-secondary mb-3">Tiket akan tersedia setelah pendaftaran dikonfirmasi.</p><a class="btn btn-primary" href="{{ route('events.index') }}">Jelajahi Acara</a></div>
        @else
            <div class="row g-4">@foreach($tickets as $ticket)<div class="col-md-6 col-lg-4"><div class="card border-0 h-100"><div class="card-body p-4"><span class="badge {{ $ticket->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }} mb-3">{{ $ticket->status === 'active' ? 'Aktif' : 'Dicabut' }}</span><h2 class="h5 fw-bold">{{ $ticket->registration->event->title }}</h2><p class="text-secondary small mb-1">{{ $ticket->ticket_code }}</p><p class="text-secondary small mb-4">{{ $ticket->registration->event->starts_at->translatedFormat('d M Y • H:i') }}</p><div class="d-flex gap-2"><a class="btn btn-primary btn-sm" href="{{ route('participant.tickets.show', $ticket) }}">Lihat</a><a class="btn btn-outline-primary btn-sm" href="{{ route('participant.tickets.pdf', $ticket) }}">Unduh PDF</a></div></div></div></div>@endforeach</div>
            <div class="mt-4">{{ $tickets->links() }}</div>
        @endif
    </div>
</x-app-layout>
