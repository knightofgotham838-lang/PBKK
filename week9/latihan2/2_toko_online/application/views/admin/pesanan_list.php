<h3>Daftar Pesanan Masuk</h3>
<table class="table table-bordered">
    <thead><tr><th>ID</th><th>Pelanggan</th><th>HP</th><th>Alamat</th><th>Total</th><th>Status</th><th>Ubah Status</th></tr></thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= $o->order_id ?></td>
            <td><?= htmlspecialchars($o->customer_name) ?></td>
            <td><?= htmlspecialchars($o->phone) ?></td>
            <td><?= htmlspecialchars($o->address) ?></td>
            <td>Rp <?= number_format($o->total_price, 0, ',', '.') ?></td>
            <td><span class="badge badge-info"><?= $o->status ?></span></td>
            <td>
                <a href="<?= site_url('admin/pesanan/status/' . $o->order_id . '/paid') ?>" class="btn btn-xs btn-sm btn-success">Paid</a>
                <a href="<?= site_url('admin/pesanan/status/' . $o->order_id . '/shipped') ?>" class="btn btn-xs btn-sm btn-primary">Shipped</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
