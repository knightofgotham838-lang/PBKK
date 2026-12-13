<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIAKAD - CodeIgniter 3</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('dashboard') ?>">SIAKAD CI3</a>
        <div class="navbar-nav">
            <a class="nav-link" href="<?= site_url('dashboard') ?>">Dashboard</a>
            <a class="nav-link" href="<?= site_url('mahasiswa') ?>">Mahasiswa</a>
            <a class="nav-link" href="<?= site_url('matakuliah') ?>">Mata Kuliah</a>
        </div>
        <a class="btn btn-outline-light btn-sm ml-auto" href="<?= site_url('auth/logout') ?>">Logout</a>
    </div>
</nav>
<div class="container">
