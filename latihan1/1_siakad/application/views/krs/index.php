<h3>KRS Mahasiswa: <?= htmlspecialchars($mhs->nama) ?> (<?= $mhs->nrp ?>)</h3>
<form action="<?= site_url('krs/tambah') ?>" method="post" class="form-inline my-3">
    <input type="hidden" name="nrp" value="<?= $mhs->nrp ?>">
    <select name="kode_mk" class="form-control mr-2" required>
        <option value="">-- Pilih Mata Kuliah --</option>
        <?php foreach ($list_mk as $mk): ?>
            <option value="<?= $mk->kode_mk ?>"><?= $mk->kode_mk ?> - <?= $mk->nama_mk ?> (<?= $mk->sks ?> SKS)</option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="tahun_ajaran" class="form-control mr-2" value="2025/2026" required>
    <input type="text" name="nilai" class="form-control mr-2" placeholder="Nilai (A/AB/B)" style="width:120px">
    <button type="submit" class="btn btn-success">+ Ambil MK</button>
</form>
<table class="table table-bordered">
    <thead><tr><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Tahun Ajaran</th><th>Nilai</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php $total_sks = 0; foreach ($krs as $row): $total_sks += $row->sks; ?>
        <tr>
            <td><?= $row->kode_mk ?></td>
            <td><?= htmlspecialchars($row->nama_mk) ?></td>
            <td><?= $row->sks ?></td>
            <td><?= htmlspecialchars($row->tahun_ajaran) ?></td>
            <td><strong><?= htmlspecialchars($row->nilai) ?></strong></td>
            <td><a href="<?= site_url('krs/hapus/' . $row->id_krs . '/' . $mhs->nrp) ?>" class="btn btn-sm btn-danger">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="2">Total SKS Diambil</th><th colspan="4"><?= $total_sks ?> SKS</th></tr></tfoot>
</table>
<a href="<?= site_url('mahasiswa') ?>" class="btn btn-secondary">&larr; Kembali</a>
