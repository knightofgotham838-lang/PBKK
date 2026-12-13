# 📦 CRUD Produk — ShopEase CodeIgniter 4

![CodeIgniter 4](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?logo=codeigniter&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![CRUD](https://img.shields.io/badge/Feature-CRUD%20Produk%20MVC-0D6EFD)

Dokumentasi ini berfokus pada implementasi **CRUD (Create, Read, Update, Delete) Produk** di **CodeIgniter 4** dengan pola **MVC (Model–View–Controller)**, validasi input server-side, pengelolaan gambar produk, serta sinkronisasi langsung ke halaman Katalog publik ShopEase.

---

## ⚙️ Ringkasan Implementasi CRUD

1. **Model Persisten (`App\Models\ProductModel`)**
   - Mengelola seluruh operasi data produk melalui metode `findAll()`, `find($id)`, `insert($data)`, `update($id, $data)`, `updateStock($id, $stock)`, `delete($id)`, dan `filter($query, $category, $sort)`.
   - Menyimpan data produk secara persisten di `writable/data/products.json` dengan *auto-seeding* 8 produk awal, sehingga fitur CRUD langsung berjalan tanpa konfigurasi database eksternal.
   - Terhubung ke `StoreData`, sehingga setiap perubahan produk (tambah, ubah, hapus, maupun update stok) otomatis tersinkronisasi ke Beranda (`/`), Katalog (`/catalog`), dan halaman Detail Produk publik (`/product/{id}`).

2. **Controller & Validasi Server-Side (`App\Controllers\AdminProductController`)**
   - Menangani seluruh siklus CRUD (`index`, `show`, `create`, `store`, `edit`, `update`, `delete`).
   - Seluruh input Create dan Update divalidasi di sisi server menggunakan `$this->validate()` bawaan CodeIgniter 4:
     - `name`: wajib, 3–120 karakter
     - `category_slug`: wajib, harus termasuk kategori valid (`elektronik`, `fashion`, `aksesoris`)
     - `price`: wajib, bilangan bulat Rp 1.000 – Rp 100.000.000
     - `stock`: wajib, bilangan bulat 0 – 9.999
     - `rating`: opsional, angka desimal 1.0 – 5.0
     - `description`: wajib, 10–260 karakter
   - Jika validasi gagal, sistem mengembalikan input sebelumnya via `old()` beserta pesan error per-field.
   - Mendukung **unggah gambar lokal** (`JPG/PNG/WEBP`, maks 2 MB ke `public/uploads/products/`), **URL gambar**, atau **placeholder otomatis** berbasis kategori apabila dikosongkan. File upload lokal otomatis dibersihkan saat gambar diganti atau produk dihapus.
   - Seluruh aksi mutasi (`store`, `update`, `delete`) menggunakan metode `POST` dengan proteksi token **CSRF** (`csrf_field()`).

3. **Antarmuka CRUD (`app/Views/admin/products/`)**
   - **Read (List)**: Tabel produk dengan 4 kartu KPI ringkasan (Total Produk, Produk Unggulan, Stok Menipis, Total Unit Stok), pencarian, filter kategori, pengurutan, dan tombol aksi Detail/Edit/Hapus.
   - **Read (Detail)**: Tampilan detail lengkap produk, spesifikasi utama, metadata penyimpanan (`writable/data/products.json` + timestamp), dan tautan ke halaman Storefront.
   - **Create & Update**: Form dua kolom dengan dukungan spesifikasi (`Label: Nilai` per baris), toggle Produk Unggulan, preview gambar eksisting, serta indikator error validasi.
   - **Delete**: Modal konfirmasi Bootstrap 5 yang menampilkan nama & ID produk sebelum penghapusan permanen.

---

## 🧭 Daftar Route CRUD Produk

| Operasi CRUD | Method & Endpoint | Handler | Keterangan |
| :--- | :--- | :--- | :--- |
| **Read (List)** | `GET /admin/products` | `AdminProductController::index` | Daftar seluruh produk + pencarian, filter kategori, dan pengurutan |
| **Read (Detail)** | `GET /admin/products/show/{id}` | `AdminProductController::show/$1` | Menampilkan detail lengkap satu produk beserta spesifikasinya |
| **Create (Form)** | `GET /admin/products/create` | `AdminProductController::create` | Menampilkan form tambah produk baru |
| **Create (Store)** | `POST /admin/products/store` | `AdminProductController::store` | Validasi input CI4 & menyimpan produk baru ke `ProductModel` |
| **Update (Form)** | `GET /admin/products/edit/{id}` | `AdminProductController::edit/$1` | Menampilkan form ubah produk yang terisi data eksisting |
| **Update (Save)** | `POST /admin/products/update/{id}` | `AdminProductController::update/$1` | Validasi input CI4 & memperbarui data produk berdasarkan ID |
| **Delete** | `POST /admin/products/delete/{id}` | `AdminProductController::delete/$1` | Menghapus produk secara permanen (dengan konfirmasi modal + CSRF) |

---

## 📁 File Inti CRUD Produk

```text
shopease/
├── app/
│   ├── Config/
│   │   └── Routes.php                        # Definisi seluruh route CRUD /admin/products*
│   ├── Models/
│   │   └── ProductModel.php                  # Model CRUD (findAll, find, insert, update, delete, filter)
│   ├── Controllers/
│   │   └── AdminProductController.php        # Controller CRUD Produk + validasi CI4 & upload gambar
│   ├── Libraries/
│   │   └── StoreData.php                     # Delegasi data produk storefront ke ProductModel
│   └── Views/
│       └── admin/products/
│           ├── index.php                     # READ: Daftar produk, KPI, filter, pencarian & modal Delete
│           ├── create.php                    # CREATE: Form tambah produk baru + validasi input
│           ├── edit.php                      # UPDATE: Form ubah produk + preview gambar saat ini
│           └── show.php                      # READ (Detail): Detail lengkap produk & spesifikasi
├── public/
│   └── uploads/products/                     # Direktori penyimpanan gambar produk hasil unggah lokal
└── writable/
    └── data/products.json                    # Penyimpanan persisten data produk (auto-seed 8 produk awal)
```

---

## 🖼️ Screenshot Dokumentasi CRUD Produk

### 1. READ — Halaman Daftar Produk (`/admin/products`)
Menampilkan 4 kartu ringkasan statistik (Total Produk, Produk Unggulan, Stok Menipis, Total Unit Stok), bilah pencarian, filter kategori, pengurutan, serta tabel seluruh produk dengan tombol aksi **Detail**, **Edit**, dan **Hapus**.

![Daftar Produk CRUD di Panel Admin](screenshots/crud-01-read-list.png)

---

### 2. CREATE — Validasi Server-Side CodeIgniter 4 (`/admin/products/create`)
Saat form dikirim dengan input yang tidak memenuhi aturan (nama terlalu pendek `AB`, harga di bawah Rp 1.000, dan deskripsi singkat kurang dari 10 karakter), `AdminProductController::store()` menolak penyimpanan, menampilkan pesan validasi per-field, serta mempertahankan input sebelumnya via `old()`.

![Validasi Input Server-Side pada Form Create Produk](screenshots/crud-02-create-validation.png)

---

### 3. CREATE — Form Tambah Produk Terisi Lengkap (`/admin/products/create`)
Pengisian form produk baru **Bluetooth Speaker Portable** (Kategori Elektronik, Harga Rp 325.000, Stok 14, Rating 4.9, deskripsi, spesifikasi `Label: Nilai`, serta status Produk Unggulan aktif).

![Form Tambah Produk Baru Terisi Lengkap](screenshots/crud-03-create-form.png)

---

### 4. CREATE — Produk Baru Berhasil Disimpan (`/admin/products`)
Setelah disubmit, sistem mengalihkan ke `/admin/products` disertai notifikasi flash sukses. Total produk bertambah menjadi **9**, total unit stok menjadi **144**, dan **#9 Bluetooth Speaker Portable** langsung tampil di baris teratas beserta gambar placeholder otomatis.

![Produk Baru Berhasil Ditambahkan ke Daftar](screenshots/crud-04-create-success.png)

---

### 5. READ (Detail) — Halaman Detail Produk (`/admin/products/show/9`)
Menampilkan rincian lengkap produk `#9`, termasuk gambar, kategori, status unggulan, stok, rating, deskripsi lengkap, tabel spesifikasi utama, metadata penyimpanan (`writable/data/products.json`, timestamp dibuat/diperbarui), serta tautan langsung ke halaman Storefront publik.

![Halaman Detail Produk CRUD](screenshots/crud-05-read-detail.png)

---

### 6. UPDATE — Form Edit Produk (`/admin/products/edit/9`)
Halaman ubah produk menampilkan data eksisting dan preview gambar saat ini. Pada pengujian ini, produk `#9` diperbarui menjadi **Bluetooth Speaker Pro IPX7** dengan harga **Rp 375.000** dan stok **25 unit**.

![Form Edit Produk CRUD](screenshots/crud-06-update-edit.png)

---

### 7. UPDATE — Perubahan Berhasil Disimpan (`/admin/products`)
Setelah klik **Simpan Perubahan**, flash message konfirmasi muncul dan baris produk `#9` langsung terbarui menjadi **Bluetooth Speaker Pro IPX7**, harga **Rp 375.000**, stok **25 unit**, serta Total Unit Stok meningkat menjadi **155**.

![Daftar Produk Setelah Berhasil Diperbarui](screenshots/crud-07-update-success.png)

---

### 8. Sinkronisasi Real-Time ke Katalog Publik (`/catalog?q=Bluetooth+Speaker`)
Data yang dibuat dan diubah melalui CRUD Admin langsung tersinkronisasi ke halaman Storefront publik — **Bluetooth Speaker Pro IPX7** (`Rp 375.000`, `Stok: 25`) dapat langsung dicari dan dilihat di `/catalog`.

![Sinkronisasi CRUD Produk ke Katalog Publik](screenshots/crud-08-storefront-sync.png)

---

### 9. DELETE — Modal Konfirmasi Hapus Produk (`/admin/products`)
Menekan tombol hapus pada baris produk `#9` membuka modal konfirmasi Bootstrap 5 yang menampilkan nama & ID produk yang akan dihapus, dilengkapi form `POST` berproteksi **CSRF**.

![Modal Konfirmasi Hapus Produk](screenshots/crud-09-delete-modal.png)

---

### 10. DELETE — Produk Berhasil Dihapus (`/admin/products`)
Setelah dikonfirmasi dengan **Ya, Hapus Produk**, produk `#9` langsung dihapus dari `writable/data/products.json` dan katalog publik, flash message sukses ditampilkan, dan jumlah produk kembali ke **8** (total stok **130 unit**).

![Daftar Produk Setelah Produk Berhasil Dihapus](screenshots/crud-10-delete-success.png)

---

## 🚀 Cara Menjalankan & Menguji CRUD

1. Masuk ke direktori proyek:
   ```bash
   cd shopease
   ```
2. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
3. Buka `http://localhost:8080/login`, masuk menggunakan akun admin (`admin` / `admin123`), lalu buka menu **Produk (CRUD)** (`/admin/products`) untuk menguji alur berikut:
   - **Read**: Lihat daftar produk, gunakan pencarian, filter kategori, pengurutan, serta klik tombol **Detail** (`/admin/products/show/{id}`).
   - **Create**: Klik **Tambah Produk Baru** (`/admin/products/create`), uji validasi input, lalu simpan produk baru.
   - **Update**: Klik **Edit** (`/admin/products/edit/{id}`), ubah nama/harga/stok/deskripsi, simpan perubahan, lalu cek hasilnya di Katalog publik (`/catalog`).
   - **Delete**: Klik tombol hapus pada baris produk dan konfirmasi melalui modal untuk menghapus produk secara permanen.
