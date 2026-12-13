<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url() ?>"><?= defined('SITE_NAME') ? SITE_NAME : 'Toko Buah CI' ?></a>
        <div class="navbar-nav ml-auto">
            <a class="nav-item nav-link" href="<?= site_url() ?>">Beranda</a>
            <a class="nav-item nav-link" href="<?= site_url('about') ?>">About</a>
            <a class="nav-item nav-link" href="<?= site_url('contact') ?>">Contact</a>
            <a class="nav-item nav-link btn btn-light text-primary btn-sm ml-2 px-3" href="<?= site_url('admin/login') ?>">Admin</a>
        </div>
    </div>
</nav>
<div class="container mt-5">
    <h2><?= $judul ?></h2>
    <p>Halaman ini diakses melalui custom route <code>/about</code> yang dipetakan ke <code>Welcome::about()</code>.</p>
</div>
</body>
</html>
