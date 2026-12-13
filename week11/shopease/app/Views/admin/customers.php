<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white border rounded-4 p-4 shadow-sm">
    <div class="mb-3">
        <span class="badge bg-danger mb-1"><i class="bi bi-shield-lock-fill me-1"></i>Menu Khusus Administrator (filter: auth:admin)</span>
        <h1 class="h5 fw-bold mb-1">Pengelolaan Pelanggan &amp; Role Pengguna</h1>
        <p class="text-muted small mb-0">
            Hanya <strong>Administrator</strong> yang dapat melihat daftar akun, mengelola role RBAC, dan mengaktifkan/menonaktifkan akun. Seluruh password tersimpan dalam bentuk hash (<code>password_hash()</code>).
        </p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama &amp; Identitas</th>
                    <th>Password Hash (<code>password_hash()</code>)</th>
                    <th>Role RBAC</th>
                    <th>Status</th>
                    <th>Kelola</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <?php
                    $isSelf = ((int) $u['id'] === (int) ($user['id'] ?? 0));
                    $roleBadge = match ($u['role']) {
                        'admin'    => 'bg-danger',
                        'operator' => 'bg-warning text-dark',
                        default    => 'bg-secondary',
                    };
                    ?>
                    <tr>
                        <td>#<?= esc($u['id']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($u['name']) ?></div>
                            <small class="text-muted"><code>@<?= esc($u['username']) ?></code> &bull; <?= esc($u['email']) ?></small>
                        </td>
                        <td>
                            <code class="small text-muted"><?= esc(substr((string) $u['password_hash'], 0, 28)) ?>...</code>
                        </td>
                        <td>
                            <span class="badge <?= $roleBadge ?>"><?= esc(strtoupper($u['role'])) ?></span>
                        </td>
                        <td>
                            <?php if (! empty($u['is_active'])): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isSelf): ?>
                                <span class="text-muted small fst-italic">Akun aktif Anda</span>
                            <?php else: ?>
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <form action="<?= base_url('admin/customers/role/' . esc($u['id'])) ?>" method="post" class="d-flex gap-1">
                                        <?= csrf_field() ?>
                                        <select name="role" class="form-select form-select-sm" style="width: 115px;">
                                            <option value="customer" <?= $u['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                            <option value="operator" <?= $u['role'] === 'operator' ? 'selected' : '' ?>>Operator</option>
                                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Ubah</button>
                                    </form>
                                    <form action="<?= base_url('admin/customers/toggle/' . esc($u['id'])) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm <?= ! empty($u['is_active']) ? 'btn-outline-danger' : 'btn-outline-success' ?>">
                                            <?= ! empty($u['is_active']) ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
