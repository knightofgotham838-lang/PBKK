<h3>Keranjang Belanja</h3>
<?php if ($this->cart->total_items() == 0): ?>
    <div class="alert alert-info">Keranjang masih kosong. <a href="<?= site_url('toko') ?>">Belanja sekarang</a>.</div>
<?php else: ?>
    <table class="table table-bordered">
        <thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            <?php foreach ($this->cart->contents() as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['qty'] ?></td>
                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><th colspan="3">Total</th><th>Rp <?= number_format($this->cart->total(), 0, ',', '.') ?></th></tr></tfoot>
    </table>
    <a href="<?= site_url('toko/hapus_keranjang') ?>" class="btn btn-danger">Kosongkan</a>
    <a href="<?= site_url('toko/checkout') ?>" class="btn btn-success">Lanjut Checkout &rarr;</a>
<?php endif; ?>
