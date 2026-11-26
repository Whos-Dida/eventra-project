<x-public-layout title="{{ $event->title }}">
    <section class="py-5"><div class="container">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('warning'))<div class="alert alert-warning">{{ session('warning') }}</div>@endif
        @if($errors->has('event'))<div class="alert alert-danger">{{ $errors->first('event') }}</div>@endif
        @if($errors->has('registration'))<div class="alert alert-danger">{{ $errors->first('registration') }}</div>@endif
        <div class="row g-4">
            <div class="col-lg-8">
                @if($event->cover_image)<img class="w-100 rounded-4" style="height:420px;object-fit:cover" src="{{ asset('storage/'.$event->cover_image) }}" alt="{{ $event->title }}">@else<div class="rounded-4 d-flex align-items-center justify-content-center" style="height:420px;background:linear-gradient(135deg,#dbeafe,#eff6ff)"><span class="display-4 fw-bold text-primary">{{ strtoupper(substr($event->title,0,1)) }}</span></div>@endif
                <div class="card border-0 mt-4"><div class="card-body p-4"><p class="text-primary fw-bold mb-2">Tentang acara</p><div class="text-secondary">{!! nl2br(e($event->description)) !!}</div></div></div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 sticky-top" style="top:100px">
                    <div class="card-body p-4">
                        <span class="badge text-bg-light text-primary mb-3">{{ $event->category->name }}</span>
                        <h1 class="h3 fw-bold">{{ $event->title }}</h1>
                        <div class="d-grid gap-3 my-4"><div><small class="text-secondary d-block">Tanggal dan waktu</small><strong>{{ $event->starts_at->translatedFormat('l, d M Y • H:i') }}</strong></div><div><small class="text-secondary d-block">Lokasi</small><strong>{{ $event->location }}</strong></div><div><small class="text-secondary d-block">Penyelenggara</small><strong>{{ $event->organizer->name }}</strong></div><div><small class="text-secondary d-block">Sisa kapasitas</small><strong>{{ $availableCapacity }} peserta</strong></div></div>
                        @auth
                            @if(auth()->user()->hasRole('participant'))
                                @if($participantRegistration && $participantRegistration->status !== 'cancelled')
                                    <div class="alert alert-success mb-3"><strong>Anda sudah terdaftar.</strong><br><small>Status: {{ $participantRegistration->status === 'confirmed' ? 'Terkonfirmasi' : 'Daftar tunggu' }}</small></div>
                                    <form method="POST" action="{{ route('participant.registrations.destroy', $participantRegistration) }}" onsubmit="return confirm('Batalkan pendaftaran acara ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger w-100" type="submit">Batalkan Pendaftaran</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('participant.registrations.store', $event) }}" data-loading-submit>
                                        @csrf
                                        <button class="btn btn-primary w-100" type="submit">Daftar Sekarang</button>
                                    </form>
                                @endif
                            @else
                                <a class="btn btn-primary w-100" href="{{ route('dashboard') }}">Buka Dashboard</a>
                            @endif
                        @else
                            <a class="btn btn-primary w-100" href="{{ route('login', ['redirect' => route('events.show', $event->slug)]) }}">Masuk untuk Mendaftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div></div></section>
</x-public-layout>
