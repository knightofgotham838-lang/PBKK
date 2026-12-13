<?php
$cart      = session()->get('cart') ?? [];
$cartCount = array_sum($cart);
$authUser  = session()->get('is_logged_in') ? session()->get('user') : null;
$userRole  = $authUser['role'] ?? null;
$searchVal = $search_query ?? (service('request')->getGet('q') ?? '');

$roleBadge = match ($userRole) {
    'admin'    => ['label' => 'Administrator', 'class' => 'bg-danger'],
    'operator' => ['label' => 'Operator Toko', 'class' => 'bg-warning text-dark'],
    'customer' => ['label' => 'Customer', 'class' => 'bg-secondary'],
    default    => null,
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase - Online Store') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 60%, #1e293b 100%);
            color: #ffffff;
            border-radius: 1rem;
        }
        .category-card, .product-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 1px solid #e2e8f0;
        }
        .category-card:hover, .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }
        .product-img {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Header & Navigasi -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand text-primary fs-4" href="<?= base_url('/') ?>">
                <i class="bi bi-bag-check-fill me-1"></i>ShopEase
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarShopEase" aria-controls="navbarShopEase" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarShopEase">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') === 'home' ? 'active fw-semibold text-primary' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') === 'catalog' ? 'active fw-semibold text-primary' : '' ?>" href="<?= base_url('catalog') ?>">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') === 'about' ? 'active fw-semibold text-primary' : '' ?>" href="<?= base_url('about') ?>">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') === 'contact' ? 'active fw-semibold text-primary' : '' ?>" href="<?= base_url('contact') ?>">Kontak</a>
                    </li>
                </ul>

                <!-- Form Pencarian -->
                <form class="d-flex me-lg-3 my-2 my-lg-0" role="search" action="<?= base_url('catalog') ?>" method="get">
                    <div class="input-group">
                        <input class="form-control" type="search" name="q" value="<?= esc($searchVal) ?>" placeholder="Cari produk..." aria-label="Cari produk">
                        <button class="btn btn-outline-primary" type="submit" aria-label="Cari">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <!-- Tombol Keranjang / Panel Admin & Akun -->
                <div class="d-flex align-items-center gap-2">
                    <?php if (in_array($userRole, ['admin', 'operator'], true)): ?>
                        <a href="<?= base_url('admin') ?>" class="btn btn-dark btn-sm">
                            <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('cart') ?>" class="btn <?= ($active_menu ?? '') === 'cart' ? 'btn-primary' : 'btn-outline-secondary' ?> position-relative" title="Keranjang Belanja">
                            <i class="bi bi-cart3"></i>
                            <?php if ($cartCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= esc($cartCount) ?>
                                    <span class="visually-hidden">item di keranjang</span>
                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($authUser): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                <span><?= esc($authUser['name']) ?></span>
                                <?php if ($roleBadge): ?>
                                    <span class="badge <?= $roleBadge['class'] ?>"><?= $roleBadge['label'] ?></span>
                                <?php endif; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li>
                                    <div class="dropdown-item-text small">
                                        <div class="fw-semibold text-dark">@<?= esc($authUser['username'] ?? '') ?></div>
                                        <div class="text-muted"><?= esc($authUser['email']) ?></div>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <?php if (in_array($userRole, ['admin', 'operator'], true)): ?>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('admin') ?>">
                                            <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('orders') ?>">
                                            <i class="bi bi-box-seam me-2"></i>Pesanan Saya
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('cart') ?>">
                                            <i class="bi bi-cart3 me-2"></i>Keranjang (<?= esc($cartCount) ?>)
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-primary">Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow-1 py-4">
        <?php
        $flashTypes = [
            'success' => ['class' => 'alert-success', 'icon' => 'bi-check-circle-fill'],
            'error'   => ['class' => 'alert-danger',  'icon' => 'bi-exclamation-triangle-fill'],
            'warning' => ['class' => 'alert-warning', 'icon' => 'bi-exclamation-circle-fill'],
            'info'    => ['class' => 'alert-info',    'icon' => 'bi-info-circle-fill'],
        ];
        ?>
        <div class="container">
            <?php foreach ($flashTypes as $key => $meta): ?>
                <?php if ($msg = session()->getFlashdata($key)): ?>
                    <div class="alert <?= $meta['class'] ?> alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                        <i class="bi <?= $meta['icon'] ?>"></i>
                        <div><?= esc($msg) ?></div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h5 class="fw-bold mb-3"><i class="bi bi-bag-check-fill text-primary me-2"></i>ShopEase</h5>
                    <p class="text-secondary mb-0">
                        Aplikasi toko online berbasis CodeIgniter 4 dengan Session-Based Authentication, RBAC 3 Role (Customer, Operator Toko, Administrator), dan proteksi aset privat.
                    </p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-semibold mb-3">Navigasi</h6>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2"><a href="<?= base_url('/') ?>" class="text-secondary text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="<?= base_url('catalog') ?>" class="text-secondary text-decoration-none">Katalog Produk</a></li>
                        <li class="mb-2"><a href="<?= base_url('orders') ?>" class="text-secondary text-decoration-none">Pesanan Saya</a></li>
                        <li class="mb-2"><a href="<?= base_url('admin') ?>" class="text-secondary text-decoration-none">Panel Admin / Operator</a></li>
                        <li><a href="<?= base_url('login') ?>" class="text-secondary text-decoration-none">Masuk / Login</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-semibold mb-3">Keamanan Autentikasi</h6>
                    <p class="text-secondary small mb-1"><i class="bi bi-key me-2"></i>Password hashing via <code>password_hash()</code></p>
                    <p class="text-secondary small mb-1"><i class="bi bi-arrow-repeat me-2"></i>Session ID regeneration saat login</p>
                    <p class="text-secondary small mb-0"><i class="bi bi-file-earmark-lock me-2"></i>Bukti transfer di <code>writable/uploads/payments/</code></p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center text-secondary small">
                &copy; <?= date('Y') ?> ShopEase Online Store. CodeIgniter 4 &amp; Bootstrap 5 — Session-Based Auth + RBAC.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
