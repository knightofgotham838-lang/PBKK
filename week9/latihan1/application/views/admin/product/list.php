<!DOCTYPE html>
<html lang="id">
<head><?php $this->load->view('admin/_partials/head'); ?></head>
<body id="page-top">
<div id="wrapper">
    <?php $this->load->view('admin/_partials/sidebar'); ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php $this->load->view('admin/_partials/navbar'); ?>
            <div class="container-fluid">
                <?php $this->load->view('admin/_partials/breadcrumb'); ?>
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                <?php endif; ?>
                <div class="card shadow mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Daftar Produk</h6>
                        <a href="<?= site_url('admin/products/add') ?>" class="btn btn-sm btn-primary">+ Tambah Produk</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Harga</th>
                                        <th>Deskripsi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td><img src="<?= base_url('upload/product/' . $p->image) ?>" width="64" alt=""></td>
                                        <td><?= htmlspecialchars($p->name) ?></td>
                                        <td>Rp <?= number_format($p->price, 0, ',', '.') ?></td>
                                        <td><?= htmlspecialchars($p->description) ?></td>
                                        <td>
                                            <a href="<?= site_url('admin/products/edit/' . $p->product_id) ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="<?= site_url('admin/products/delete/' . $p->product_id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php $this->load->view('admin/_partials/footer'); ?>
    </div>
</div>
<?php $this->load->view('admin/_partials/js'); ?>
</body>
</html>
