<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>
<h3 class="mb-4">Katalog Produk</h3>
<div class="row">
    <?php foreach ($products as $p): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="<?= base_url('upload/product/' . $p->image) ?>" class="card-img-top" style="height:200px;object-fit:cover;" alt="">
            <div class="card-body">
                <span class="badge badge-secondary mb-1"><?= htmlspecialchars($p->category) ?></span>
                <h5 class="card-title"><?= htmlspecialchars($p->name) ?></h5>
                <p class="text-success font-weight-bold">Rp <?= number_format($p->price, 0, ',', '.') ?></p>
                <p class="card-text small"><?= htmlspecialchars($p->description) ?></p>
            </div>
            <div class="card-footer bg-white">
                <a href="<?= site_url('toko/tambah_keranjang/' . $p->product_id) ?>" class="btn btn-success btn-sm btn-block">+ Tambah ke Keranjang</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
