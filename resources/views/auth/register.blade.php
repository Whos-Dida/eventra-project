<x-guest-layout>
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-2">Buat akun EVENTRA</h1>
        <p class="text-secondary mb-0">Daftar untuk menemukan dan mengikuti acara pilihan Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" data-loading-submit>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama lengkap</label>
            <input id="name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama Anda">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Alamat email</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@perusahaan.id">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Kata sandi</label>
            <div class="input-group">
                <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="password" aria-label="Tampilkan atau sembunyikan kata sandi">Tampilkan</button>
            </div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi kata sandi</label>
            <div class="input-group">
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">Tampilkan</button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Buat akun</button>

        <p class="text-center text-secondary mt-4 mb-0">
            Sudah memiliki akun?
            <a class="fw-semibold text-decoration-none" href="{{ route('login') }}">Masuk</a>
        </p>
    </form>
</x-guest-layout>
