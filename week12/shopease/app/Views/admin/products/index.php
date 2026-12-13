<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Header & Tombol Create -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h4 fw-bold mb-0">Kelola Produk (CRUD)</h1>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">CodeIgniter 4 MVC</span>
        </div>
        <p class="text-muted small mb-0">
            Operasi <strong>Create, Read, Update, Delete</strong> produk yang langsung tersinkronisasi ke Katalog publik (<code>writable/data/products.json</code>).
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('catalog') ?>" target="_blank" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-box-arrow-up-right"></i>Lihat Katalog Publik
        </a>
        <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3">
            <i class="bi bi-plus-circle-fill"></i>Tambah Produk Baru
        </a>
    </div>
</div>

<!-- Ringkasan Statistik Produk -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm">
            <div class="text-muted small">Total Produk</div>
            <div class="fs-3 fw-bold text-primary"><?= esc($stats['total_products']) ?></div>
            <div class="small text-muted">Tersimpan di katalog</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm">
            <div class="text-muted small">Produk Unggulan</div>
            <div class="fs-3 fw-bold text-warning"><?= esc($stats['featured_count']) ?></div>
            <div class="small text-muted">Tampil di Beranda</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm">
            <div class="text-muted small">Stok Menipis (&le; 10)</div>
            <div class="fs-3 fw-bold text-danger"><?= esc($stats['low_stock']) ?></div>
            <div class="small text-muted">Perlu restock segera</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="bg-white border rounded-4 p-3 shadow-sm">
            <div class="text-muted small">Total Unit Stok</div>
            <div class="fs-3 fw-bold text-success"><?= esc($stats['total_stock']) ?></div>
            <div class="small text-muted">Seluruh SKU aktif</div>
        </div>
    </div>
</div>

<!-- Filter & Tabel READ Produk -->
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <form action="<?= base_url('admin/products') ?>" method="get" class="row g-2 align-items-center mb-3">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="<?= esc($search_query) ?>" class="form-control" placeholder="Cari nama produk, ID, atau deskripsi...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= esc($cat['slug']) ?>" <?= $category_slug === $cat['slug'] ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Urutkan: Terbaru (ID Desc)</option>
                <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Nama: A - Z</option>
                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga: Termurah</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga: Termahal</option>
                <option value="stock_asc" <?= $sort === 'stock_asc' ? 'selected' : '' ?>>Stok: Terendah</option>
            </select>
        </div>
        <div class="col-md-1 text-md-end">
            <?php if ($search_query !== '' || $category_slug !== '' || $sort !== 'newest'): ?>
                <a href="<?= base_url('admin/products') ?>" class="btn btn-link btn-sm text-danger text-decoration-none p-0">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if (empty($products)): ?>
        <div class="text-center py-5">
            <i class="bi bi-box-seam display-5 text-muted"></i>
            <h2 class="h6 fw-bold mt-3">Belum ada produk yang cocok</h2>
            <p class="text-muted small mb-3">Ubah kata kunci pencarian atau tambahkan produk baru ke katalog.</p>
            <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Tambah Produk Baru
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Rating</th>
                        <th class="text-end" style="width: 230px;">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php
                        $stock = (int) ($product['stock'] ?? 0);
                        $stockBadge = $stock === 0
                            ? 'bg-danger'
                            : ($stock <= 10 ? 'bg-warning text-dark' : 'bg-success');
                        ?>
                        <tr>
                            <td class="text-muted fw-semibold">#<?= esc($product['id']) ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= esc($product['image']) ?>"
                                         alt="<?= esc($product['name']) ?>"
                                         class="rounded-3 border flex-shrink-0"
                                         style="width: 60px; height: 44px; object-fit: cover;">
                                    <div>
                                        <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                                            <a href="<?= base_url('admin/products/show/' . esc($product['id'])) ?>" class="text-decoration-none text-dark">
                                                <?= esc($product['name']) ?>
                                            </a>
                                            <?php if (! empty($product['featured'])): ?>
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 0.7rem;">
                                                    <i class="bi bi-star-fill me-1"></i>Unggulan
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="small text-muted text-truncate" style="max-width: 310px;">
                                            <?= esc($product['description']) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= esc($product['category']) ?></span>
                            </td>
                            <td class="fw-semibold text-nowrap">
                                Rp <?= number_format((int) $product['price'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <span class="badge <?= $stockBadge ?>"><?= esc($stock) ?> unit</span>
                            </td>
                            <td class="text-nowrap small fw-semibold text-warning-emphasis">
                                <i class="bi bi-star-fill text-warning me-1"></i><?= esc(number_format((float) ($product['rating'] ?? 4.8), 1)) ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="btn-group btn-group-sm" role="group" aria-label="Aksi produk">
                                    <a href="<?= base_url('admin/products/show/' . esc($product['id'])) ?>"
                                       class="btn btn-outline-secondary"
                                       title="Lihat Detail Produk">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                    <a href="<?= base_url('admin/products/edit/' . esc($product['id'])) ?>"
                                       class="btn btn-outline-primary"
                                       title="Edit Produk">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-delete-product"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteProductModal"
                                            data-product-id="<?= esc($product['id']) ?>"
                                            data-product-name="<?= esc($product['name']) ?>"
                                            data-delete-url="<?= base_url('admin/products/delete/' . esc($product['id'])) ?>"
                                            title="Hapus Produk">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top small text-muted">
            <span>Menampilkan <strong><?= count($products) ?></strong> dari <strong><?= esc($stats['total_products']) ?></strong> produk.</span>
            <span>Proteksi: <code>filter: auth:operator,admin</code> &amp; <code>CSRF Global</code></span>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Konfirmasi Delete -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-danger" id="deleteProductModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Apakah Anda yakin ingin menghapus produk berikut secara permanen?</p>
                <div class="p-3 bg-light rounded-3 border">
                    <div class="small text-muted">Produk yang akan dihapus:</div>
                    <div class="fw-bold text-dark" id="deleteProductName">-</div>
                    <div class="small text-muted" id="deleteProductIdLabel">ID #-</div>
                </div>
                <p class="small text-muted mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i>Data akan langsung dihapus dari <code>writable/data/products.json</code> dan tidak lagi tampil di Katalog publik.
                </p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <form id="deleteProductForm" action="" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Ya, Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('deleteProductModal');
    if (!modalEl) return;

    modalEl.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;

        var id   = button.getAttribute('data-product-id');
        var name = button.getAttribute('data-product-name');
        var url  = button.getAttribute('data-delete-url');

        document.getElementById('deleteProductName').textContent = name;
        document.getElementById('deleteProductIdLabel').textContent = 'ID #' + id;
        document.getElementById('deleteProductForm').setAttribute('action', url);
    });
});
</script>
<?= $this->endSection() ?>
