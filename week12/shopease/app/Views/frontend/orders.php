<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Pesanan Saya &amp; Bukti Transfer Privat</h1>
            <p class="text-muted small mb-0">
                Menampilkan khusus pesanan milik <strong><?= esc($user['name'] ?? '') ?></strong>
                (<code>@<?= esc($user['username'] ?? '') ?></code> &bull; Role: <span class="badge bg-secondary">Customer</span>)
            </p>
        </div>
        <a href="<?= base_url('catalog') ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bag me-1"></i>Belanja Lagi
        </a>
    </div>

    <?php if (! empty($sessionSecurity)): ?>
        <div class="bg-white border border-primary-subtle rounded-4 p-3 mb-4 shadow-sm small">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success"><i class="bi bi-shield-lock-fill me-1"></i>Session Aktif</span>
                    <span>
                        <strong>Anti Session Fixation:</strong>
                        ID Lama <code><?= esc($sessionSecurity['old_id_prefix']) ?></code>
                        <i class="bi bi-arrow-right mx-1 text-primary"></i>
                        ID Baru <code><?= esc($sessionSecurity['new_id_prefix']) ?></code>
                    </span>
                </div>
                <span class="text-muted"><i class="bi bi-clock me-1"></i>Regenerasi: <?= esc($sessionSecurity['regenerated_at']) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="bg-white border rounded-4 p-5 text-center">
            <i class="bi bi-box-seam display-3 text-muted"></i>
            <h2 class="h5 fw-bold mt-3">Belum Ada Pesanan</h2>
            <p class="text-muted mb-4">Anda belum memiliki pesanan pada akun ini. Mulai belanja sekarang!</p>
            <a href="<?= base_url('catalog') ?>" class="btn btn-primary px-4">Lihat Katalog Produk</a>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-4">
            <?php foreach ($orders as $order): ?>
                <?php
                $badgeClass = match ($order['status']) {
                    'Dikirim', 'Selesai' => 'bg-success',
                    'Diproses'           => 'bg-info text-dark',
                    'Pembayaran Ditolak' => 'bg-danger',
                    default              => 'bg-warning text-dark',
                };
                ?>
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-3 mb-3">
                        <div>
                            <span class="fw-bold text-primary"><?= esc($order['code']) ?></span>
                            <span class="text-muted small ms-2"><i class="bi bi-clock me-1"></i><?= esc($order['created_at']) ?></span>
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <span class="badge bg-light text-dark border">
                                Pembayaran: <?= esc($order['payment_status'] ?? 'Belum Diunggah') ?>
                            </span>
                            <span class="badge <?= $badgeClass ?> px-3 py-2">
                                <?= esc($order['status']) ?>
                            </span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <h2 class="h6 fw-bold mb-2">Item Pesanan</h2>
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($order['items'] as $item): ?>
                                    <li class="d-flex justify-content-between small mb-1">
                                        <span><?= esc($item['product']['name']) ?> (<?= esc($item['qty']) ?>x)</span>
                                        <span class="fw-semibold">Rp <?= number_format($item['line_total'], 0, ',', '.') ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="col-md-5 small text-muted">
                            <div><strong class="text-dark">Penerima:</strong> <?= esc($order['recipient_name']) ?> (<?= esc($order['phone']) ?>)</div>
                            <div><strong class="text-dark">Alamat:</strong> <?= esc($order['address']) ?></div>
                            <div><strong class="text-dark">Pengiriman:</strong> <?= esc($order['shipping_method']) ?></div>
                            <div><strong class="text-dark">Pembayaran:</strong> <?= esc($order['payment_method']) ?></div>
                            <?php if (! empty($order['tracking_number'])): ?>
                                <div class="mt-2">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-upc-scan me-1"></i>Resi: <?= esc($order['tracking_number']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 border-top pt-3">
                        <div class="fw-bold">
                            Total: <span class="text-primary fs-5">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <?php if (! empty($order['payment_proof'])): ?>
                                <a href="<?= base_url('payments/proof/' . esc($order['code'])) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-file-earmark-lock2 me-1"></i>Lihat Bukti Transfer Privat
                                </a>
                            <?php endif; ?>

                            <?php if (($order['payment_status'] ?? '') !== 'Terverifikasi'): ?>
                                <form action="<?= base_url('orders/upload-proof/' . esc($order['code'])) ?>" method="post" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center gap-2">
                                    <?= csrf_field() ?>
                                    <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" style="max-width: 230px;" required>
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-upload me-1"></i><?= ! empty($order['payment_proof']) ? 'Ganti Bukti' : 'Unggah Bukti Transfer' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
