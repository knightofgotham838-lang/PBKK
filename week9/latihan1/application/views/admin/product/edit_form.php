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
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $product->product_id ?>">
                            <input type="hidden" name="old_image" value="<?= $product->image ?>">
                            <div class="form-group">
                                <label>Nama Produk*</label>
                                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product->name) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Harga*</label>
                                <input type="number" name="price" class="form-control" value="<?= $product->price ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Foto Produk (kosongkan jika tidak diganti)</label>
                                <input type="file" name="image" class="form-control-file">
                            </div>
                            <div class="form-group">
                                <label>Deskripsi*</label>
                                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($product->description) ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">Update</button>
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
