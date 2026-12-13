<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <span class="badge bg-danger mb-1"><i class="bi bi-shield-lock-fill me-1"></i>Menu Khusus Administrator (filter: auth:admin)</span>
            <h1 class="h5 fw-bold mb-1">Verifikasi Pembayaran &amp; Bukti Transfer Privat</h1>
            <p class="text-muted small mb-0">
                Hanya <strong>Administrator</strong> yang dapat memverifikasi pembayaran. Bukti transfer diambil aman dari <code>writable/uploads/payments/</code> melalui <code>PaymentProofController</code>.
            </p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Nominal &amp; Metode</th>
                    <th>Bukti Transfer (Privat)</th>
                    <th>Status Verifikasi</th>
                    <th>Aksi Admin</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <?php
                    $payStatus = $order['payment_status'] ?? 'Belum Diunggah';
                    $payClass  = match ($payStatus) {
                        'Terverifikasi'       => 'bg-success',
                        'Menunggu Verifikasi' => 'bg-warning text-dark',
                        'Ditolak'             => 'bg-danger',
                        default               => 'bg-secondary',
                    };
                    ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-primary"><?= esc($order['code']) ?></div>
                            <small class="text-muted"><?= esc($order['created_at']) ?></small>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($order['customer_name'] ?? $order['recipient_name']) ?></div>
                            <small class="text-muted"><?= esc($order['customer_email'] ?? '-') ?></small>
                        </td>
                        <td>
                            <div class="fw-bold">Rp <?= number_format($order['total'], 0, ',', '.') ?></div>
                            <small class="text-muted"><?= esc($order['payment_method']) ?></small>
                        </td>
                        <td>
                            <?php if (! empty($order['payment_proof'])): ?>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="<?= base_url('payments/proof/' . esc($order['code'])) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-file-earmark-lock2 me-1"></i>Buka Bukti
                                    </a>
                                </div>
                                <small class="text-muted d-block mt-1"><code>writable/uploads/payments/<?= esc($order['payment_proof']) ?></code></small>
                            <?php else: ?>
                                <span class="text-muted small">Belum diunggah</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $payClass ?>"><?= esc($payStatus) ?></span>
                            <?php if (! empty($order['verified_by'])): ?>
                                <div class="small text-muted mt-1">Oleh: <?= esc($order['verified_by']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (! empty($order['payment_proof'])): ?>
                                <div class="d-flex gap-1">
                                    <form action="<?= base_url('admin/payments/verify/' . esc($order['code'])) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="decision" value="approve">
                                        <button type="submit" class="btn btn-success btn-sm" <?= $payStatus === 'Terverifikasi' ? 'disabled' : '' ?>>
                                            <i class="bi bi-check-lg me-1"></i>Verifikasi
                                        </button>
                                    </form>
                                    <form action="<?= base_url('admin/payments/verify/' . esc($order['code'])) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="decision" value="reject">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="text-muted small">Menunggu unggahan</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
