<h3>Tambah Produk Baru</h3>
<form method="post" enctype="multipart/form-data">
    <div class="form-group"><label>Nama Produk</label><input type="text" name="name" class="form-control" required></div>
    <div class="form-group"><label>Kategori</label><input type="text" name="category" class="form-control" value="Umum" required></div>
    <div class="form-group"><label>Harga</label><input type="number" name="price" class="form-control" required></div>
    <div class="form-group"><label>Stok</label><input type="number" name="stock" class="form-control" value="10" required></div>
    <div class="form-group"><label>Foto Produk</label><input type="file" name="image" class="form-control-file"></div>
    <div class="form-group"><label>Deskripsi</label><textarea name="description" class="form-control" rows="3" required></textarea></div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="<?= site_url('admin/produk') ?>" class="btn btn-secondary">Batal</a>
</form>
