<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Kelola Pengguna</h2></x-slot>

    <div class="container py-4">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div><p class="text-secondary mb-1">Administrasi akun</p><h1 class="h3 fw-bold mb-0">Daftar Pengguna</h1></div>
        </div>

        <form class="card border-0 p-3 mb-4" method="GET" action="{{ route('admin.users.index') }}">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold" for="search">Cari nama atau email</label><input id="search" class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Nama atau email"></div>
                <div class="col-md-4"><label class="form-label fw-semibold" for="role">Role</label><select id="role" class="form-select" name="role"><option value="">Semua role</option>@foreach($roles as $role)<option value="{{ $role->slug }}" @selected(request('role') === $role->slug)>{{ $role->name }}</option>@endforeach</select></div>
                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Cari</button></div>
            </div>
        </form>

        <div class="card border-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Status</th><th>Role</th><th>Bergabung</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>@forelse($user->roles as $role)<span class="badge text-bg-light text-primary me-1">{{ $role->name }}</span>@empty<span class="text-secondary">—</span>@endforelse</td>
                            <td>{{ $user->created_at->translatedFormat('d M Y') }}</td>
                            <td class="text-end">
                                @if($user->id !== auth()->id() && ! $user->hasRole('administrator'))
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }} secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-secondary small">Dilindungi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>

        <form class="card border-0 p-3 mb-4" method="POST" action="{{ route('admin.users.update-role') }}">
            @csrf
            @method('PATCH')
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="role_email">Email pengguna</label>
                    <input id="role_email" class="form-control" type="email" name="email" value="{{ old('email') }}" required placeholder="organizer@contoh.com">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="role_name">Jadikan sebagai</label>
                    <select id="role_name" class="form-select" name="role" required>
                        <option value="participant">Participant</option>
                        <option value="organizer">Organizer</option>
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Ubah Role</button></div>
            </div>
            @error('email')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            @error('role')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        </form>
    </div>
</x-app-layout>
