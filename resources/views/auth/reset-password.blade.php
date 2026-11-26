<x-guest-layout>
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-2">Atur ulang kata sandi</h1>
        <p class="text-secondary mb-0">Masukkan kata sandi baru untuk akun EVENTRA Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" data-loading-submit>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Alamat email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Kata sandi baru</label>
            <div class="input-group"><input id="password" class="form-control" type="password" name="password" required autocomplete="new-password"><button class="btn btn-outline-secondary" type="button" data-password-toggle="password">Tampilkan</button></div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi kata sandi</label>
            <div class="input-group"><input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password"><button class="btn btn-outline-secondary" type="button" data-password-toggle="password_confirmation">Tampilkan</button></div>
        </div>

        <button type="submit" class="btn btn-primary w-100">Simpan Kata Sandi Baru</button>
    </form>
</x-guest-layout>
