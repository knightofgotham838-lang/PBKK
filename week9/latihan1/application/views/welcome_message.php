<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul ?> - CodeIgniter 3</title>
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
    <div class="jumbotron">
        <h1 class="display-4">Selamat Datang di Latihan 1 CI3</h1>
        <p class="lead">Implementasi Routing, Controller, Bootstrap 4, Template SB Admin, CRUD, Upload File, dan Login.</p>
        <a class="btn btn-primary btn-lg" href="<?= site_url('admin/login') ?>">Masuk Dashboard Admin</a>
    </div>
</div>
</body>
</html>
