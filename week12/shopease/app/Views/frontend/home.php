<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">

    <!-- 1. Hero Banner -->
    <section class="hero-section p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill">
                    Belanja Online Praktis &amp; Terpercaya
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Temukan Kebutuhan Harian Terbaik di ShopEase
                </h1>
                <p class="lead text-white-50 mb-4">
                    Jelajahi katalog produk pilihan mulai dari elektronik, fashion, hingga aksesoris dengan stok real-time dan proses checkout yang aman.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#produk-unggulan" class="btn btn-light btn-lg text-primary fw-semibold px-4">
                        Belanja Sekarang
                    </a>
                    <a href="<?= base_url('catalog') ?>" class="btn btn-outline-light btn-lg px-4">
                        Lihat Katalog
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <div class="p-4 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-25">
                    <i class="bi bi-cart-check display-1 text-warning"></i>
                    <h5 class="mt-3 fw-semibold">Pengiriman Terpantau</h5>
                    <p class="small text-white-50 mb-3">
                        Pantau status pembayaran hingga nomor resi pengiriman langsung dari akun Anda.
                    </p>
                    <a href="<?= base_url('orders') ?>" class="btn btn-sm btn-warning fw-semibold">
                        <i class="bi bi-truck me-1"></i>Lacak Pesanan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Kategori Produk -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Kategori Pilihan</h2>
                <p class="text-muted small mb-0">Telusuri produk berdasarkan kategori favorit Anda</p>
            </div>
            <a href="<?= base_url('catalog') ?>" class="text-decoration-none fw-semibold small">
                Semua Kategori <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
                <div class="col-md-4">
                    <a href="<?= base_url('catalog?category=' . esc($cat['slug'])) ?>" class="text-decoration-none text-dark">
                        <div class="card category-card h-100 rounded-3 p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-3">
                                    <i class="bi <?= esc($cat['icon']) ?>"></i>
                                </div>
                                <div>
                                    <h3 class="h6 fw-bold mb-1"><?= esc($cat['name']) ?></h3>
                                    <p class="text-muted small mb-0"><?= esc($cat['description']) ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 3. Produk Unggulan -->
    <section id="produk-unggulan" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Produk Unggulan</h2>
                <p class="text-muted small mb-0">Produk aktif dengan ketersediaan stok siap kirim</p>
            </div>
            <a href="<?= base_url('catalog') ?>" class="text-decoration-none fw-semibold small">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card product-card h-100 rounded-3 overflow-hidden">
                        <a href="<?= base_url('product/' . esc($product['id'])) ?>">
                            <img src="<?= esc($product['image']) ?>"
                                 class="card-img-top product-img"
                                 alt="<?= esc($product['name']) ?>">
                        </a>

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-light text-primary border">
                                    <?= esc($product['category']) ?>
                                </span>
                                <span class="small text-muted">
                                    Stok: <?= esc($product['stock']) ?>
                                </span>
                            </div>

                            <h3 class="h6 fw-bold mb-1">
                                <a href="<?= base_url('product/' . esc($product['id'])) ?>" class="text-decoration-none text-dark">
                                    <?= esc($product['name']) ?>
                                </a>
                            </h3>
                            <p class="text-muted small flex-grow-1 mb-3">
                                <?= esc($product['description']) ?>
                            </p>

                            <div class="mt-auto">
                                <div class="fs-5 fw-bold text-primary mb-3">
                                    Rp <?= number_format($product['price'], 0, ',', '.') ?>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="<?= base_url('product/' . esc($product['id'])) ?>" class="btn btn-primary btn-sm">
                                        Detail Produk
                                    </a>
                                    <form action="<?= base_url('cart/add') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($product['id']) ?>">
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                            <i class="bi bi-cart-plus me-1"></i>Tambah Keranjang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 4. Ringkasan Alur Belanja -->
    <section class="bg-white border rounded-4 p-4">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <a href="<?= base_url('catalog') ?>" class="text-decoration-none text-dark d-block">
                    <i class="bi bi-search fs-2 text-primary mb-2"></i>
                    <h3 class="h6 fw-bold">1. Pilih Produk</h3>
                    <p class="text-muted small mb-0">Cari produk, filter kategori, dan cek ketersediaan stok dengan cepat.</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?= base_url('cart') ?>" class="text-decoration-none text-dark d-block">
                    <i class="bi bi-credit-card-2-front fs-2 text-primary mb-2"></i>
                    <h3 class="h6 fw-bold">2. Checkout &amp; Bayar</h3>
                    <p class="text-muted small mb-0">Masukkan alamat pengiriman dan konfirmasi pembayaran dengan mudah.</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?= base_url('orders') ?>" class="text-decoration-none text-dark d-block">
                    <i class="bi bi-truck fs-2 text-primary mb-2"></i>
                    <h3 class="h6 fw-bold">3. Lacak Pesanan</h3>
                    <p class="text-muted small mb-0">Pantau verifikasi pembayaran, pemrosesan, hingga pengiriman barang.</p>
                </a>
            </div>
        </div>
    </section>

</div>
<?= $this->endSection() ?>
