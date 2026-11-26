<section>
    <h2 class="h5 fw-bold">Perbarui Kata Sandi</h2>
    <p class="text-secondary">Gunakan kata sandi yang kuat dan unik.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label fw-semibold">Kata sandi saat ini</label>
            <div class="input-group">
                <input id="update_password_current_password" name="current_password" type="password" class="form-control" required>
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="update_password_current_password">Tampilkan</button>
            </div>
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label fw-semibold">Kata sandi baru</label>
            <div class="input-group">
                <input id="update_password_password" name="password" type="password" class="form-control" required>
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="update_password_password">Tampilkan</button>
            </div>
        </div>

        <div class="mb-4">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">Konfirmasi kata sandi baru</label>
            <div class="input-group">
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" required>
                <button class="btn btn-outline-secondary" type="button" data-password-toggle="update_password_password_confirmation">Tampilkan</button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Kata Sandi</button>
    </form>
</section>
