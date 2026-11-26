<x-guest-layout>
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-2">Selamat datang kembali</h1>
        <p class="text-secondary mb-0">Masuk untuk mengelola kegiatan dan tiket Anda.</p>
    </div>

    <x-auth-session-status class="alert alert-success" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" data-loading-submit>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Alamat email</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@perusahaan.id">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label fw-semibold">Kata sandi</label>
                @if (Route::has('password.request'))
                    <a class="small text-decoration-none" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>
            <div class="input-group">
                <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="password" aria-label="Tampilkan atau sembunyikan kata sandi">Tampilkan</button>
            </div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label text-secondary">Tetap masuk</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Masuk</button>

        <p class="text-center text-secondary mt-4 mb-0">
            Belum memiliki akun?
            <a class="fw-semibold text-decoration-none" href="{{ route('register') }}">Daftar sekarang</a>
        </p>
    </form>
</x-guest-layout>
