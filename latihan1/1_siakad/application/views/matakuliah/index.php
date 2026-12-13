<div class="d-flex justify-content-between mb-3">
    <h3>Data Mata Kuliah</h3>
    <a href="<?= site_url('matakuliah/tambah') ?>" class="btn btn-primary">+ Tambah Mata Kuliah</a>
</div>
<table class="table table-bordered table-striped">
    <thead><tr><th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php foreach ($matakuliah as $mk): ?>
        <tr>
            <td><?= htmlspecialchars($mk->kode_mk) ?></td>
            <td><?= htmlspecialchars($mk->nama_mk) ?></td>
            <td><?= $mk->sks ?></td>
            <td><?= $mk->semester ?></td>
            <td><a href="<?= site_url('matakuliah/hapus/' . $mk->kode_mk) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus MK?')">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
