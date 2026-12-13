<div class="d-flex justify-content-between mb-3">
    <h3>Data Mahasiswa</h3>
    <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
</div>
<table class="table table-bordered table-striped">
    <thead><tr><th>Foto</th><th>NRP</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php foreach ($mahasiswa as $m): ?>
        <tr>
            <td><img src="<?= base_url('upload/mahasiswa/' . $m->foto) ?>" width="48" alt=""></td>
            <td><?= htmlspecialchars($m->nrp) ?></td>
            <td><?= htmlspecialchars($m->nama) ?></td>
            <td><?= htmlspecialchars($m->jurusan) ?></td>
            <td><?= $m->angkatan ?></td>
            <td>
                <a href="<?= site_url('krs/index/' . $m->nrp) ?>" class="btn btn-sm btn-info">KRS / Nilai</a>
                <a href="<?= site_url('mahasiswa/hapus/' . $m->nrp) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus mahasiswa?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
