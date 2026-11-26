<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Kelola Akses Scanner</h2></x-slot>
    <div class="container py-4">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('warning'))<div class="alert alert-warning">{{ session('warning') }}</div>@endif
        @if(session('scanner_activation_url'))<div class="alert alert-info"><div class="fw-semibold mb-2">Tautan aktivasi cadangan</div><div class="input-group"><input class="form-control" id="scanner-activation-url" type="text" value="{{ session('scanner_activation_url') }}" readonly><button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('scanner-activation-url').value); this.textContent='Disalin';">Salin tautan</button></div></div>@endif
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0">
                    <div class="card-body p-4">
                        <h1 class="h5 fw-bold mb-3">Atur Akses Scanner</h1>
                        <form method="POST" action="{{ route('admin.scanner-access.store') }}" data-loading-submit>
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="organizer_id">Organizer</label>
                                <select id="organizer_id" class="form-select" name="organizer_id" required>
                                    <option value="">Pilih organizer</option>
                                    @foreach($organizers as $organizer)
                                        <option value="{{ $organizer->id }}">{{ $organizer->name }} — {{ $organizer->email }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="event_id">Acara</label>
                                <select id="event_id" class="form-select" name="event_id" required>
                                    <option value="">Pilih acara</option>
                                    @foreach($events as $event)
                                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="access_type">Cara memberi izin</label>
                                <select id="access_type" class="form-select" name="access_type" required>
                                    <option value="invitation">Kirim undangan email</option>
                                    <option value="direct">Aktifkan langsung lewat web</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold" for="expires_in_hours">Masa berlaku undangan (jam)</label>
                                <input id="expires_in_hours" class="form-control" type="number" name="expires_in_hours" min="1" max="168" value="24">
                                <small class="form-text text-muted">Hanya digunakan jika memilih undangan email.</small>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Simpan Akses</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-8"><div class="card border-0 overflow-hidden"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Organizer</th><th>Acara</th><th>Status</th><th>Kedaluwarsa</th><th class="text-end">Aksi</th></tr></thead><tbody>@forelse($accesses as $access)<tr><td>{{ $access->organizer->name }}</td><td>{{ $access->event->title }}</td><td>@if($access->revoked_at)<span class="badge text-bg-danger">Dicabut</span>@elseif($access->invitation_used_at)<span class="badge text-bg-success">Aktif</span>@elseif($access->invitation_expires_at?->isPast())<span class="badge text-bg-secondary">Kedaluwarsa</span>@else<span class="badge text-bg-warning">Menunggu aktivasi</span>@endif</td><td>{{ $access->invitation_expires_at?->translatedFormat('d M Y • H:i') ?? '—' }}</td><td class="text-end">@if(!$access->revoked_at)<form method="POST" action="{{ route('admin.scanner-access.destroy', $access) }}" onsubmit="return confirm('Cabut akses scanner ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Cabut</button></form>@endif</td></tr>@empty<tr><td colspan="5" class="text-center text-secondary py-4">Belum ada akses scanner.</td></tr>@endforelse</tbody></table></div></div><div class="mt-4">{{ $accesses->links() }}</div></div>
        </div>
    </div>
</x-app-layout>
