<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>" class="text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('admin/products') ?>" class="text-decoration-none">Kelola Produk</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail #<?= esc($product['id']) ?></li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Detail Produk #<?= esc($product['id']) ?> (Read)</h1>
        <p class="text-muted small mb-0">Menampilkan seluruh atribut produk yang tersimpan di <code>ProductModel</code>.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('product/' . esc($product['id'])) ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-box-arrow-up-right me-1"></i>Lihat di Storefront
        </a>
        <a href="<?= base_url('admin/products/edit/' . esc($product['id'])) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil-square me-1"></i>Edit Produk
        </a>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="rounded-4 overflow-hidden border bg-light mb-3">
                <img src="<?= esc($product['image']) ?>"
                     alt="<?= esc($product['name']) ?>"
                     class="img-fluid w-100"
                     style="max-height: 320px; object-fit: cover;">
            </div>

            <div class="p-3 bg-light border rounded-3 small">
                <div class="fw-semibold text-dark mb-2"><i class="bi bi-database-check text-primary me-1"></i>Metadata Penyimpanan</div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">ID Produk</span>
                    <code>#<?= esc($product['id']) ?></code>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Sumber Data</span>
                    <code>writable/data/products.json</code>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Dibuat Pada</span>
                    <code><?= esc($product['created_at'] ?? '-') ?></code>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Diperbarui Pada</span>
                    <code><?= esc($product['updated_at'] ?? '-') ?></code>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                    <?= esc($product['category']) ?>
                </span>
                <?php if (! empty($product['featured'])): ?>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2">
                        <i class="bi bi-star-fill me-1"></i>Produk Unggulan
                    </span>
                <?php endif; ?>
                <span class="badge <?= (int) $product['stock'] <= 10 ? 'bg-warning text-dark' : 'bg-success' ?> px-3 py-2">
                    Stok: <?= esc($product['stock']) ?> unit
                </span>
                <span class="ms-auto small fw-semibold text-warning-emphasis">
                    <i class="bi bi-star-fill text-warning me-1"></i><?= esc(number_format((float) ($product['rating'] ?? 4.8), 1)) ?> / 5.0
                </span>
            </div>

            <h2 class="h3 fw-bold mb-2"><?= esc($product['name']) ?></h2>
            <div class="fs-3 fw-bold text-primary mb-3">
                Rp <?= number_format((int) $product['price'], 0, ',', '.') ?>
            </div>

            <div class="mb-3">
                <div class="small fw-semibold text-muted text-uppercase mb-1">Deskripsi Singkat</div>
                <p class="mb-0"><?= esc($product['description']) ?></p>
            </div>

            <div class="mb-4">
                <div class="small fw-semibold text-muted text-uppercase mb-1">Deskripsi Lengkap</div>
                <p class="text-muted mb-0"><?= esc($product['details'] ?? $product['description']) ?></p>
            </div>

            <div class="mb-4">
                <div class="small fw-semibold text-muted text-uppercase mb-2">Spesifikasi Utama</div>
                <?php if (! empty($product['specs'])): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <tbody>
                                <?php foreach ($product['specs'] as $label => $value): ?>
                                    <tr>
                                        <th class="bg-light text-muted fw-semibold" style="width: 36%;"><?= esc($label) ?></th>
                                        <td><?= esc($value) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted small fst-italic mb-0">Belum ada spesifikasi tambahan.</p>
                <?php endif; ?>
            </div>

            <div class="d-flex flex-wrap gap-2 border-top pt-3">
                <a href="<?= base_url('admin/products/edit/' . esc($product['id'])) ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil-square me-1"></i>Edit Produk Ini
                </a>
                <form action="<?= base_url('admin/products/delete/' . esc($product['id'])) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus produk ini secara permanen?');" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
