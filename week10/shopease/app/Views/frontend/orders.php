<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Pesanan Saya &amp; Pelacakan</h1>
            <p class="text-muted small mb-0">Pantau status pembayaran dan nomor resi pengiriman pesanan Anda</p>
        </div>
        <a href="<?= base_url('catalog') ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bag me-1"></i>Belanja Lagi
        </a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="bg-white border rounded-4 p-5 text-center">
            <i class="bi bi-box-seam display-3 text-muted"></i>
            <h2 class="h5 fw-bold mt-3">Belum Ada Pesanan</h2>
            <p class="text-muted mb-4">Anda belum membuat pesanan pada sesi ini. Mulai belanja sekarang!</p>
            <a href="<?= base_url('catalog') ?>" class="btn btn-primary px-4">Lihat Katalog Produk</a>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-4">
            <?php foreach ($orders as $order): ?>
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-3 mb-3">
                        <div>
                            <span class="fw-bold text-primary"><?= esc($order['code']) ?></span>
                            <span class="text-muted small ms-2"><i class="bi bi-clock me-1"></i><?= esc($order['created_at']) ?></span>
                        </div>
                        <div>
                            <?php if ($order['status'] === 'Dikirim'): ?>
                                <span class="badge bg-success px-3 py-2">
                                    <i class="bi bi-truck me-1"></i><?= esc($order['status']) ?>
                                </span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    <i class="bi bi-hourglass-split me-1"></i><?= esc($order['status']) ?>
                                </span>
                            <?php endif; ?>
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
                            <?php if (!empty($order['tracking_number'])): ?>
                                <div class="mt-2">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-upc-scan me-1"></i>Resi: <?= esc($order['tracking_number']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3">
                        <div class="fw-bold">
                            Total: <span class="text-primary fs-5">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
                        </div>

                        <?php if ($order['status'] !== 'Dikirim'): ?>
                            <form action="<?= base_url('orders/confirm/' . esc($order['code'])) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-success btn-sm px-3">
                                    <i class="bi bi-check2-circle me-1"></i>Konfirmasi Pembayaran
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
