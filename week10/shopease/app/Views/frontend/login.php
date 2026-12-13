<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                        <i class="bi bi-person-lock fs-3"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Masuk ke ShopEase</h1>
                    <p class="text-muted small mb-0">Masuk untuk mengelola pesanan dan mempercepat proses checkout</p>
                </div>

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label fw-semibold">Email</label>
                        <input type="email"
                               id="loginEmail"
                               name="email"
                               class="form-control"
                               value="<?= esc(old('email', '')) ?>"
                               placeholder="user@shopease.test"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="loginPassword" class="form-label fw-semibold">Kata Sandi</label>
                        <input type="password"
                               id="loginPassword"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan kata sandi"
                               required>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted mb-4">
                    Belum punya akun?
                    <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none">Daftar Sekarang</a>
                </div>

                <!-- Informasi Akun Demo -->
                <div class="bg-light border rounded-3 p-3 small">
                    <div class="fw-semibold mb-2 text-dark">
                        <i class="bi bi-info-circle text-primary me-1"></i>Akun Demo (Klik untuk mengisi otomatis):
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($demoUsers as $demo): ?>
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary text-start d-flex justify-content-between align-items-center"
                                    onclick="fillDemoLogin('<?= esc($demo['email'], 'js') ?>', '<?= esc($demo['password'], 'js') ?>')">
                                <span>
                                    <strong><?= esc($demo['name']) ?></strong><br>
                                    <span class="text-muted"><?= esc($demo['email']) ?> / <?= esc($demo['password']) ?></span>
                                </span>
                                <span class="badge bg-primary">Isi</span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function fillDemoLogin(email, password) {
    document.getElementById('loginEmail').value = email;
    document.getElementById('loginPassword').value = password;
}
</script>
<?= $this->endSection() ?>
