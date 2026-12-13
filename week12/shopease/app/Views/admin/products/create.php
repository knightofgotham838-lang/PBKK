<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php $errors = $validation_errors ?? []; ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>" class="text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('admin/products') ?>" class="text-decoration-none">Kelola Produk</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tambah Produk</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Tambah Produk Baru (Create)</h1>
        <p class="text-muted small mb-0">Lengkapi informasi produk di bawah ini. Validasi server-side dijalankan oleh <code>AdminProductController::store()</code>.</p>
    </div>
    <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
    </a>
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

<form action="<?= base_url('admin/products/store') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Informasi Utama Produk</h2>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="<?= esc(old('name')) ?>"
                           class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           placeholder="Contoh: Bluetooth Speaker Portable"
                           required>
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="category_slug" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                        <select id="category_slug"
                                name="category_slug"
                                class="form-select <?= isset($errors['category_slug']) ? 'is-invalid' : '' ?>"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= esc($cat['slug']) ?>" <?= old('category_slug') === $cat['slug'] ? 'selected' : '' ?>>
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
                               value="<?= esc(old('price')) ?>"
                               class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                               placeholder="250000"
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
                               value="<?= esc(old('stock', '10')) ?>"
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
                               value="<?= esc(old('rating', '4.8')) ?>"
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
                              placeholder="Ringkasan produk yang tampil pada kartu katalog (min. 10 karakter)..."
                              required><?= esc(old('description')) ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['description']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="details" class="form-label fw-semibold small">Deskripsi Lengkap</label>
                    <textarea id="details"
                              name="details"
                              rows="3"
                              class="form-control <?= isset($errors['details']) ? 'is-invalid' : '' ?>"
                              placeholder="Penjelasan lengkap fitur, keunggulan, dan kegunaan produk..."><?= esc(old('details')) ?></textarea>
                    <?php if (isset($errors['details'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['details']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-0">
                    <label for="specs_text" class="form-label fw-semibold small">Spesifikasi Utama (1 baris = <code>Label: Nilai</code>)</label>
                    <textarea id="specs_text"
                              name="specs_text"
                              rows="4"
                              class="form-control font-monospace small"
                              placeholder="Konektivitas: Bluetooth 5.3&#10;Baterai: Hingga 20 jam&#10;Garansi: 1 Tahun Resmi"><?= esc(old('specs_text')) ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="bg-white border rounded-4 p-4 shadow-sm mb-3">
                <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Gambar &amp; Visibilitas</h2>

                <div class="mb-3">
                    <label for="image_file" class="form-label fw-semibold small">Unggah Gambar Produk (Opsional)</label>
                    <input type="file"
                           id="image_file"
                           name="image_file"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="form-control form-control-sm <?= isset($errors['image_file']) ? 'is-invalid' : '' ?>">
                    <div class="form-text">Format JPG/PNG/WEBP, maks 2MB. Disimpan di <code>public/uploads/products/</code>.</div>
                    <?php if (isset($errors['image_file'])): ?>
                        <div class="invalid-feedback"><?= esc($errors['image_file']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="image_url" class="form-label fw-semibold small">Atau URL Gambar (Opsional)</label>
                    <input type="text"
                           id="image_url"
                           name="image_url"
                           value="<?= esc(old('image_url')) ?>"
                           class="form-control form-control-sm"
                           placeholder="https://placehold.co/600x400/...">
                    <div class="form-text">Jika keduanya dikosongkan, placeholder gambar otomatis dibuat berdasarkan kategori.</div>
                </div>

                <div class="form-check form-switch border-top pt-3">
                    <input class="form-check-input"
                           type="checkbox"
                           role="switch"
                           id="featured"
                           name="featured"
                           value="1"
                           <?= old('featured') ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold small" for="featured">Tampilkan sebagai Produk Unggulan</label>
                    <div class="form-text">Produk unggulan akan muncul di halaman Beranda publik.</div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle-fill me-1"></i>Simpan Produk Baru
                </button>
                <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
