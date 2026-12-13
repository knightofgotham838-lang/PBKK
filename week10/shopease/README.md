# 🛍️ ShopEase — Online Store (CodeIgniter 4 - PBKK Week 10)

![CodeIgniter 4](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)

**ShopEase** adalah aplikasi toko online berbasis web yang dibangun menggunakan **CodeIgniter 4** dan **Bootstrap 5** untuk tugas/praktikum **PBKK Week 10**. Aplikasi ini menerapkan arsitektur **MVC (Model-View-Controller)** dengan sistem *templating layout*, katalog produk, pencarian & filter kategori, detail produk, autentikasi pengguna, keranjang belanja, checkout, hingga pelacakan pesanan berbasis session.

---

## ✨ Fitur Utama

- **Beranda (Landing Page)**: Hero banner, kategori pilihan, produk unggulan, ringkasan alur belanja, dan navigasi terpadu.
- **Katalog, Pencarian & Filter**: Pencarian produk berdasarkan kata kunci (`?q=`), filter kategori (`Elektronik`, `Fashion`, `Aksesoris`), serta pengurutan berdasarkan harga maupun nama.
- **Detail Produk**: Menampilkan deskripsi lengkap, status stok, rating, tabel spesifikasi utama, input jumlah pembelian, tombol **Tambah ke Keranjang** & **Beli Langsung**, serta rekomendasi produk lainnya.
- **Autentikasi (Masuk, Daftar & Keluar)**: Form login dengan tombol isi otomatis akun demo, registrasi akun baru, serta dropdown profil pengguna pada navbar.
- **Keranjang Belanja**: Badge jumlah item otomatis di navbar, ubah jumlah produk per baris, hapus item, kosongkan keranjang, serta ringkasan subtotal, ongkir, dan total bayar.
- **Checkout & Lacak Pesanan**: Form alamat pengiriman & pilihan metode pembayaran, pembuatan kode pesanan otomatis (`SE-YYYYMMDD-XXXXXX`), konfirmasi pembayaran, hingga pembaruan status ke **Dikirim** beserta nomor resi.
- **Tentang Kami & Kontak**: Halaman profil aplikasi dan halaman kontak dengan formulir kirim pesan aktif.

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 8.1+, CodeIgniter 4.7
- **Frontend**: HTML5, Bootstrap 5.3.3, Bootstrap Icons 1.11.3
- **Penyimpanan Data Sementara**: Repository terpusat (`App\Libraries\StoreData`) & PHP Session (`App\Libraries\SafeFileSessionHandler`) — langsung siap dijalankan tanpa perlu konfigurasi database terlebih dahulu.

---

## 📁 Struktur Proyek

```text
shopease/
├── app/
│   ├── Config/
│   │   ├── App.php                          # Konfigurasi baseURL & clean URL ($indexPage = '')
│   │   ├── Routes.php                       # Definisi seluruh route aplikasi
│   │   └── Session.php                      # Konfigurasi driver session (SafeFileSessionHandler)
│   ├── Controllers/
│   │   ├── HomeController.php               # Beranda, Tentang Kami, dan Kontak
│   │   ├── ProductController.php            # Katalog, Pencarian, Filter, dan Detail Produk
│   │   ├── CartController.php               # Keranjang, Checkout, Pesanan & Konfirmasi Pembayaran
│   │   └── AuthController.php               # Masuk, Daftar Akun, dan Keluar
│   ├── Libraries/
│   │   ├── StoreData.php                    # Data kategori, produk, filter, dan akun demo
│   │   └── SafeFileSessionHandler.php       # Handler session file kompatibel Windows/OneDrive
│   └── Views/
│       ├── layouts/
│       │   └── main.php                     # Master layout (Navbar, Search, Cart Badge, Flash Alert, Footer)
│       └── frontend/
│           ├── home.php                     # Halaman Beranda
│           ├── catalog.php                  # Halaman Katalog, Pencarian & Filter
│           ├── product_detail.php           # Halaman Detail Produk
│           ├── product_not_found.php        # Halaman 404 khusus produk tidak ditemukan
│           ├── login.php                    # Halaman Masuk
│           ├── register.php                 # Halaman Daftar Akun
│           ├── cart.php                     # Halaman Keranjang Belanja
│           ├── checkout.php                 # Halaman Checkout
│           ├── orders.php                   # Halaman Pesanan Saya & Pelacakan
│           ├── about.php                    # Halaman Tentang Kami
│           └── contact.php                  # Halaman Kontak & Form Pesan
├── screenshots/                             # Dokumentasi screenshot seluruh halaman aplikasi
├── public/                                  # Entry point aplikasi (index.php)
└── README.md
```

