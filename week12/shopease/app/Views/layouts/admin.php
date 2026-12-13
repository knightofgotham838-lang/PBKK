<?php
$authUser = session()->get('user');
$role     = $authUser['role'] ?? 'operator';
$isAdmin  = $role === 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Panel Admin - ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f1f5f9; color: #1e293b; }
        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0f172a;
            color: #cbd5e1;
        }
        .admin-sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            padding: 0.6rem 0.9rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.25rem;
        }
        .admin-sidebar .nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        .admin-sidebar .nav-link.active {
            background: #0d6efd;
            color: #fff;
            font-weight: 600;
        }
        .sidebar-section-label {
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
            padding: 0.75rem 0.9rem 0.35rem;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="admin-sidebar d-flex flex-column p-3 flex-shrink-0">
            <a href="<?= base_url('admin') ?>" class="text-decoration-none text-white d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom border-secondary">
                <i class="bi bi-shield-lock-fill text-primary fs-4"></i>
                <div>
                    <div class="fw-bold lh-1">ShopEase Admin</div>
                    <small class="text-secondary" style="font-size: 0.72rem;">RBAC Protected Panel</small>
                </div>
            </a>

            <div class="sidebar-section-label">Operasional Toko</div>
            <nav class="nav flex-column">
                <a class="nav-link <?= ($active_admin ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin') ?>">
                    <span><i class="bi bi-speedometer2 me-2"></i>Dashboard</span>
                </a>
                <a class="nav-link <?= ($active_admin ?? '') === 'products' ? 'active' : '' ?>" href="<?= base_url('admin/products') ?>">
                    <span><i class="bi bi-box-seam me-2"></i>Produk (CRUD)</span>
                </a>
                <a class="nav-link <?= ($active_admin ?? '') === 'orders' ? 'active' : '' ?>" href="<?= base_url('admin/orders') ?>">
                    <span><i class="bi bi-receipt me-2"></i>Pesanan</span>
                </a>
                <a class="nav-link <?= ($active_admin ?? '') === 'shipments' ? 'active' : '' ?>" href="<?= base_url('admin/shipments') ?>">
                    <span><i class="bi bi-truck me-2"></i>Pengiriman</span>
                </a>
                <a class="nav-link <?= ($active_admin ?? '') === 'stock' ? 'active' : '' ?>" href="<?= base_url('admin/stock') ?>">
                    <span><i class="bi bi-boxes me-2"></i>Manajemen Stok</span>
                </a>
            </nav>

            <div class="sidebar-section-label mt-2">Khusus Administrator</div>
            <nav class="nav flex-column">
                <a class="nav-link <?= ($active_admin ?? '') === 'payments' ? 'active' : '' ?>" href="<?= base_url('admin/payments') ?>">
                    <span><i class="bi bi-credit-card-2-front me-2"></i>Verifikasi Bayar</span>
                    <?php if (! $isAdmin): ?>
                        <i class="bi bi-lock-fill text-warning small" title="Khusus Administrator (Ditolak AuthFilter)"></i>
                    <?php endif; ?>
                </a>
                <a class="nav-link <?= ($active_admin ?? '') === 'customers' ? 'active' : '' ?>" href="<?= base_url('admin/customers') ?>">
                    <span><i class="bi bi-people me-2"></i>Pelanggan</span>
                    <?php if (! $isAdmin): ?>
                        <i class="bi bi-lock-fill text-warning small" title="Khusus Administrator (Ditolak AuthFilter)"></i>
                    <?php endif; ?>
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top border-secondary">
                <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm w-100 mb-2">
                    <i class="bi bi-shop me-1"></i>Lihat Toko Publik
                </a>
                <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <!-- Topbar -->
            <header class="bg-white border-bottom px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-dark"><?= esc($title ?? 'Panel Admin') ?></span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end small">
                        <div class="fw-semibold text-dark"><?= esc($authUser['name'] ?? '') ?></div>
                        <div class="text-muted">@<?= esc($authUser['username'] ?? '') ?> &bull; <?= esc($authUser['email'] ?? '') ?></div>
                    </div>
                    <?php if ($isAdmin): ?>
                        <span class="badge bg-danger px-3 py-2"><i class="bi bi-shield-fill-check me-1"></i>Administrator</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-person-badge-fill me-1"></i>Operator Toko</span>
                    <?php endif; ?>
                </div>
            </header>

            <!-- Content -->
            <main class="p-4 flex-grow-1">
                <?php
                $flashTypes = [
                    'success' => ['class' => 'alert-success', 'icon' => 'bi-check-circle-fill'],
                    'error'   => ['class' => 'alert-danger',  'icon' => 'bi-exclamation-triangle-fill'],
                    'warning' => ['class' => 'alert-warning', 'icon' => 'bi-exclamation-circle-fill'],
                    'info'    => ['class' => 'alert-info',    'icon' => 'bi-info-circle-fill'],
                ];
                ?>
                <?php foreach ($flashTypes as $key => $meta): ?>
                    <?php if ($msg = session()->getFlashdata($key)): ?>
                        <div class="alert <?= $meta['class'] ?> alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                            <i class="bi <?= $meta['icon'] ?>"></i>
                            <div><?= esc($msg) ?></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
