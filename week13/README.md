# Laporan Tugas PBKK Week 13 — Hello World Laravel (**Studio Halo**)

Laporan dokumentasi untuk tugas **Pemrograman Berbasis Kerangka Kerja (PBKK) — Week 13**: instalasi **Laravel 13.45.0** dan implementasi aplikasi **Hello World** kreatif bertema **Studio Halo** (ruang tipografi multibahasa dengan antarmuka HTML Blade, respons Plain Text, REST JSON API, perintah Artisan CLI kustom, dan pengujian otomatis PHPUnit).

---

## Informasi Proyek

| Atribut | Detail |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) — Week 13 |
| **Nama Aplikasi** | Studio Halo (`pbkk/week13-studio-halo`) |
| **Framework** | Laravel `13.45.0` |
| **Versi PHP** | PHP `8.4.14` (syarat minimum `^8.3`) |
| **Pengujian** | PHPUnit `12.5.48` (7 tests, 25 assertions — **PASS**) |
| **Database Default** | SQLite (`database/database.sqlite`) |

---

## Tujuan Tugas

1. Memahami proses instalasi, konfigurasi environment (`.env`, `APP_KEY`), dan struktur proyek Laravel 13.
2. Mengimplementasikan arsitektur **MVC + Service Layer** yang bersih (`Route` → `StudioHaloController` → `GreetingStudioService` → `Blade View` / `Response`).
3. Membangun aplikasi *Hello World* yang mendukung berbagai format keluaran: **HTML (Blade)**, **Plain Text (`text/plain`)**, **JSON API**, serta **Artisan CLI**.
4. Memverifikasi seluruh endpoint dan logika bisnis menggunakan pengujian otomatis (**Unit Test** & **Feature Test**).

---

## Struktur Proyek

Berikut berkas utama yang berperan dalam implementasi **Studio Halo**:

```text
week13/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── StudioHaloController.php     # Menangani halaman poster, kartu sapaan, plain text, & JSON API
│   └── Services/
│       └── GreetingStudioService.php        # Katalog 8 bahasa, 4 tema kartu, sanitasi nama, & format respons
├── bootstrap/
│   └── app.php                              # Registrasi routing web, api, console, dan health check (/up)
├── docs/
│   └── screenshots/                         # Dokumentasi hasil tampilan aplikasi
│       ├── poster-utama.png
│       ├── poster-arab-rtl.png
│       ├── kartu-sapaan-cobalt.png
│       ├── kartu-sapaan-noir.png
│       ├── endpoint-plain-text.png
│       └── endpoint-json-api.png
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── studio.blade.php             # Master layout HTML & CSS global Studio Halo
│       └── studio/
│           ├── poster.blade.php             # Tampilan Poster Tipografi Multibahasa (GET /)
│           └── card.blade.php               # Tampilan Kartu Sapaan Personal (GET /sapa/{nama?})
├── routes/
│   ├── web.php                              # Route halaman HTML & plain text
│   ├── api.php                              # Route REST JSON API (/api/*)
│   └── console.php                          # Custom Artisan command (halo:greet)
├── tests/
│   ├── Feature/
│   │   └── StudioHaloTest.php               # Pengujian endpoint HTTP & JSON API (5 test)
│   └── Unit/
│       └── GreetingStudioServiceTest.php    # Pengujian logika service multibahasa & fallback (2 test)
├── composer.json                            # Dependensi Laravel 13.45.0 & skrip setup/dev/test
└── README.md                                # Laporan dokumentasi ini
```

---

## Arsitektur & Fitur Utama

### 1. Service Layer (`GreetingStudioService`)
Logika bisnis dipusatkan di `app/Services/GreetingStudioService.php` dan disuntikkan ke `StudioHaloController` melalui *constructor dependency injection*:
- **Katalog 8 Bahasa**: Menyediakan sapaan, frasa *Hello World*, pelafalan, *tagline*, warna aksen, dan arah teks (`ltr`/`rtl`).
- **4 Palet Tema Kartu**: `terracotta` (Terracotta), `cobalt` (Cobalt Studio), `emerald` (Emerald Print), dan `ink` (Noir Ink).
- **Sanitasi & Fallback Aman**: `sanitizeName()` menormalkan spasi ganda, membatasi panjang nama hingga 60 karakter, dan fallback ke `Dunia` bila kosong. `resolveLanguage()` fallback ke `id` dan `resolveTheme()` fallback ke `terracotta`.
- **Format Sapaan Sesuai Kaidah Bahasa**: Menyesuaikan struktur sapaan khusus untuk Bahasa Spanyol (`¡Hola, {nama}!`), Jepang (`こんにちは、{nama}さん！`), Arab (`مرحباً يا {nama}!`), dan bahasa lainnya (`{greeting}, {nama}!`).

