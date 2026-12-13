<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bg-white border border-danger-subtle rounded-4 p-4 p-md-5 shadow-sm">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 64px; height: 64px;">
                        <i class="bi bi-shield-x fs-1"></i>
                    </div>
                    <div>
                        <span class="badge bg-danger mb-1">HTTP 403 Forbidden &bull; <?= esc($guard_type ?? 'AuthFilter') ?></span>
                        <h1 class="h4 fw-bold mb-0 text-dark"><?= esc($reason_title ?? 'Akses Ditolak') ?></h1>
                    </div>
                </div>

                <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-octagon-fill mt-1"></i>
                    <div>
                        <strong>Permintaan diblokir di sisi server.</strong><br>
                        <?= esc($reason_message ?? 'Anda tidak memiliki hak akses untuk membuka resource ini.') ?>
                    </div>
                </div>

                <div class="bg-light border rounded-3 p-3 mb-4 small">
                    <div class="row g-2">
                        <div class="col-sm-4 text-muted">Endpoint Diminta</div>
                        <div class="col-sm-8"><code class="text-danger fw-semibold"><?= esc($requested_path ?? '/') ?></code></div>

                        <?php if (! empty($current_user)): ?>
                            <div class="col-sm-4 text-muted">Pengguna Aktif</div>
                            <div class="col-sm-8 fw-semibold">
                                <?= esc($current_user['name']) ?>
                                <span class="text-muted fw-normal">(@<?= esc($current_user['username'] ?? '') ?> &bull; <?= esc($current_user['email']) ?>)</span>
                            </div>

                            <div class="col-sm-4 text-muted">Role Saat Ini</div>
                            <div class="col-sm-8"><span class="badge bg-secondary"><?= esc($current_role ?? $current_user['role']) ?></span></div>
                        <?php endif; ?>

                        <?php if (! empty($required_roles)): ?>
                            <div class="col-sm-4 text-muted">Hak Akses Dibutuhkan</div>
                            <div class="col-sm-8"><span class="badge bg-primary"><?= esc($required_roles) ?></span></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <?php
                    $role = $current_user['role'] ?? '';
                    if (in_array($role, ['admin', 'operator'], true)):
                    ?>
                        <a href="<?= base_url('admin') ?>" class="btn btn-primary">
                            <i class="bi bi-speedometer2 me-1"></i>Kembali ke Panel Admin
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/') ?>" class="btn btn-primary">
                            <i class="bi bi-house-door me-1"></i>Kembali ke Beranda
                        </a>
                        <a href="<?= base_url('orders') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-box-seam me-1"></i>Pesanan Saya
                        </a>
                    <?php endif; ?>

                    <form action="<?= base_url('logout') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar &amp; Ganti Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
