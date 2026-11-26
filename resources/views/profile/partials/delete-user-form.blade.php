<section>
    <h2 class="h5 fw-bold text-danger">Hapus Akun</h2>
    <p class="text-secondary">Menghapus akun akan menghapus seluruh data akun secara permanen.</p>

    <button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">Hapus Akun</button>

    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="deleteAccountModalLabel">Konfirmasi Penghapusan Akun</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-secondary">Masukkan kata sandi untuk mengonfirmasi penghapusan permanen.</p>
                        <label for="delete_password" class="form-label fw-semibold">Kata sandi</label>
                        <div class="input-group">
                            <input id="delete_password" name="password" type="password" class="form-control" required>
                            <button class="btn btn-outline-secondary" type="button" data-password-toggle="delete_password">Tampilkan</button>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
