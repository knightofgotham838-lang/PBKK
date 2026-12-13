<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="bg-white border rounded-4 p-4 p-md-5">
        <h1 class="h3 fw-bold mb-3">Tentang ShopEase</h1>
        <p class="text-muted">
            ShopEase adalah aplikasi toko online berbasis web yang dikembangkan menggunakan CodeIgniter 4 untuk menyediakan katalog terpusat, manajemen keranjang belanja, checkout terstruktur, verifikasi pembayaran, serta pelacakan pengiriman.
        </p>
        <a href="<?= base_url('/') ?>" class="btn btn-outline-primary mt-2">Kembali ke Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>
