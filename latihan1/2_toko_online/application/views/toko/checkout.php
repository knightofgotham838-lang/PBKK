<h3>Checkout Pesanan</h3>
<p>Total yang harus dibayar: <strong class="text-success">Rp <?= number_format($this->cart->total(), 0, ',', '.') ?></strong></p>
<form method="post">
    <div class="form-group"><label>Nama Penerima</label><input type="text" name="customer_name" class="form-control" required></div>
    <div class="form-group"><label>No. HP / WhatsApp</label><input type="text" name="phone" class="form-control" required></div>
    <div class="form-group"><label>Alamat Pengiriman</label><textarea name="address" class="form-control" rows="3" required></textarea></div>
    <button type="submit" class="btn btn-success">Konfirmasi Pesanan</button>
    <a href="<?= site_url('toko/keranjang') ?>" class="btn btn-secondary">Kembali</a>
</form>
