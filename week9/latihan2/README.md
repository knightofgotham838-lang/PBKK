# Latihan 2 — Proyek Aplikasi Web CodeIgniter 3 (PBKK-2)

Arsip ini berisi 2 proyek lengkap yang siap dipasang di atas **CodeIgniter 3**:
1. `1_siakad/` — **Sistem Informasi Akademik (SIAKAD)** (Login, Dashboard, CRUD Mahasiswa + Upload Foto, CRUD Mata Kuliah, KRS & Input Nilai).
2. `2_toko_online/` — **Toko Online** (Katalog Pelanggan, Keranjang Belanja `cart`, Checkout Transaksional, Dashboard Admin Produk & Manajemen Pesanan).

## Cara Instalasi (Berlaku untuk Kedua Proyek)
1. Ekstrak CodeIgniter 3 baru ke `C:\xampp\htdocs\siakad\` (atau `C:\xampp\htdocs\toko_online\`).
2. Salin isi folder proyek ke dalam folder `htdocs` masing-masing.
3. Ubah 2 baris di `application/config/config.php`:
   - `base_url`: `'http://localhost/siakad/'` atau `'http://localhost/toko_online/'`
   - `index_page`: `''`
4. Impor file SQL pada folder `database/` masing-masing melalui phpMyAdmin.
5. Login Admin default: username `admin` | password `password`.
