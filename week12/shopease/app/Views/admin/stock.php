<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h5 fw-bold mb-1">Manajemen Stok Produk</h1>
            <p class="text-muted small mb-0">Dapat diakses oleh <strong>Operator Toko</strong> dan <strong>Administrator</strong> (<code>filter: auth:operator,admin</code>).</p>
        </div>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-box-seam me-1"></i>Kelola CRUD Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok Tersedia</th>
                    <th style="width: 220px;">Perbarui Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td>#<?= esc($product['id']) ?></td>
                        <td class="fw-semibold"><?= esc($product['name']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= esc($product['category']) ?></span></td>
                        <td>Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge <?= $product['stock'] <= 10 ? 'bg-warning text-dark' : 'bg-success' ?>">
                                <?= esc($product['stock']) ?> unit
                            </span>
                        </td>
                        <td>
                            <form action="<?= base_url('admin/stock/update/' . esc($product['id'])) ?>" method="post" class="d-flex gap-2">
                                <?= csrf_field() ?>
                                <input type="number" name="stock" min="0" max="9999" value="<?= esc($product['stock']) ?>" class="form-control form-control-sm" required>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
