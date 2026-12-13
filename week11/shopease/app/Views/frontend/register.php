<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                        <i class="bi bi-person-plus-fill fs-3"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Buat Akun Customer</h1>
                    <p class="text-muted small mb-0">Kata sandi disimpan aman menggunakan <code>password_hash()</code> bawaan PHP</p>
                </div>

                <form action="<?= base_url('register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="regName" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text"
                               id="regName"
                               name="name"
                               class="form-control"
                               value="<?= esc(old('name', '')) ?>"
                               placeholder="Nama lengkap Anda"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="regUsername" class="form-label fw-semibold">Username</label>
                        <input type="text"
                               id="regUsername"
                               name="username"
                               class="form-control"
                               value="<?= esc(old('username', '')) ?>"
                               placeholder="contoh: andi_pratama"
                               pattern="[a-zA-Z0-9_]{3,24}"
                               required>
                        <div class="form-text">3–24 karakter: huruf, angka, atau underscore (_). Bisa dipakai untuk login.</div>
                    </div>

                    <div class="mb-3">
                        <label for="regEmail" class="form-label fw-semibold">Email</label>
                        <input type="email"
                               id="regEmail"
                               name="email"
                               class="form-control"
                               value="<?= esc(old('email', '')) ?>"
                               placeholder="nama@email.com"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="regPassword" class="form-label fw-semibold">Kata Sandi</label>
                        <input type="password"
                               id="regPassword"
                               name="password"
                               class="form-control"
                               placeholder="Minimal 6 karakter"
                               minlength="6"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="regPasswordConfirm" class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                        <input type="password"
                               id="regPasswordConfirm"
                               name="password_confirm"
                               class="form-control"
                               placeholder="Ulangi kata sandi"
                               minlength="6"
                               required>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-person-check me-1"></i>Daftar sebagai Customer
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted">
                    Sudah punya akun?
                    <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