---

## 🗺️ Daftar Route Aplikasi

| Method | Endpoint | Controller & Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `HomeController::index` | Halaman Beranda |
| `GET` | `/catalog` | `ProductController::catalog` | Katalog produk (mendukung `?q=`, `?category=`, `?sort=`) |
| `GET` | `/product/{id}` | `ProductController::detail/$1` | Halaman Detail Produk |
| `GET` | `/cart` | `CartController::index` | Halaman Keranjang Belanja |
| `POST` | `/cart/add` | `CartController::add` | Tambah produk ke keranjang / Beli Langsung |
| `POST` | `/cart/update` | `CartController::update` | Ubah jumlah item di keranjang |
| `POST` | `/cart/remove/{id}` | `CartController::remove/$1` | Hapus 1 produk dari keranjang |
| `POST` | `/cart/clear` | `CartController::clear` | Kosongkan seluruh isi keranjang |
| `GET` | `/checkout` | `CartController::checkout` | Halaman form Checkout |
| `POST` | `/checkout` | `CartController::processCheckout` | Proses pembuatan pesanan baru |
| `GET` | `/orders` | `CartController::orders` | Daftar pesanan & pelacakan resi |
| `POST` | `/orders/confirm/{code}` | `CartController::confirmPayment/$1` | Konfirmasi pembayaran & generate nomor resi |
| `GET` | `/login` | `AuthController::login` | Halaman Masuk |
| `POST` | `/login` | `AuthController::attemptLogin` | Proses login pengguna |
| `GET` | `/register` | `AuthController::register` | Halaman Daftar Akun |
| `POST` | `/register` | `AuthController::attemptRegister` | Proses pendaftaran akun baru |
| `GET/POST` | `/logout` | `AuthController::logout` | Keluar dari akun |
| `GET` | `/about` | `HomeController::about` | Halaman Tentang Kami |
| `GET` | `/contact` | `HomeController::contact` | Halaman Kontak |
| `POST` | `/contact` | `HomeController::sendContact` | Kirim pesan melalui form kontak |

---

## 🖼️ Tampilan & Penjelasan Setiap Halaman

### 1. Halaman Beranda (`/`)
Halaman utama menampilkan **Hero Banner** dengan ajakan belanja dan pintasan lacak pesanan, bagian **Kategori Pilihan** (Elektronik, Fashion, Aksesoris), daftar **Produk Unggulan** yang dilengkapi tombol *Detail Produk* serta *Tambah Keranjang*, ringkasan **Alur Belanja**, serta navbar pencarian dan footer informasi toko.

![Halaman Beranda ShopEase](screenshots/01-beranda.png)

---

### 2. Halaman Katalog Produk (`/catalog`)
Menampilkan seluruh koleksi produk (8 produk dari 3 kategori) lengkap dengan informasi kategori, stok, harga, rating, pilihan filter kategori berbentuk *pill*, pencarian di dalam katalog, serta dropdown pengurutan (Default, Harga Termurah, Harga Termahal, Nama A–Z).

![Halaman Katalog Produk](screenshots/02-katalog.png)

---

### 3. Fitur Pencarian Produk (`/catalog?q=Watch`)
Pengguna dapat mencari produk langsung dari kolom **Cari produk...** di navbar maupun di halaman katalog. Hasil pencarian menampilkan produk yang cocok beserta kata kunci yang tetap tersimpan di input pencarian dan tombol **Reset Filter** untuk kembali ke daftar lengkap.

![Fitur Pencarian Produk](screenshots/03-pencarian.png)

---

### 4. Fitur Filter Kategori (`/catalog?category=elektronik`)
Mengklik salah satu kategori di beranda atau tombol filter di katalog akan menyaring produk sesuai kategori yang dipilih (contohnya kategori **Elektronik** menampilkan 3 produk terkait) dengan status tombol filter aktif.

![Filter Kategori Elektronik](screenshots/04-filter-kategori.png)

---

### 5. Halaman Detail Produk (`/product/1`)
Menampilkan navigasi *breadcrumb*, gambar produk berukuran besar, badge kategori, informasi ketersediaan stok, rating, harga, deskripsi lengkap, tabel **Spesifikasi Utama**, input jumlah unit (dibatasi sesuai stok), tombol **Tambah ke Keranjang** & **Beli Langsung**, serta rekomendasi **Produk Lainnya untuk Anda**. Jika ID produk tidak ditemukan, aplikasi menampilkan halaman 404 khusus produk.

![Halaman Detail Produk](screenshots/05-detail-produk.png)

---

