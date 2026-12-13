<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php $isAdmin = ($user['role'] ?? '') === 'admin'; ?>

<?php if (! empty($sessionSecurity)): ?>
    <div class="bg-white border border-primary-subtle rounded-4 p-3 mb-4 shadow-sm small">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-success"><i class="bi bi-shield-lock-fill me-1"></i>Session Aktif</span>
                <span>
                    <strong>Session ID Regeneration:</strong>
                    <code><?= esc($sessionSecurity['old_id_prefix']) ?></code>
                    <i class="bi bi-arrow-right mx-1 text-primary"></i>
                    <code><?= esc($sessionSecurity['new_id_prefix']) ?></code>
                </span>
                <span class="text-muted">| <?= esc($sessionSecurity['auth_method']) ?></span>
            </div>
            <span class="text-muted"><i class="bi bi-clock me-1"></i><?= esc($sessionSecurity['regenerated_at']) ?></span>
        </div>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm">
            <div class="text-muted small">Total Pesanan</div>
            <div class="fs-2 fw-bold text-primary"><?= esc($totalOrders) ?></div>
            <a href="<?= base_url('admin/orders') ?>" class="small text-decoration-none">Kelola Pesanan &rarr;</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm">
            <div class="text-muted small">Menunggu Verifikasi Bayar</div>
            <div class="fs-2 fw-bold text-warning"><?= esc($pendingVerification) ?></div>
            <?php if ($isAdmin): ?>
                <a href="<?= base_url('admin/payments') ?>" class="small text-decoration-none">Verifikasi Sekarang &rarr;</a>
            <?php else: ?>
                <a href="<?= base_url('admin/payments') ?>" class="small text-danger text-decoration-none"><i class="bi bi-lock-fill me-1"></i>Khusus Administrator</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm">
            <div class="text-muted small">Stok Menipis (&le; 10)</div>
            <div class="fs-2 fw-bold text-info"><?= esc($lowStockCount) ?></div>
            <a href="<?= base_url('admin/stock') ?>" class="small text-decoration-none">Perbarui Stok &rarr;</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm">
            <div class="text-muted small">Pelanggan Terdaftar</div>
            <div class="fs-2 fw-bold text-success"><?= esc($customerCount) ?></div>
            <?php if ($isAdmin): ?>
                <a href="<?= base_url('admin/customers') ?>" class="small text-decoration-none">Kelola Pelanggan &rarr;</a>
            <?php else: ?>
                <a href="<?= base_url('admin/customers') ?>" class="small text-danger text-decoration-none"><i class="bi bi-lock-fill me-1"></i>Khusus Administrator</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Pesanan Terbaru</h2>
                <a href="<?= base_url('admin/orders') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td class="fw-semibold text-primary"><?= esc($order['code']) ?></td>
                                <td><?= esc($order['customer_name'] ?? $order['recipient_name']) ?></td>
                                <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                <td><span class="badge bg-light text-dark border"><?= esc($order['status']) ?></span></td>
                                <td>
                                    <?php if (! empty($order['payment_proof'])): ?>
                                        <a href="<?= base_url('payments/proof/' . esc($order['code'])) ?>" target="_blank" class="btn btn-xs btn-outline-secondary btn-sm py-0 px-2">
                                            <i class="bi bi-file-earmark-lock2"></i> Lihat
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="bg-white border rounded-4 p-4 shadow-sm h-100">
            <h2 class="h5 fw-bold mb-3"><i class="bi bi-shield-check text-primary me-2"></i>Matriks Hak Akses (AuthFilter RBAC)</h2>
            <p class="small text-muted mb-3">
                Role aktif Anda:
                <?php if ($isAdmin): ?>
                    <span class="badge bg-danger">Administrator</span> (Akses Penuh)
                <?php else: ?>
                    <span class="badge bg-warning text-dark">Operator Toko</span> (Terbatas pada Operasional)
                <?php endif; ?>
            </p>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <span><code>/admin</code> (Dashboard)</span>
                    <span class="badge bg-success">Diizinkan</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <span><code>/admin/products</code> (CRUD Produk)</span>
                    <span class="badge bg-success">Diizinkan</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <span><code>/admin/orders</code> (Pesanan)</span>
                    <span class="badge bg-success">Diizinkan</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <span><code>/admin/shipments</code> (Pengiriman)</span>
                    <span class="badge bg-success">Diizinkan</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <span><code>/admin/stock</code> (Manajemen Stok)</span>
                    <span class="badge bg-success">Diizinkan</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <span><code>/admin/payments</code> (Verifikasi Bayar)</span>
                    <?php if ($isAdmin): ?>
                        <span class="badge bg-success">Diizinkan</span>
                    <?php else: ?>
                        <a href="<?= base_url('admin/payments') ?>" class="badge bg-danger text-decoration-none">Ditolak (403)</a>
                    <?php endif; ?>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                    <span><code>/admin/customers</code> (Pelanggan)</span>
                    <?php if ($isAdmin): ?>
                        <span class="badge bg-success">Diizinkan</span>
                    <?php else: ?>
                        <a href="<?= base_url('admin/customers') ?>" class="badge bg-danger text-decoration-none">Ditolak (403)</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
