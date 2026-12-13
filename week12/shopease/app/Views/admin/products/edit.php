<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php $errors = $validation_errors ?? []; ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>" class="text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('admin/products') ?>" class="text-decoration-none">Kelola Produk</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit #<?= esc($product['id']) ?></li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Edit Produk #<?= esc($product['id']) ?> (Update)</h1>
        <p class="text-muted small mb-0">Ubah informasi produk lalu simpan perubahan melalui <code>AdminProductController::update(<?= esc($product['id']) ?>)</code>.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/products/show/' . esc($product['id'])) ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-eye me-1"></i>Lihat Detail
        </a>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<?php if (! empty($errors)): ?>
    <div class="alert alert-danger rounded-4 shadow-sm">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i>Validasi Input Gagal:</div>
        <ul class="mb-0 small">
            <?php foreach ($errors as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= base_url('admin/products/update/' . esc($product['id'])) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Perbarui Informasi Produk</h2>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="<?= esc(old('name', $product['name'])) ?>"
                           class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           required>
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="category_slug" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                        <?php $selectedCategory = old('category_slug', $product['category_slug']); ?>
                        <select id="category_slug"
                                name="category_slug"
                                class="form-select <?= isset($errors['category_slug']) ? 'is-invalid' : '' ?>"
                                required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= esc($cat['slug']) ?>" <?= $selectedCategory === $cat['slug'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['category_slug'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['category_slug']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label for="price" class="form-label fw-semibold small">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number"
                               id="price"
                               name="price"
                               min="1000"
                               max="100000000"
                               step="500"
                               value="<?= esc(old('price', (string) $product['price'])) ?>"
                               class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                               required>
                        <?php if (isset($errors['price'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['price']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <label for="stock" class="form-label fw-semibold small">Stok <span class="text-danger">*</span></label>
                        <input type="number"
                               id="stock"
                               name="stock"
                               min="0"
                               max="9999"
                               value="<?= esc(old('stock', (string) $product['stock'])) ?>"
                               class="form-control <?= isset($errors['stock']) ? 'is-invalid' : '' ?>"
                               required>
                        <?php if (isset($errors['stock'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['stock']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <label for="rating" class="form-label fw-semibold small">Rating</label>
                        <input type="number"
                               id="rating"
                               name="rating"
                               min="1"
                               max="5"
                               step="0.1"
                               value="<?= esc(old('rating', (string) ($product['rating'] ?? '4.8'))) ?>"
                               class="form-control <?= isset($errors['rating']) ? 'is-invalid' : '' ?>">
                        <?php if (isset($errors['rating'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['rating']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold small">Deskripsi Singkat <span class="text-danger">*</span></label>
                    <textarea id="description"
                              name="description"
                              rows="2"
                              class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                              required><?= esc(old('description', $product['description'])) ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['description']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="details" class="form-label fw-semibold small">Deskripsi Lengkap</label>
                    <textarea id="details"
                              name="details"
                              rows="3"
                              class="form-control <?= isset($errors['details']) ? 'is-invalid' : '' ?>"><?= esc(old('details', $product['details'] ?? '')) ?></textarea>
                    <?php if (isset($errors['details'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['details']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-0">
                    <label for="specs_text" class="form-label fw-semibold small">Spesifikasi Utama (1 baris = <code>Label: Nilai</code>)</label>
                    <textarea id="specs_text"
                              name="specs_text"
                              rows="4"
                              class="form-control font-monospace small"><?= esc(old('specs_text', $specs_text ?? '')) ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="bg-white border rounded-4 p-4 shadow-sm mb-3">
                <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Gambar Saat Ini</h2>
                <div class="rounded-3 overflow-hidden border bg-light mb-3">
                    <img src="<?= esc($product['image']) ?>"
                         alt="<?= esc($product['name']) ?>"
                         class="img-fluid w-100"
                         style="max-height: 180px; object-fit: cover;">
                </div>

                <div class="mb-3">
                    <label for="image_file" class="form-label fw-semibold small">Ganti dengan Upload Gambar Baru</label>
                    <input type="file"
                           id="image_file"
                           name="image_file"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="form-control form-control-sm <?= isset($errors['image_file']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['image_file'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['image_file']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="image_url" class="form-label fw-semibold small">URL Gambar</label>
                    <input type="text"
                           id="image_url"
                           name="image_url"
                           value="<?= esc(old('image_url', $product['image'])) ?>"
                           class="form-control form-control-sm">
                    <div class="form-text">Biarkan tetap sama jika tidak ingin mengganti gambar.</div>
                </div>

                <?php $isFeatured = old('name') !== null ? (bool) old('featured') : ! empty($product['featured']); ?>
                <div class="form-check form-switch border-top pt-3 mb-3">
                    <input class="form-check-input"
                           type="checkbox"
                           role="switch"
                           id="featured"
                           name="featured"
                           value="1"
                           <?= $isFeatured ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold small" for="featured">Tampilkan sebagai Produk Unggulan</label>
                </div>

                <div class="border-top pt-2 small text-muted">
                    <div>Dibuat: <code><?= esc($product['created_at'] ?? '-') ?></code></div>
                    <div>Diperbarui: <code><?= esc($product['updated_at'] ?? '-') ?></code></div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save2-fill me-1"></i>Simpan Perubahan
                </button>
                <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
