<x-guest-layout>
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-2">Konfirmasi kata sandi</h1>
        <p class="text-secondary mb-0">Ini adalah area aman. Konfirmasi kata sandi Anda sebelum melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" data-loading-submit>
        @csrf
        <div class="mb-4">
            <label for="password" class="form-label fw-semibold">Kata sandi</label>
            <div class="input-group">
                <input id="password" class="form-control @error('password') is-invalid @enderror" type="password"
                    name="password" required autocomplete="current-password">
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="password">Tampilkan</button>
            </div>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">Konfirmasi</button>
    </form>
</x-guest-layout>
