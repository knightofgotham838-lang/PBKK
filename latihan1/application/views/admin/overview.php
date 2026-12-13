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
                <h1 class="h3 mb-4 text-gray-800">Dashboard Overview</h1>
                <div class="row">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Produk</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_products ?></div>
                            </div>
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
