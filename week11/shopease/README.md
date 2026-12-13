# 🔐 Autentikasi & Otorisasi (RBAC) — ShopEase CodeIgniter 4

![CodeIgniter 4](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![Auth](https://img.shields.io/badge/Auth-Session--Based%20%2B%20RBAC-198754)

Dokumentasi ini berfokus khusus pada implementasi **Session-Based Authentication (autentikasi berbasis session) secara manual** di **CodeIgniter 4** yang dipadukan dengan **RBAC (Role-Based Access Control)** 3 level hak akses serta **Proteksi Aset Privat** di sisi server.

---

## 🛡️ Ringkasan Mekanisme Autentikasi

1. **Login Berbasis Session (Bukan JWT / OAuth)**
   - Mendukung autentikasi menggunakan **Email atau Username** + **Kata Sandi** (`AuthController::attemptLogin`).
   - Seluruh kata sandi disimpan dalam bentuk hash menggunakan fungsi bawaan PHP `password_hash($password, PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`. Tidak ada password plaintext yang disimpan di penyimpanan pengguna (`writable/data/users.json`).
   - Saat login berhasil, status login (`is_logged_in`) dan identitas pengguna disimpan di **session server** (`SafeFileSessionHandler` dengan cookie `HttpOnly` & `SameSite=Lax`), serta **Session ID langsung diregenerasi** via `session()->regenerate(true)` untuk mencegah serangan **Session Fixation**.
   - Saat logout (`POST /logout`), seluruh data autentikasi di session server dihapus dan Session ID diregenerasi ulang. Seluruh form autentikasi juga dilindungi filter **CSRF** global.

2. **Otorisasi Per Role di Sisi Server (`AuthFilter`)**
   - Setiap rute terproteksi dijaga oleh filter buatan sendiri `App\Filters\AuthFilter` (alias `auth` pada `app/Config/Filters.php`).
   - Pengunjung yang belum login (**Guest**) otomatis diarahkan ke `/login` dengan pesan peringatan.
   - Pengguna yang sudah login tetapi mengakses endpoint di luar hak akses role-nya otomatis ditolak di sisi server dengan respons **HTTP 403 Forbidden**:
     - **Customer (`customer`)**: hanya dapat mengakses fitur belanja (`/cart`), `/checkout`, serta daftar pesanan miliknya sendiri (`/orders`). Akses ke `/admin/*` ditolak (403).
     - **Operator Toko (`operator`)**: dapat mengakses panel `/admin` (Dashboard, Pesanan, Pengiriman, Manajemen Stok), tetapi otomatis ditolak oleh `AuthFilter` (403) saat mencoba membuka menu khusus Administrator (`/admin/payments` dan `/admin/customers`).
     - **Administrator (`admin`)**: memiliki akses penuh ke seluruh fitur `/admin`, termasuk **Verifikasi Pembayaran** (`/admin/payments`) dan **Pengelolaan Pelanggan & Role** (`/admin/customers`).

3. **Proteksi Aset Privat (`writable/uploads/payments`)**
   - File bukti transfer disimpan di luar folder `public/` — tepatnya di `writable/uploads/payments/` (dilengkapi `.htaccess` `Deny from all`), sehingga **tidak dapat diakses langsung melalui URL publik**.
   - File hanya disajikan melalui controller khusus `PaymentProofController::show($orderCode)` pada endpoint `GET /payments/proof/{orderCode}` yang memvalidasi session di sisi server: hanya **pemilik pesanan** (`user_id` cocok), **Operator Toko**, atau **Administrator** yang diizinkan melihat file tersebut. Pelanggan lain otomatis ditolak dengan **HTTP 403 Forbidden**.

---

## 🔑 Matriks Hak Akses (RBAC) & Route Autentikasi

| Endpoint | Filter Server | Guest | Customer | Operator Toko | Administrator |
| :--- | :--- | :---: | :---: | :---: | :---: |
| `GET/POST /login`, `/register`, `/logout` | *(Publik + CSRF)* | ✅ | ✅ | ✅ | ✅ |
| `/cart`, `/checkout`, `/orders`, `/orders/upload-proof/{code}` | `auth:customer` | ❌ *(Redirect `/login`)* | ✅ *(Milik sendiri)* | ❌ *(403)* | ❌ *(403)* |
| `GET /payments/proof/{code}` | `auth` + validasi pemilik/role | ❌ *(Redirect `/login`)* | ✅ *(Hanya pesanan sendiri)* / ❌ *(403 milik orang lain)* | ✅ | ✅ |
| `/admin`, `/admin/orders`, `/admin/shipments`, `/admin/stock` | `auth:operator,admin` | ❌ *(Redirect `/login`)* | ❌ *(403)* | ✅ | ✅ |
| `/admin/payments`, `/admin/customers` | `auth:admin` | ❌ *(Redirect `/login`)* | ❌ *(403)* | ❌ *(403)* | ✅ |

---

## 📁 File Inti Autentikasi & Otorisasi

```text
shopease/
├── app/
│   ├── Config/
│   │   ├── Filters.php                       # Registrasi alias 'auth' => AuthFilter & aktivasi CSRF global
│   │   ├── Routes.php                        # Pembagian group route berdasarkan filter role RBAC
│   │   └── Session.php                       # Konfigurasi session server (SafeFileSessionHandler)
│   ├── Filters/
│   │   └── AuthFilter.php                    # Filter server-side pengecekan session, status aktif, & role RBAC
│   ├── Controllers/
│   │   ├── AuthController.php                # Login (email/username), password_verify, session regenerate, register, logout
│   │   ├── PaymentProofController.php        # Proteksi & penyajian file privat dari writable/uploads/payments/
│   │   ├── CartController.php                # Isolasi pesanan & upload bukti transfer khusus pemilik pesanan
│   │   └── AdminController.php               # Endpoint panel Operator Toko & menu khusus Administrator
│   ├── Libraries/
│   │   ├── AppStorage.php                    # Penyimpanan user (password_hash), order, & seed bukti transfer privat
│   │   └── SafeFileSessionHandler.php        # Driver file session server kompatibel Windows/OneDrive
│   └── Views/
│       ├── frontend/login.php                # Halaman Login (Email/Username + Password + Akun Demo 3 Role)
│       ├── frontend/register.php             # Halaman Registrasi Customer
│       ├── frontend/orders.php               # Pesanan Saya + info Session Regeneration & akses bukti transfer privat
│       ├── admin/dashboard.php               # Dashboard Admin/Operator + Matriks Hak Akses RBAC
│       ├── admin/payments.php                # Verifikasi Pembayaran (Khusus Administrator)
│       ├── admin/customers.php               # Pengelolaan Pelanggan, Role & preview password_hash() (Khusus Administrator)
│       └── errors/forbidden.php              # Halaman HTTP 403 Forbidden untuk penolakan AuthFilter & Aset Privat
└── writable/
    ├── data/users.json                       # Data akun dengan hash kata sandi (password_hash)
    └── uploads/payments/                     # Penyimpanan bukti transfer privat di luar folder public/
```

---

## 👥 Akun Demo (3 Level Hak Akses)

Seluruh kata sandi berikut tersimpan di server dalam bentuk hash (`password_hash()`) dan dapat diuji menggunakan **username** maupun **email** di `/login`:

| Level Role | Nama | Username | Email | Kata Sandi |
| :--- | :--- | :--- | :--- | :--- |
| **Customer** | Budi Santoso | `customer` | `user@shopease.test` | `password123` |
| **Customer** | Siti Rahma | `siti` | `siti@shopease.test` | `siti123` |
| **Operator Toko** | Raka Pratama | `operator` | `operator@shopease.test` | `operator123` |
| **Administrator** | Admin ShopEase | `admin` | `admin@shopease.test` | `admin123` |

---

## 🖼️ Screenshot Dokumentasi Autentikasi, RBAC & Proteksi Aset Privat

### 1. Halaman Login Berbasis Session (`/login`)
Menampilkan form autentikasi **Email atau Username** + **Kata Sandi**, indikator mekanisme keamanan (`password_hash()`, `Session Regeneration`, `AuthFilter RBAC`), serta tombol isi otomatis untuk menguji ketiga level role.

![Halaman Login ShopEase](screenshots/auth-01-login.png)

---

### 2. Proteksi Guest — Redirect Otomatis oleh `AuthFilter`
Ketika pengunjung yang belum login mencoba membuka halaman terproteksi (`/admin`, `/orders`, atau `/payments/proof/...`), `AuthFilter` memblokir permintaan di sisi server dan mengarahkan ke `/login` disertai pesan peringatan.

![Redirect Guest ke Halaman Login](screenshots/auth-02-guest-redirect.png)

---

### 3. Halaman Registrasi Akun Customer (`/register`)
Pendaftaran akun baru menerima nama lengkap, username unik, email, dan kata sandi (minimal 6 karakter). Role otomatis ditetapkan sebagai `customer`, kata sandi di-hash menggunakan `password_hash()`, dan Session ID langsung diregenerasi.

![Halaman Registrasi Customer](screenshots/auth-03-register.png)

---

### 4. Login Berhasil sebagai Customer & Regenerasi Session ID (`/orders`)
Setelah Customer (`@customer`) berhasil login, server langsung menjalankan `session()->regenerate(true)` (terlihat perubahan prefix **ID Lama → ID Baru** untuk mencegah *Session Fixation*). Halaman `/orders` hanya menampilkan pesanan milik pelanggan yang sedang login (`SE-20261213-A101`).

![Session Aktif dan Pesanan Milik Customer](screenshots/auth-04-customer-orders.png)

---

### 5. Otorisasi RBAC — Customer Ditolak Mengakses `/admin` (HTTP 403)
Saat akun dengan role **Customer** mencoba mengakses panel `/admin`, `AuthFilter` otomatis menolak permintaan di sisi server dan mengembalikan halaman **HTTP 403 Forbidden**.

![Customer Ditolak AuthFilter di /admin](screenshots/auth-05-customer-admin-403.png)

---

### 6. Proteksi Aset Privat — Pemilik Pesanan Mengakses Bukti Transfer (`/payments/proof/SE-20261213-A101`)
File bukti transfer disimpan di `writable/uploads/payments/` (di luar folder `public/`). Saat **Budi Santoso** (pemilik pesanan `SE-20261213-A101`) membuka endpoint `/payments/proof/SE-20261213-A101`, server memvalidasi kepemilikan pesanan dan menyajikan gambar bukti transfer dengan aman.

![Bukti Transfer Privat Diakses Pemilik Pesanan](screenshots/auth-06-private-proof-owner.png)

---

### 7. Proteksi Aset Privat — Customer Ditolak Mengakses Bukti Transfer Orang Lain (HTTP 403)
Saat **Budi Santoso** mencoba mengakses bukti transfer milik **Siti Rahma** (`/payments/proof/SE-20261213-B202`), `PaymentProofController` menolak akses di sisi server dengan **HTTP 403 Forbidden**.

![Proteksi Aset Privat Menolak Pelanggan Lain](screenshots/auth-07-private-proof-403.png)

---

### 8. Login sebagai Operator Toko — Akses Terbatas Panel `/admin`
Akun dengan role **Operator Toko** (`@operator`) dapat masuk ke `/admin` (Dashboard, Pesanan, Pengiriman, Manajemen Stok) dengan Session ID yang telah diregenerasi. Menu khusus Administrator (**Verifikasi Bayar** dan **Pelanggan**) ditandai terkunci serta diblokir oleh `AuthFilter`.

![Dashboard Operator Toko dengan Matriks Hak Akses](screenshots/auth-08-operator-dashboard.png)

---

### 9. Otorisasi RBAC — Operator Toko Ditolak di Menu Khusus Admin (HTTP 403)
Ketika **Operator Toko** mencoba membuka menu khusus Administrator (`/admin/payments` atau `/admin/customers`), `AuthFilter` (`filter: auth:admin`) langsung memblokir permintaan di sisi server dengan **HTTP 403 Forbidden**.

![Operator Toko Ditolak AuthFilter di /admin/payments](screenshots/auth-09-operator-admin-menu-403.png)

---

### 10. Login sebagai Administrator — Verifikasi Pembayaran (`/admin/payments`)
Akun **Administrator** (`@admin`) memiliki akses penuh ke seluruh fitur `/admin`, termasuk membuka bukti transfer privat dari `writable/uploads/payments/` serta memverifikasi atau menolak pembayaran pelanggan.

![Verifikasi Pembayaran Khusus Administrator](screenshots/auth-10-admin-payments.png)

---

### 11. Login sebagai Administrator — Pengelolaan Pelanggan & Verifikasi `password_hash()` (`/admin/customers`)
Administrator dapat melihat daftar akun terdaftar, mengubah role RBAC (`customer` / `operator` / `admin`), serta mengaktifkan atau menonaktifkan akun. Pada tabel terlihat seluruh kata sandi tersimpan aman dalam format hash `$2y$12$...` hasil `password_hash()`.

![Pengelolaan Pelanggan dan Password Hash Khusus Administrator](screenshots/auth-11-admin-customers.png)

---

## 🚀 Cara Menjalankan & Menguji Autentikasi

1. Masuk ke direktori proyek:
   ```bash
   cd shopease
   ```
2. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
3. Buka `http://localhost:8080/login` di browser, lalu uji skenario berikut:
   - **Uji Guest**: Buka `/admin` atau `/orders` tanpa login → otomatis redirect ke `/login`.
   - **Uji Customer**: Login dengan `customer` / `password123` → cek regenerasi Session ID di `/orders`, buka `/payments/proof/SE-20261213-A101` (berhasil), coba `/payments/proof/SE-20261213-B202` (403), dan coba `/admin` (403).
   - **Uji Operator Toko**: Login dengan `operator` / `operator123` → akses `/admin`, `/admin/orders`, `/admin/shipments`, `/admin/stock` (berhasil), coba `/admin/payments` dan `/admin/customers` (403).
   - **Uji Administrator**: Login dengan `admin` / `admin123` → akses penuh seluruh menu `/admin`, termasuk `/admin/payments` dan `/admin/customers`.
