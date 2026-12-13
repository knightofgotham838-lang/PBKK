<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('catalog') ?>" class="text-decoration-none">Katalog</a></li>
            <li class="breadcrumb-item">
                <a href="<?= base_url('catalog?category=' . esc($product['category_slug'])) ?>" class="text-decoration-none">
                    <?= esc($product['category']) ?>
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
        </ol>
    </nav>

    <!-- Kartu Detail Produk -->
    <div class="bg-white border rounded-4 p-4 p-lg-5 shadow-sm mb-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <div class="rounded-4 overflow-hidden border bg-light">
                    <img src="<?= esc($product['image']) ?>"
                         alt="<?= esc($product['name']) ?>"
                         class="img-fluid w-100"
                         style="max-height: 420px; object-fit: cover;">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <a href="<?= base_url('catalog?category=' . esc($product['category_slug'])) ?>"
                       class="badge bg-primary bg-opacity-10 text-primary text-decoration-none px-3 py-2">
                        <?= esc($product['category']) ?>
                    </a>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>Stok Tersedia (<?= esc($product['stock']) ?>)
                    </span>
                    <span class="small text-warning fw-semibold ms-auto">
                        <i class="bi bi-star-fill"></i> <?= esc($product['rating']) ?> / 5.0
                    </span>
                </div>

                <h1 class="h2 fw-bold mb-2"><?= esc($product['name']) ?></h1>

                <div class="display-6 fw-bold text-primary mb-3">
                    Rp <?= number_format($product['price'], 0, ',', '.') ?>
                </div>

                <p class="text-muted mb-4">
                    <?= esc($product['details'] ?? $product['description']) ?>
                </p>

                <!-- Spesifikasi Produk -->
                <?php if (!empty($product['specs'])): ?>
                    <div class="mb-4">
                        <h2 class="h6 fw-bold mb-2">Spesifikasi Utama</h2>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <tbody>
                                    <?php foreach ($product['specs'] as $label => $value): ?>
                                        <tr>
                                            <th class="bg-light text-muted fw-semibold" style="width: 38%;"><?= esc($label) ?></th>
                                            <td><?= esc($value) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Form Tambah ke Keranjang & Beli Langsung -->
                <form action="<?= base_url('cart/add') ?>" method="post" class="border-top pt-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= esc($product['id']) ?>">

                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-5 col-sm-4">
                            <label for="productQty" class="form-label fw-semibold small mb-1">Jumlah</label>
                            <input type="number"
                                   id="productQty"
                                   name="qty"
                                   class="form-control"
                                   value="1"
                                   min="1"
                                   max="<?= esc($product['stock']) ?>"
                                   required>
                        </div>
                        <div class="col-7 col-sm-8 text-muted small">
                            Maksimal pembelian <?= esc($product['stock']) ?> unit sesuai stok saat ini.
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                            <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                        </button>
                        <button type="submit" name="buy_now" value="1" class="btn btn-outline-primary btn-lg flex-grow-1">
                            <i class="bi bi-lightning-charge me-1"></i>Beli Langsung
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Produk Terkait -->
    <?php if (!empty($relatedProducts)): ?>
        <section>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Produk Lainnya untuk Anda</h2>
                <a href="<?= base_url('catalog') ?>" class="text-decoration-none small fw-semibold">
                    Lihat Katalog <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row g-4">
                <?php foreach ($relatedProducts as $rel): ?>
                    <div class="col-md-4">
                        <div class="card product-card h-100 rounded-3 overflow-hidden">
                            <a href="<?= base_url('product/' . esc($rel['id'])) ?>">
                                <img src="<?= esc($rel['image']) ?>" class="card-img-top product-img" alt="<?= esc($rel['name']) ?>">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-light text-primary border align-self-start mb-2"><?= esc($rel['category']) ?></span>
                                <h3 class="h6 fw-bold mb-1"><?= esc($rel['name']) ?></h3>
                                <p class="text-muted small flex-grow-1 mb-2"><?= esc($rel['description']) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="fw-bold text-primary">Rp <?= number_format($rel['price'], 0, ',', '.') ?></span>
                                    <a href="<?= base_url('product/' . esc($rel['id'])) ?>" class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
