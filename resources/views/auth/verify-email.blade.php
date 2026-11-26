<x-guest-layout>
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-2">Verifikasi email</h1>
        <p class="text-secondary mb-0">Terima kasih telah mendaftar. Buka tautan verifikasi yang dikirim ke email Anda.</p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success">Tautan verifikasi baru telah dikirim.</div>
    @endif

    <div class="d-grid gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary w-100">Kirim Ulang Email Verifikasi</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100">Keluar</button>
        </form>
    </div>
</x-guest-layout>
