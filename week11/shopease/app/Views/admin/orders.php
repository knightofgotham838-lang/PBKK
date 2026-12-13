<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h5 fw-bold mb-1">Daftar Pesanan Masuk</h1>
            <p class="text-muted small mb-0">Dapat diakses oleh <strong>Operator Toko</strong> dan <strong>Administrator</strong> (<code>filter: auth:operator,admin</code>).</p>
        </div>
        <a href="<?= base_url('admin/shipments') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-truck me-1"></i>Kelola Pengiriman
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status Bayar</th>
                    <th>Status Pesanan</th>
                    <th>Bukti Privat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-primary"><?= esc($order['code']) ?></div>
                            <small class="text-muted"><?= esc($order['created_at']) ?></small>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($order['customer_name'] ?? $order['recipient_name']) ?></div>
                            <small class="text-muted"><?= esc($order['customer_email'] ?? '-') ?></small>
                        </td>
                        <td class="small">
                            <?php foreach ($order['items'] as $item): ?>
                                <div><?= esc($item['product']['name']) ?> &times; <?= esc($item['qty']) ?></div>
                            <?php endforeach; ?>
                        </td>
                        <td class="fw-semibold">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                        <td>
                            <?php
                            $payStatus = $order['payment_status'] ?? 'Belum Diunggah';
                            $payClass  = match ($payStatus) {
                                'Terverifikasi'       => 'bg-success',
                                'Menunggu Verifikasi' => 'bg-warning text-dark',
                                'Ditolak'             => 'bg-danger',
                                default               => 'bg-secondary',
                            };
                            ?>
                            <span class="badge <?= $payClass ?>"><?= esc($payStatus) ?></span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><?= esc($order['status']) ?></span>
                            <?php if (! empty($order['tracking_number'])): ?>
                                <div class="small text-muted mt-1">Resi: <code><?= esc($order['tracking_number']) ?></code></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (! empty($order['payment_proof'])): ?>
                                <a href="<?= base_url('payments/proof/' . esc($order['code'])) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-file-earmark-lock2 me-1"></i>Lihat Bukti
                                </a>
                            <?php else: ?>
                                <span class="text-muted small">Belum ada</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
