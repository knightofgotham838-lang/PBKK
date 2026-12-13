<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-3">
        <h1 class="h5 fw-bold mb-1">Manajemen Pengiriman &amp; Nomor Resi</h1>
        <p class="text-muted small mb-0">Dapat diakses oleh <strong>Operator Toko</strong> dan <strong>Administrator</strong> (<code>filter: auth:operator,admin</code>).</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Pesanan</th>
                    <th>Penerima &amp; Alamat</th>
                    <th>Status Saat Ini</th>
                    <th style="width: 360px;">Perbarui Pengiriman</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-primary"><?= esc($order['code']) ?></div>
                            <small class="text-muted"><?= esc($order['shipping_method']) ?></small>
                        </td>
                        <td class="small">
                            <div class="fw-semibold"><?= esc($order['recipient_name']) ?> (<?= esc($order['phone']) ?>)</div>
                            <div class="text-muted"><?= esc($order['address']) ?></div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><?= esc($order['status']) ?></span>
                            <?php if (! empty($order['tracking_number'])): ?>
                                <div class="small mt-1">Resi: <code><?= esc($order['tracking_number']) ?></code></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="<?= base_url('admin/shipments/update/' . esc($order['code'])) ?>" method="post" class="d-flex gap-2">
                                <?= csrf_field() ?>
                                <input type="text"
                                       name="tracking_number"
                                       class="form-control form-control-sm"
                                       value="<?= esc($order['tracking_number'] ?? '') ?>"
                                       placeholder="Nomor resi">
                                <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                    <?php foreach (['Diproses', 'Dikirim', 'Selesai'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
