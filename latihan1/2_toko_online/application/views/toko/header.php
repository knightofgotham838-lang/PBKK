<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Online CI3</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="<?= site_url('toko') ?>">Toko Online CI3</a>
        <div class="ml-auto">
            <a href="<?= site_url('toko/keranjang') ?>" class="btn btn-light btn-sm mr-2">
                Keranjang (<?= $this->cart->total_items() ?>)
            </a>
            <a href="<?= site_url('admin/auth/login') ?>" class="btn btn-outline-light btn-sm">Admin</a>
        </div>
    </div>
</nav>
<div class="container">
