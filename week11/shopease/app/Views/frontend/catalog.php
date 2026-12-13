<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <!-- Header Katalog -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">
                <?php if ($search_query !== ''): ?>
                    Hasil Pencarian: "<?= esc($search_query) ?>"
                <?php elseif ($active_category !== null): ?>
                    Kategori <?= esc($active_category['name']) ?>
                <?php else: ?>
                    Katalog Produk
                <?php endif; ?>
            </h1>
            <p class="text-muted small mb-0">
                Menampilkan <?= count($products) ?> produk tersedia
            </p>
        </div>

        <!-- Form Filter & Urutkan -->
        <form action="<?= base_url('catalog') ?>" method="get" class="d-flex flex-wrap align-items-center gap-2">
            <?php if ($category_slug !== ''): ?>
                <input type="hidden" name="category" value="<?= esc($category_slug) ?>">
            <?php endif; ?>
            <div class="input-group input-group-sm" style="max-width: 240px;">
                <input type="search" name="q" value="<?= esc($search_query) ?>" class="form-control" placeholder="Cari di katalog...">
                <button type="submit" class="btn btn-primary" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <select name="sort" class="form-select form-select-sm w-auto" onchange="this.form.submit()" aria-label="Urutkan produk">
                <option value="" <?= $sort === '' ? 'selected' : '' ?>>Urutan Default</option>
                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga: Termurah</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga: Termahal</option>
                <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Nama: A - Z</option>
            </select>
        </form>
    </div>

    <!-- Filter Kategori Pills -->
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <a href="<?= base_url('catalog' . ($search_query !== '' ? '?q=' . urlencode($search_query) : '')) ?>"
           class="btn btn-sm rounded-pill <?= $category_slug === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">
            Semua Kategori
        </a>
        <?php foreach ($categories as $cat): ?>
            <?php
            $params = ['category' => $cat['slug']];
            if ($search_query !== '') {
                $params['q'] = $search_query;
            }
            if ($sort !== '') {
                $params['sort'] = $sort;
            }
            ?>
            <a href="<?= base_url('catalog?' . http_build_query($params)) ?>"
               class="btn btn-sm rounded-pill <?= $category_slug === $cat['slug'] ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <i class="bi <?= esc($cat['icon']) ?> me-1"></i><?= esc($cat['name']) ?>
            </a>
        <?php endforeach; ?>

        <?php if ($search_query !== '' || $category_slug !== '' || $sort !== ''): ?>
            <a href="<?= base_url('catalog') ?>" class="btn btn-sm btn-link text-danger text-decoration-none">
                <i class="bi bi-x-circle me-1"></i>Reset Filter
            </a>
        <?php endif; ?>
    </div>

    <!-- Daftar Produk -->
    <?php if (empty($products)): ?>
        <div class="bg-white border rounded-4 p-5 text-center">
            <i class="bi bi-search display-4 text-muted"></i>
            <h2 class="h5 fw-bold mt-3">Produk Tidak Ditemukan</h2>
            <p class="text-muted mb-4">
                Maaf, kami tidak menemukan produk yang sesuai dengan kata kunci atau filter Anda.
            </p>
            <a href="<?= base_url('catalog') ?>" class="btn btn-primary">Lihat Semua Produk</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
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

                            <h2 class="h6 fw-bold mb-1">
                                <a href="<?= base_url('product/' . esc($product['id'])) ?>" class="text-decoration-none text-dark">
                                    <?= esc($product['name']) ?>
                                </a>
                            </h2>
                            <p class="text-muted small flex-grow-1 mb-3">
                                <?= esc($product['description']) ?>
                            </p>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fs-5 fw-bold text-primary">
                                        Rp <?= number_format($product['price'], 0, ',', '.') ?>
                                    </span>
                                    <span class="small text-warning fw-semibold">
                                        <i class="bi bi-star-fill"></i> <?= esc($product['rating']) ?>
                                    </span>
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
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
