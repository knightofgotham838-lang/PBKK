<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="bg-white border rounded-4 p-4 h-100">
                <h1 class="h3 fw-bold mb-3">Hubungi Kami</h1>
                <p class="text-muted mb-4">Ada pertanyaan terkait produk, stok, atau pesanan Anda? Hubungi tim ShopEase melalui informasi berikut:</p>
                <ul class="list-unstyled mb-4">
                    <li class="mb-3 d-flex align-items-start gap-2">
                        <i class="bi bi-envelope text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold">Email</div>
                            <span class="text-muted">support@shopease.test</span>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start gap-2">
                        <i class="bi bi-telephone text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold">Telepon</div>
                            <span class="text-muted">(031) 555-0199</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-geo-alt text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold">Alamat</div>
                            <span class="text-muted">Jl. Raya Contoh No. 10, Surabaya</span>
                        </div>
                    </li>
                </ul>
                <a href="<?= base_url('/') ?>" class="btn btn-outline-primary">Kembali ke Beranda</a>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="bg-white border rounded-4 p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Kirim Pesan</h2>
                <form action="<?= base_url('contact') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="contactName" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" id="contactName" name="name" value="<?= esc(old('name', session()->get('user')['name'] ?? '')) ?>" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactEmail" class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" class="form-control" id="contactEmail" name="email" value="<?= esc(old('email', session()->get('user')['email'] ?? '')) ?>" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactMessage" class="form-label fw-semibold">Pesan</label>
                        <textarea class="form-control" id="contactMessage" name="message" rows="4" placeholder="Tulis pertanyaan atau masukan Anda..." required><?= esc(old('message', '')) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-send me-1"></i>Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
