<x-guest-layout>
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-2">Lupa kata sandi</h1>
        <p class="text-secondary mb-0">Masukkan email Anda untuk menerima tautan pengaturan ulang kata sandi.</p>
    </div>

    <x-auth-session-status class="alert alert-success" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" data-loading-submit>
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label fw-semibold">Alamat email</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Kirim Tautan Reset</button>
        <p class="text-center mt-4 mb-0"><a class="text-decoration-none" href="{{ route('login') }}">Kembali ke login</a></p>
    </form>
</x-guest-layout>
