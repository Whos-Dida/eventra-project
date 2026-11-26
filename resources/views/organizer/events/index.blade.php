<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Kelola Acara</h2></x-slot>
    <div class="container py-4">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <div class="d-flex justify-content-between align-items-center mb-4"><div><p class="text-secondary mb-1">Daftar acara milik Anda</p><h1 class="h3 fw-bold mb-0">Acara Saya</h1></div><a class="btn btn-primary" href="{{ route('organizer.events.create') }}">Buat Acara</a></div>
        @if($events->isEmpty())
            <div class="card border-0 p-5 text-center"><h2 class="h5 fw-bold">Belum ada acara</h2><p class="text-secondary">Buat acara pertama Anda untuk mulai menerima peserta.</p><a class="btn btn-primary" href="{{ route('organizer.events.create') }}">Buat Acara Pertama</a></div>
        @else
            <div class="card border-0 overflow-hidden"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Acara</th><th>Kategori</th><th>Jadwal</th><th>Status</th><th>Pendaftaran</th><th class="text-end">Aksi</th></tr></thead><tbody>@foreach($events as $event)<tr><td><strong>{{ $event->title }}</strong><br><small class="text-secondary">{{ $event->location }}</small></td><td>{{ $event->category->name }}</td><td>{{ $event->starts_at->translatedFormat('d M Y • H:i') }}</td><td><span class="badge {{ $event->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $event->is_published ? 'Dipublikasikan' : 'Draft' }}</span></td><td>{{ $event->confirmed_registrations_count }} / {{ $event->capacity }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('organizer.events.show', $event) }}">Kelola</a></td></tr>@endforeach</tbody></table></div></div>
            <div class="mt-4 d-flex justify-content-center eventra-pagination">{{ $events->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-app-layout>
