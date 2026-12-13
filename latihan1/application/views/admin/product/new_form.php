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
                <div class="card shadow mb-4">
                    <div class="card-header"><a href="<?= site_url('admin/products') ?>">&larr; Kembali</a></div>
                    <div class="card-body">
                        <form action="<?= site_url('admin/products/add') ?>" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Nama Produk*</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Harga*</label>
                                <input type="number" name="price" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Foto Produk</label>
                                <input type="file" name="image" class="form-control-file">
                            </div>
                            <div class="form-group">
                                <label>Deskripsi*</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </form>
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