### 6. Halaman Masuk / Login (`/login`)
Menyediakan form autentikasi email dan kata sandi. Untuk memudahkan pengujian, tersedia kotak **Akun Demo** dengan tombol **Isi** satu klik yang otomatis mengisi kredensial pelanggan maupun admin ke dalam form.

![Halaman Masuk](screenshots/06-masuk.png)

---

### 7. Halaman Daftar Akun (`/register`)
Memungkinkan pengunjung membuat akun baru dengan validasi nama lengkap, format email, panjang kata sandi minimal 6 karakter, dan kecocokan konfirmasi kata sandi. Setelah berhasil mendaftar, pengguna langsung masuk otomatis ke akun barunya.

![Halaman Daftar Akun](screenshots/07-daftar.png)

---

### 8. Halaman Keranjang Belanja (`/cart`)
Menampilkan seluruh item yang ditambahkan ke keranjang lengkap dengan gambar thumbnail, harga satuan, kontrol ubah jumlah item, subtotal per produk, tombol hapus item, tombol kosongkan keranjang, serta panel **Ringkasan Belanja** (subtotal, estimasi ongkir, total bayar, dan tombol **Lanjut ke Checkout**). Badge merah pada ikon keranjang di navbar otomatis memperbarui total kuantitas item.

![Halaman Keranjang Belanja](screenshots/08-keranjang.png)

---

### 9. Halaman Checkout (`/checkout`)
Menyediakan form **Informasi Pengiriman & Pembayaran** (nama penerima terisi otomatis saat login, nomor telepon/WhatsApp, alamat lengkap, pilihan metode pengiriman, dan metode pembayaran) berdampingan dengan panel **Ringkasan Pesanan** sebelum pengguna menekan tombol **Buat Pesanan**.

![Halaman Checkout](screenshots/09-checkout.png)

---

### 10. Halaman Pesanan Saya & Pelacakan (`/orders`)
Menampilkan daftar pesanan yang telah dibuat lengkap dengan kode pesanan unik (`SE-YYYYMMDD-XXXXXX`), waktu pemesanan, rincian item, alamat pengiriman, serta status pesanan. Pengguna dapat menekan **Konfirmasi Pembayaran** sehingga status berubah menjadi **Dikirim** disertai nomor resi pengiriman otomatis (`Resi: JNE...`).

![Halaman Pesanan Saya dan Pelacakan](screenshots/10-pesanan.png)

---

### 11. Halaman Tentang Kami (`/about`)
Menjelaskan profil singkat aplikasi **ShopEase** sebagai toko online berbasis CodeIgniter 4 beserta tombol kembali ke beranda.

![Halaman Tentang Kami](screenshots/11-tentang-kami.png)

---

### 12. Halaman Kontak (`/contact`)
Menampilkan informasi layanan pelanggan (email, telepon, dan alamat kantor) serta formulir **Kirim Pesan** yang sudah tervalidasi dan menampilkan notifikasi konfirmasi ketika pesan dikirim.

![Halaman Kontak](screenshots/12-kontak.png)

---

## 🔑 Akun Demo

Gunakan salah satu akun berikut pada halaman `/login` (atau klik tombol **Isi** otomatis di halaman login):

| Peran | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Pelanggan Demo** | `user@shopease.test` | `password123` |
| **Admin ShopEase** | `admin@shopease.test` | `admin123` |

---

## 🚀 Cara Menjalankan Proyek

### Prasyarat
- **PHP 8.1** atau lebih baru (disarankan PHP 8.2 / 8.4 dengan ekstensi `intl` dan `mbstring` aktif)
- Browser modern (Chrome, Edge, Firefox)

### Langkah-langkah
1. **Clone repository** ini atau masuk ke folder proyek `shopease`:
   ```bash
   git clone <url-repository-github-anda>
   cd shopease
   ```
2. **Jalankan server pengembangan CodeIgniter 4**:
   ```bash
   php spark serve
   ```
3. **Buka aplikasi di browser**:
   ```text
   http://localhost:8080
   ```

---

## 📝 Catatan Teknis

- **Tanpa Setup Database**: Data kategori dan produk dimuat dari `app/Libraries/StoreData.php`, sedangkan data login, keranjang, dan riwayat pesanan disimpan di session PHP sehingga aplikasi langsung siap dijalankan di lingkungan lokal mana pun. Struktur ini dirancang agar mudah diganti ke `CategoryModel` dan `ProductModel` berbasis MySQL pada pengembangan tahap berikutnya.
- **Kompatibilitas Windows / OneDrive**: Driver session menggunakan `App\Libraries\SafeFileSessionHandler` yang memanfaatkan helper `is_really_writable()` agar tidak terjadi error `SessionException` saat proyek disimpan di dalam direktori OneDrive Windows.
