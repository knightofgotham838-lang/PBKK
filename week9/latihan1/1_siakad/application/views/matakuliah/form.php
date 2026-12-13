<h3>Tambah Mata Kuliah</h3>
<form method="post">
    <div class="form-group"><label>Kode MK</label><input type="text" name="kode_mk" class="form-control" required></div>
    <div class="form-group"><label>Nama Mata Kuliah</label><input type="text" name="nama_mk" class="form-control" required></div>
    <div class="form-group"><label>SKS</label><input type="number" name="sks" class="form-control" required></div>
    <div class="form-group"><label>Semester</label><input type="number" name="semester" class="form-control" required></div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="<?= site_url('matakuliah') ?>" class="btn btn-secondary">Batal</a>
</form>
