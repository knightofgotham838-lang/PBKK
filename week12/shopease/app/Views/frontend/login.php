<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 58px; height: 58px;">
                        <i class="bi bi-shield-lock-fill fs-3"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Masuk ke ShopEase</h1>
                    <p class="text-muted small mb-2">Session-Based Authentication &amp; Role-Based Access Control (RBAC)</p>
                    <div class="d-flex justify-content-center flex-wrap gap-1">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                            <i class="bi bi-key me-1"></i>password_hash()
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                            <i class="bi bi-arrow-repeat me-1"></i>Session Regeneration
                        </span>
                        <span class="badge bg-dark-subtle text-dark border border-dark-subtle">
                            <i class="bi bi-shield-check me-1"></i>AuthFilter RBAC
                        </span>
                    </div>
                </div>

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="loginIdentifier" class="form-label fw-semibold">Email atau Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text"
                                   id="loginIdentifier"
                                   name="identifier"
                                   class="form-control"
                                   value="<?= esc(old('identifier', '')) ?>"
                                   placeholder="contoh: user@shopease.test atau customer"
                                   required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="loginPassword" class="form-label fw-semibold">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password"
                                   id="loginPassword"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan kata sandi"
                                   required>
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted mb-4">
                    Belum punya akun Customer?
                    <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none">Daftar Sekarang</a>
                </div>

                <!-- Informasi Akun Demo 3 Role -->
                <div class="bg-light border rounded-3 p-3 small">
                    <div class="fw-semibold mb-2 text-dark">
                        <i class="bi bi-people-fill text-primary me-1"></i>Akun Demo 3 Level Akses (Klik untuk isi otomatis):
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($demoUsers as $demo): ?>
                            <button type="button"
                                    class="btn btn-sm btn-white bg-white border text-start d-flex justify-content-between align-items-center py-2 px-3 shadow-sm"
                                    onclick="fillDemoLogin('<?= esc($demo['email'], 'js') ?>', '<?= esc($demo['password'], 'js') ?>')">
                                <span>
                                    <span class="badge <?= esc($demo['badge']) ?> me-1"><?= esc($demo['role_label']) ?></span>
                                    <strong class="text-dark"><?= esc($demo['name']) ?></strong><br>
                                    <span class="text-muted">
                                        <code><?= esc($demo['username']) ?></code> / <?= esc($demo['email']) ?> &bull; <code><?= esc($demo['password']) ?></code>
                                    </span>
                                </span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2">Isi</span>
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
function fillDemoLogin(identifier, password) {
    document.getElementById('loginIdentifier').value = identifier;
    document.getElementById('loginPassword').value = password;
}
</script>
<?= $this->endSection() ?>
