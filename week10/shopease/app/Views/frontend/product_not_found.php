<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="bg-white border rounded-4 p-5 text-center my-4">
        <i class="bi bi-box-seam display-3 text-muted"></i>
        <h1 class="h3 fw-bold mt-3">Produk Tidak Ditemukan</h1>
        <p class="text-muted mb-4">Produk yang Anda cari tidak tersedia atau sudah dihapus dari katalog.</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="<?= base_url('catalog') ?>" class="btn btn-primary">Lihat Katalog Produk</a>
            <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary">Kembali ke Beranda</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
