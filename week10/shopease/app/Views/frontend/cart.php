<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Keranjang Belanja</h1>
            <p class="text-muted small mb-0">Kelola produk pilihan Anda sebelum melanjutkan ke checkout</p>
        </div>
        <?php if (!empty($items)): ?>
            <form action="<?= base_url('cart/clear') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i>Kosongkan Keranjang
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (empty($items)): ?>
        <div class="bg-white border rounded-4 p-5 text-center">
            <i class="bi bi-cart-x display-3 text-muted"></i>
            <h2 class="h5 fw-bold mt-3">Keranjang Belanja Masih Kosong</h2>
            <p class="text-muted mb-4">Yuk jelajahi produk unggulan kami dan temukan barang favorit Anda!</p>
            <a href="<?= base_url('catalog') ?>" class="btn btn-primary px-4">
                <i class="bi bi-bag me-1"></i>Mulai Belanja
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white border rounded-4 overflow-hidden shadow-sm">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Produk</th>
                                    <th>Harga</th>
                                    <th style="width: 150px;">Jumlah</th>
                                    <th>Subtotal</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <?php $p = $item['product']; ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= esc($p['image']) ?>"
                                                     alt="<?= esc($p['name']) ?>"
                                                     class="rounded-3 border"
                                                     style="width: 64px; height: 64px; object-fit: cover;">
                                                <div>
                                                    <a href="<?= base_url('product/' . esc($p['id'])) ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                                        <?= esc($p['name']) ?>
                                                    </a>
                                                    <span class="badge bg-light text-primary border small"><?= esc($p['category']) ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-nowrap">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                                        <td>
                                            <form action="<?= base_url('cart/update') ?>" method="post" class="d-flex align-items-center gap-1">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="product_id" value="<?= esc($p['id']) ?>">
                                                <input type="number"
                                                       name="qty"
                                                       value="<?= esc($item['qty']) ?>"
                                                       min="1"
                                                       max="<?= esc($p['stock']) ?>"
                                                       class="form-control form-control-sm text-center"
                                                       style="width: 64px;">
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Perbarui jumlah">
                                                    <i class="bi bi-check2"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="fw-bold text-primary text-nowrap">
                                            Rp <?= number_format($item['line_total'], 0, ',', '.') ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <form action="<?= base_url('cart/remove/' . esc($p['id'])) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h2 class="h5 fw-bold mb-3">Ringkasan Belanja</h2>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Estimasi Ongkir</span>
                        <span class="fw-semibold">Rp <?= number_format($shipping, 0, ',', '.') ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold">Total Bayar</span>
                        <span class="fs-5 fw-bold text-primary">Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('checkout') ?>" class="btn btn-primary btn-lg">
                            Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="<?= base_url('catalog') ?>" class="btn btn-outline-secondary">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