| Kode | Bahasa | Native | Hello World | Pelafalan | Arah Teks |
| :---: | --- | --- | --- | --- | :---: |
| `id` | Bahasa Indonesia | Indonesia | Halo, Dunia! | `ha-lo du-ni-a` | LTR |
| `en` | English | English | Hello, World! | `he-loh wurld` | LTR |
| `jv` | Basa Jawa | Jawa | Halo, Donya! | `su-geng ra-wuh` | LTR |
| `ja` | Bahasa Jepang | 日本語 | こんにちは、世界！ | `kon-ni-chi-wa se-kai` | LTR |
| `ko` | Bahasa Korea | 한국어 | 안녕하세요, 세계! | `an-nyeong-ha-se-yo` | LTR |
| `fr` | Bahasa Prancis | Français | Bonjour, le Monde ! | `bon-zhoor luh mond` | LTR |
| `es` | Bahasa Spanyol | Español | ¡Hola, Mundo! | `oh-la moon-do` | LTR |
| `ar` | Bahasa Arab | العربية | مرحباً بالعالم! | `mar-ha-ban bil-a-lam` | **RTL** |

### 2. Daftar Route Aplikasi

Hasil pemeriksaan melalui `php artisan route:list --except-vendor`:

| Method | URI | Nama Route | Controller / Aksi | Format |
| --- | --- | --- | --- | --- |
| `GET` | `/` | `studio.poster` | `StudioHaloController@poster` | HTML |
| `GET` | `/sapa/{nama?}` | `studio.card` | `StudioHaloController@card` | HTML |
| `GET` | `/hello/{nama?}` | `studio.hello` | `StudioHaloController@card` | HTML |
| `GET` | `/hello.txt` | `studio.plain` | `StudioHaloController@plainText` | Plain Text |
| `GET` | `/sapa/{nama}/text` | `studio.card.plain` | `StudioHaloController@plainText` | Plain Text |
| `GET` | `/api/hello` | `api.hello` | `StudioHaloController@apiHello` | JSON |
| `GET` | `/api/hello/{nama}` | `api.hello.personal` | `StudioHaloController@apiHello` | JSON |
| `GET` | `/api/languages` | `api.languages` | `StudioHaloController@apiLanguages` | JSON |

*(Selain 8 route di atas, `bootstrap/app.php` juga mengaktifkan endpoint health check bawaan Laravel pada `/up`.)*

### 3. Custom Artisan CLI Command
Didefinisikan di `routes/console.php` untuk menampilkan sapaan langsung melalui terminal:

```bash
php artisan halo:greet "Mahasiswa PBKK" --lang=id
```

Output:
```text
Halo, Mahasiswa PBKK!
```

---

## Hasil Tampilan Aplikasi (Screenshot)

### 1. Halaman Utama — Poster Tipografi Multibahasa (`GET /`)
Menampilkan poster utama **"Halo, Dunia!"**, pemilih bahasa interaktif, dinding spesimen 8 bahasa, formulir pembuat kartu sapaan personal, serta panel eksplorasi endpoint.

![Halaman Utama Poster Tipografi Multibahasa](docs/screenshots/poster-utama.png)

### 2. Tampilan Multibahasa & Tata Letak RTL (`GET /?lang=ar`)
Saat Bahasa Arab (`ar`) dipilih, poster otomatis beralih ke arah tata letak kanan-ke-kiri (`dir="rtl"`) dengan aksen warna hijau zamrud dan frasa **"مرحباً بالعالم!"**.

![Poster Tipografi Bahasa Arab RTL](docs/screenshots/poster-arab-rtl.png)

### 3. Kartu Sapaan Personal — Tema Cobalt Studio (`GET /sapa/Mahasiswa PBKK?lang=id&theme=cobalt`)
Menampilkan kartu sapaan personal bergaya kartu pos cetak dengan parameter `{nama}`, catatan kustom (`?pesan=...`), pengalih bahasa, pengalih 4 palet tema, serta tombol cetak (`window.print()`).

![Kartu Sapaan Personal Tema Cobalt Studio](docs/screenshots/kartu-sapaan-cobalt.png)

### 4. Kartu Sapaan Personal — Tema Noir Ink & Bahasa Jepang (`GET /sapa/Nadia?lang=ja&theme=ink`)
Menunjukkan format sapaan khusus Bahasa Jepang (**"こんにちは、Nadiaさん！"**) menggunakan palet tema gelap **Noir Ink**.

