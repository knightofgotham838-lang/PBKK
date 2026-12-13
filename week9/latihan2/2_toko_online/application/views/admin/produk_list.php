<div class="d-flex justify-content-between mb-3">
    <h3>Manajemen Produk</h3>
    <a href="<?= site_url('admin/produk/tambah') ?>" class="btn btn-primary">+ Tambah Produk</a>
</div>
<table class="table table-bordered">
    <thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><img src="<?= base_url('upload/product/' . $p->image) ?>" width="56" alt=""></td>
            <td><?= htmlspecialchars($p->name) ?></td>
            <td><?= htmlspecialchars($p->category) ?></td>
            <td>Rp <?= number_format($p->price, 0, ',', '.') ?></td>
            <td><?= $p->stock ?></td>
            <td><a href="<?= site_url('admin/produk/hapus/' . $p->product_id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
