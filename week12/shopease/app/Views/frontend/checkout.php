<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('cart') ?>" class="text-decoration-none">Keranjang</a></li>
            <li class="breadcrumb-item active" aria-current="page">Checkout</li>
        </ol>
    </nav>

    <h1 class="h3 fw-bold mb-4">Checkout Pesanan</h1>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h2 class="h5 fw-bold mb-3">Informasi Pengiriman &amp; Pembayaran</h2>
                <form action="<?= base_url('checkout') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="recipientName" class="form-label fw-semibold">Nama Penerima</label>
                        <input type="text"
                               id="recipientName"
                               name="recipient_name"
                               class="form-control"
                               value="<?= esc(old('recipient_name', $user['name'] ?? '')) ?>"
                               placeholder="Nama lengkap penerima"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input type="tel"
                               id="phone"
                               name="phone"
                               class="form-control"
                               value="<?= esc(old('phone', '')) ?>"
                               placeholder="Contoh: 081234567890"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Alamat Lengkap Pengiriman</label>
                        <textarea id="address"
                                  name="address"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Jalan, nomor rumah, kecamatan, kota, kode pos"
                                  required><?= esc(old('address', '')) ?></textarea>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="shippingMethod" class="form-label fw-semibold">Metode Pengiriman</label>
                            <select id="shippingMethod" name="shipping_method" class="form-select">
                                <option value="Reguler (2-3 hari)">Reguler (2-3 hari) - Rp 15.000</option>
                                <option value="Hemat (3-5 hari)">Hemat (3-5 hari) - Rp 15.000</option>
                                <option value="Next Day (1 hari)">Next Day (1 hari) - Rp 15.000</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="paymentMethod" class="form-label fw-semibold">Metode Pembayaran</label>
                            <select id="paymentMethod" name="payment_method" class="form-select">
                                <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                                <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                                <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-shield-check me-2"></i>Buat Pesanan
                        </button>
                        <a href="<?= base_url('cart') ?>" class="btn btn-outline-secondary btn-lg">
                            Kembali ke Keranjang
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h2 class="h5 fw-bold mb-3">Ringkasan Pesanan</h2>
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($items as $item): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold"><?= esc($item['product']['name']) ?></div>
                                <small class="text-muted">
                                    <?= esc($item['qty']) ?> x Rp <?= number_format($item['product']['price'], 0, ',', '.') ?>
                                </small>
                            </div>
                            <span class="fw-semibold">Rp <?= number_format($item['line_total'], 0, ',', '.') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Ongkos Kirim</span>
                    <span>Rp <?= number_format($shipping, 0, ',', '.') ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Total Pembayaran</span>
                    <span class="fs-5 fw-bold text-primary">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
