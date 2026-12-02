<x-app-layout>
    <x-slot name="header"><h2 class="h5 mb-0 fw-bold">Kelola Akses Scanner</h2></x-slot>
    <div class="container py-4">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <div class="card border-0 mb-4">
            <div class="card-body p-4">
                <h1 class="h5 fw-bold mb-2">Ubah Role Organizer / Scanner</h1>
                <p class="text-secondary">Role ini dapat membuat acara dan melakukan check-in untuk semua acara. Perubahan role tidak mengirim email.</p>
                <form method="POST" action="{{ route('admin.scanner-access.update-role') }}" data-loading-submit>
                    @csrf
                    @method('PATCH')
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="role_email">Pengguna</label>
                            <select id="role_email" class="form-select" name="email" required>
                                <option value="">Pilih pengguna</option>
                                @foreach($eligibleUsers as $eligibleUser)
                                    <option value="{{ $eligibleUser->email }}" @selected(old('email') === $eligibleUser->email)>{{ $eligibleUser->name }} — {{ $eligibleUser->email }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="role_name">Role</label>
                            <select id="role_name" class="form-select" name="role" required>
                                <option value="">Pilih role</option>
                                <option value="participant" @selected(old('role') === 'participant')>Peserta</option>
                                <option value="organizer" @selected(old('role') === 'organizer')>Organizer / Scanner</option>
                            </select>
                        </div>
                        <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Simpan Role</button></div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
