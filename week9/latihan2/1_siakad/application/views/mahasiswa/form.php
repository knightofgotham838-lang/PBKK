<h3>Tambah Mahasiswa</h3>
<form method="post" enctype="multipart/form-data">
    <div class="form-group"><label>NRP</label><input type="text" name="nrp" class="form-control" required></div>
    <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
    <div class="form-group"><label>Jurusan</label><input type="text" name="jurusan" class="form-control" required></div>
    <div class="form-group"><label>Angkatan</label><input type="number" name="angkatan" class="form-control" value="2025" required></div>
    <div class="form-group"><label>Foto</label><input type="file" name="foto" class="form-control-file"></div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="<?= site_url('mahasiswa') ?>" class="btn btn-secondary">Batal</a>
</form>
