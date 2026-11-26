<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Pendaftaran Saya</h2></x-slot>
    <div class="container py-4">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->has('event'))<div class="alert alert-danger">{{ $errors->first('event') }}</div>@endif

        <div class="mb-4"><p class="text-secondary mb-1">Riwayat kegiatan</p><h1 class="h3 fw-bold mb-0">Pendaftaran Acara</h1></div>

        @if($registrations->isEmpty())
            <div class="card border-0 p-5 text-center"><h2 class="h5 fw-bold">Belum ada pendaftaran</h2><p class="text-secondary">Temukan acara yang sesuai dan daftarkan diri Anda.</p><a class="btn btn-primary" href="{{ route('events.index') }}">Jelajahi Acara</a></div>
        @else
            <div class="row g-4">
                @foreach($registrations as $registration)
                    <div class="col-lg-6"><div class="card border-0 h-100"><div class="card-body p-4"><div class="d-flex justify-content-between gap-3"><div><span class="badge {{ $registration->status === 'confirmed' ? 'text-bg-success' : ($registration->status === 'waitlisted' ? 'text-bg-warning' : 'text-bg-secondary') }} mb-2">{{ $registration->status === 'confirmed' ? 'Terkonfirmasi' : ($registration->status === 'waitlisted' ? 'Daftar Tunggu' : 'Dibatalkan') }}</span><h2 class="h5 fw-bold">{{ $registration->event->title }}</h2><p class="text-secondary small mb-2">{{ $registration->event->starts_at->translatedFormat('d M Y • H:i') }}</p><p class="text-secondary small mb-0">{{ $registration->event->location }}</p></div></div>
                        @if($registration->status !== 'cancelled')
                            <form class="mt-4" method="POST" action="{{ route('participant.registrations.destroy', $registration) }}" onsubmit="return confirm('Batalkan pendaftaran acara ini?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm" type="submit">Batalkan Pendaftaran</button></form>
                        @endif
                    </div></div></div>
                @endforeach
            </div>
            <div class="mt-4">{{ $registrations->links() }}</div>
        @endif
    </div>
</x-app-layout>
