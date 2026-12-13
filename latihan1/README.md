# Latihan 1 — Dasar Framework CodeIgniter 3 (PBKK-2)

Proyek ini mencakup seluruh 7 topik **Latihan 1**:
1. Instalasi dan Konfigurasi CI
2. Fungsi Router dan Controller
3. Menggunakan Bootstrap untuk View Aplikasi pada CI
4. Menggunakan Template Bootstrap SBAdmin
5. Mengenal Model dan CRUD
6. Penanganan File Upload
7. Mengatur Akses User (Login & Session)

## Cara Menjalankan di XAMPP
1. Unduh **CodeIgniter 3** dari https://codeigniter.com/download dan ekstrak ke `C:\xampp\htdocs\tokobuah\`.
2. Salin seluruh isi folder `latihan1/` ini ke dalam `C:\xampp\htdocs\tokobuah\` (timpa file `application/config/autoload.php`, `database.php`, `routes.php`).
3. Buka `application/config/config.php`, ubah 2 baris berikut:
   ```php
   $config['base_url'] = 'http://localhost/tokobuah/';
   $config['index_page'] = '';
   ```
4. Buka `application/config/constants.php`, tambahkan di baris paling bawah:
   ```php
   define('SITE_NAME', 'Toko Buah CI');
   ```
5. Jalankan **Apache** dan **MySQL** di XAMPP, buka phpMyAdmin, buat database `db_tokobuah`, lalu impor `database/db_tokobuah.sql`.
6. Akses di browser:
   - Halaman Publik (Bootstrap): `http://localhost/tokobuah/` , `/about` , `/contact`
   - Halaman Login Admin (SB Admin): `http://localhost/tokobuah/admin/login`
   - Akun default: username `admin` | password `password`