![Kartu Sapaan Personal Tema Noir Ink Bahasa Jepang](docs/screenshots/kartu-sapaan-noir.png)

### 5. Endpoint Respons Plain Text (`GET /hello.txt?lang=id&nama=Mahasiswa PBKK`)
Mengembalikan respons teks murni dengan header `Content-Type: text/plain; charset=UTF-8` dan `X-Studio-Halo-Version: 13.45.0`.

![Respons Endpoint Plain Text](docs/screenshots/endpoint-plain-text.png)

### 6. Endpoint REST JSON API (`GET /api/hello/Mahasiswa PBKK?lang=id`)
Mengembalikan payload JSON terstruktur yang memuat sapaan, metadata bahasa, versi Laravel & PHP, timestamp ISO-8601, serta tautan sumber daya terkait (`poster`, `card`, `plain_text`).

![Respons Endpoint JSON API](docs/screenshots/endpoint-json-api.png)

---

## Prasyarat & Cara Menjalankan

### Prasyarat
- **PHP 8.3+** (teruji pada PHP `8.4.14`)
- **Composer 2.x**

### Langkah Instalasi

```bash
# 1. Masuk ke direktori proyek
cd week13

# 2. Instal dependensi Laravel 13.45.0
composer install

# 3. Salin konfigurasi environment & buat APP_KEY
cp .env.example .env
php artisan key:generate

# 4. Jalankan server pengembangan Laravel
php artisan serve
```

> **Alternatif cepat:** proyek menyediakan skrip `composer setup` di `composer.json` yang otomatis menjalankan `composer install`, menyalin `.env`, membuat `APP_KEY`, membuat `database/database.sqlite`, dan menjalankan migrasi.

Setelah server berjalan, akses aplikasi melalui browser di `http://127.0.0.1:8000`.

### Contoh Pengujian Endpoint via `curl`

```bash
# Poster tipografi multibahasa (HTML)
curl -i "http://127.0.0.1:8000/?lang=jv"

# Kartu sapaan personal (HTML)
curl -i "http://127.0.0.1:8000/sapa/Nadia?lang=id&theme=cobalt"

# Respons Plain Text
curl -i "http://127.0.0.1:8000/hello.txt?lang=ja&nama=Mahasiswa%20PBKK"

# JSON API
curl -s "http://127.0.0.1:8000/api/hello/Nadia?lang=id"
curl -s "http://127.0.0.1:8000/api/languages"
```

---

## Hasil Pengujian Otomatis (PHPUnit)

Seluruh pengujian di `tests/Unit/GreetingStudioServiceTest.php` dan `tests/Feature/StudioHaloTest.php` dijalankan menggunakan perintah:

```bash
php artisan test
# atau langsung via PHPUnit:
php vendor/phpunit/phpunit/phpunit --testdox
```

### Output Pengujian

```text
PHPUnit 12.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.4.14
Configuration: C:\Users\rival\OneDrive\Documents\PBKK\week13\phpunit.xml

.......                                                             7 / 7 (100%)

Time: 00:02.739, Memory: 38.00 MB

Greeting Studio Service (Tests\Unit\GreetingStudioService)
 ✔ Formats multilingual greetings correctly
 ✔ Falls back to default name and language

Studio Halo (Tests\Feature\StudioHalo)
 ✔ Poster page renders multilingual typography
 ✔ Personal greeting card renders with name and theme
 ✔ Plain text endpoint returns text plain
 ✔ Json api returns structured payload
 ✔ Languages api lists all supported languages

OK (7 tests, 25 assertions)
```

| Suite | File Pengujian | Jumlah Test | Status |
| --- | --- | :---: | :---: |
| Unit Test | `tests/Unit/GreetingStudioServiceTest.php` | 2 | Lulus |
| Feature Test | `tests/Feature/StudioHaloTest.php` | 5 | Lulus |
| **Total** | | **7 tests (25 assertions)** | **100% PASS** |

---

## Kesimpulan

Aplikasi **Studio Halo** berhasil dibangun di atas **Laravel 13.45.0** sebagai implementasi tugas *Hello World* PBKK Week 13. Pemisahan tanggung jawab antara routing (`routes/`), controller (`StudioHaloController`), service (`GreetingStudioService`), dan tampilan Blade (`resources/views/`) menghasilkan kode yang terstruktur, mudah diuji, dan mendukung berbagai format respons (HTML, Plain Text, JSON API, serta Artisan CLI) dengan seluruh pengujian otomatis lulus 100%.
