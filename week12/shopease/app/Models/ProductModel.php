<?php

namespace App\Models;

use App\Libraries\AppStorage;
use App\Libraries\StoreData;

/**
 * ProductModel — Model CRUD Produk untuk CodeIgniter 4 ShopEase.
 *
 * Menyimpan data produk secara persisten di writable/data/products.json
 * dengan auto-seeding 8 produk awal, sehingga seluruh operasi
 * Create, Read, Update, dan Delete langsung tersinkronisasi antara
 * Panel Admin (/admin/products, /admin/stock) dan Storefront publik
 * (/, /catalog, /product/{id}) tanpa membutuhkan konfigurasi database eksternal.
 */
class ProductModel
{
    private const FILENAME = 'products.json';

    private function dataPath(): string
    {
        $dir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'data';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir . DIRECTORY_SEPARATOR . self::FILENAME;
    }

    public static function uploadDir(): string
    {
        $dir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'products';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir;
    }

    /**
     * Daftar 8 produk awal (seed) jika writable/data/products.json belum tersedia.
     */
    public static function defaultSeedProducts(): array
    {
        $seededAt = '2026-12-13 09:00:00';

        return [
            [
                'id'            => 1,
                'name'          => 'Wireless Headphone',
                'category'      => 'Elektronik',
                'category_slug' => 'elektronik',
                'description'   => 'Headphone Bluetooth dengan suara jernih dan baterai tahan lama.',
                'details'       => 'Nikmati kualitas audio jernih dengan driver 40mm dan peredam bising pasif. Dilengkapi konektivitas Bluetooth 5.3 yang stabil, bantalan telinga empuk, serta daya tahan baterai hingga 30 jam pemakaian nonstop.',
                'specs'         => [
                    'Konektivitas' => 'Bluetooth 5.3 & Kabel AUX 3.5mm',
                    'Baterai'      => 'Hingga 30 jam pemakaian',
                    'Pengisian'    => 'USB Type-C Fast Charging',
                    'Garansi'      => '1 Tahun Garansi Resmi',
                ],
                'price'         => 299000,
                'stock'         => 20,
                'rating'        => 4.8,
                'featured'      => true,
                'image'         => 'https://placehold.co/600x400/eef2ff/1e3a8a?text=Wireless+Headphone',
                'created_at'    => $seededAt,
                'updated_at'    => $seededAt,
            ],
            [
                'id'            => 2,
                'name'          => 'Sneakers Casual',
                'category'      => 'Fashion',
                'category_slug' => 'fashion',
                'description'   => 'Sepatu casual pria nyaman untuk aktivitas harian.',
                'details'       => 'Sneakers ringan berbahan mesh breathable dengan sol karet anti-slip. Cocok untuk kuliah, bekerja, maupun jalan santai seharian tanpa membuat kaki cepat lelah.',
                'specs'         => [
                    'Material Upper'  => 'Breathable Mesh & Synthetic Leather',
                    'Outsole'         => 'Karet Anti-Slip Ringan',
                    'Ukuran Tersedia' => '39 - 44',
                    'Warna'           => 'Putih / Abu-abu Netral',
                ],
                'price'         => 350000,
                'stock'         => 15,
                'rating'        => 4.7,
                'featured'      => true,
                'image'         => 'https://placehold.co/600x400/f0fdf4/166534?text=Sneakers+Casual',
                'created_at'    => $seededAt,
                'updated_at'    => $seededAt,
            ],
            [
                'id'            => 3,
                'name'          => 'Smart Watch',
                'category'      => 'Aksesoris',
                'category_slug' => 'aksesoris',
                'description'   => 'Jam tangan digital dengan fitur pelacak kebugaran.',
                'details'       => 'Pantau detak jantung, jumlah langkah, kualitas tidur, dan notifikasi smartphone langsung dari pergelangan tangan Anda. Tahan cipratan air IP68 dan kompatibel dengan Android maupun iOS.',
                'specs'         => [
                    'Layar'      => '1.69" IPS Touch Display',
                    'Ketahanan'  => 'Tahan Air IP68',
                    'Sensor'     => 'Detak Jantung, SpO2, Pedometer',
                    'Daya Tahan' => '7 Hari Penggunaan Normal',
                ],
                'price'         => 450000,
                'stock'         => 10,
                'rating'        => 4.9,
                'featured'      => true,
                'image'         => 'https://placehold.co/600x400/fef3c7/92400e?text=Smart+Watch',
                'created_at'    => $seededAt,
                'updated_at'    => $seededAt,
            ],
            [
                'id'            => 4,
                'name'          => 'Mechanical Keyboard',
                'category'      => 'Elektronik',
                'category_slug' => 'elektronik',
                'description'   => 'Keyboard mekanikal ergonomis untuk kerja dan gaming.',
                'details'       => 'Keyboard mekanikal layout 75% yang ringkas dengan hot-swappable switch dan lampu latar RGB. Memberikan sensasi mengetik responsif untuk coding, menulis, dan bermain game.',
                'specs'         => [
                    'Layout'    => '75% Compact (84 Tombol)',
                    'Switch'    => 'Tactile Brown Switch (Hot-Swappable)',
                    'Backlight' => 'RGB 18 Mode',
                    'Koneksi'   => 'USB Type-C Detachable',
                ],
                'price'         => 520000,
                'stock'         => 8,
                'rating'        => 4.9,
                'featured'      => true,
                'image'         => 'https://placehold.co/600x400/f3e8ff/6b21a8?text=Mechanical+Keyboard',
                'created_at'    => $seededAt,
                'updated_at'    => $seededAt,
            ],
            [
                'id'            => 5,
                'name'          => 'Ergonomic Wireless Mouse',
                'category'      => 'Elektronik',
                'category_slug' => 'elektronik',
                'description'   => 'Mouse nirkabel senyap dengan DPI dapat diatur hingga 3200.',
                'details'       => 'Desain ergonomis yang pas di telapak tangan dengan tombol silent click agar tetap tenang saat bekerja di ruang bersama. Mendukung koneksi Dual Mode Bluetooth dan 2.4GHz USB Dongle.',
                'specs'         => [
                    'DPI'          => '800 / 1600 / 2400 / 3200 DPI',
                    'Konektivitas' => 'Bluetooth 5.0 + 2.4GHz Dongle',
                    'Tombol'       => '6 Tombol Silent Click',
                    'Baterai'      => 'Rechargeable via USB-C',
                ],
                'price'         => 175000,
                'stock'         => 25,
                'rating'        => 4.6,
                'featured'      => false,
                'image'         => 'https://placehold.co/600x400/e0f2fe/0369a1?text=Wireless+Mouse',
                'created_at'    => $seededAt,
                'updated_at'    => $seededAt,
            ],
            [
                'id'            => 6,
                'name'          => 'Jaket Windbreaker Urban',
                'category'      => 'Fashion',
                'category_slug' => 'fashion',
                'description'   => 'Jaket ringan tahan angin dan gerimis untuk gaya kasual modern.',
                'details'       => 'Terbuat dari bahan parasut taslan premium yang ringan namun kuat menahan angin. Dilengkapi hoodie yang dapat disesuaikan, saku ritsleting aman, dan furing dalam yang sejuk.',
                'specs'         => [
                    'Bahan'           => 'Taslan Water-Repellent',
                    'Ukuran Tersedia' => 'M, L, XL',
                    'Fitur'           => 'Saku Ritsleting & Hoodie',
                    'Perawatan'       => 'Cuci Tangan / Mesin Lembut',
                ],
                'price'         => 279000,
                'stock'         => 18,
                'rating'        => 4.7,
                'featured'      => false,
                'image'         => 'https://placehold.co/600x400/dcfce7/15803d?text=Jaket+Windbreaker',
                'created_at'    => $seededAt,
                'updated_at'    => $seededAt,
            ],
            [
                'id'            => 7,
                'name'          => 'Tas Ransel Laptop 15"',
                'category'      => 'Aksesoris',
                'category_slug' => 'aksesoris',
                'description'   => 'Ransel minimalis dengan kompartemen empuk untuk laptop hingga 15 inci.',
                'details'       => 'Dirancang untuk mobilitas harian mahasiswa dan profesional. Dilengkapi slot laptop berlapis busa tebal, kantong botol minum samping, dan bahan anti air ringan.',
                'specs'         => [
                    'Kapasitas'   => '22 Liter (Laptop hingga 15.6")',
                    'Material'    => 'Polyester Oxford Water-Resistant',
                    'Kompartemen' => '1 Utama, 1 Slot Laptop, 2 Depan',
                    'Dimensi'     => '44 x 30 x 15 cm',
                ],
                'price'         => 245000,
                'stock'         => 12,
                'rating'        => 4.8,
                'featured'      => false,
                'image'         => 'https://placehold.co/600x400/ffedd5/9a3412?text=Tas+Ransel+Laptop',
                'created_at'    => $seededAt,
                'updated_at'    => $seededAt,
            ],
            [
                'id'            => 8,
                'name'          => 'Kemeja Flanel Slim Fit',
                'category'      => 'Fashion',
                'category_slug' => 'fashion',
                'description'   => 'Kemeja flanel katun lembut dengan potongan rapi dan nyaman.',
                'details'       => 'Cocok dipakai sebagai atasan utama maupun outer kasual. Bahan katun flanel pilihan yang menyerap keringat dengan motif kotak klasik yang tak lekang oleh waktu.',
                'specs'         => [
                    'Bahan'           => '100% Katun Flanel',
                    'Potongan'        => 'Slim Fit',
                    'Ukuran Tersedia' => 'S, M, L, XL',
                    'Motif'           => 'Kotak Navy Klasik',
                ],
                'price'         => 189000,
                'stock'         => 22,
                'rating'        => 4.6,
                'featured'      => false,
                'image'         => 'https://placehold.co/600x400/fce7f3/9d174d?text=Kemeja+Flanel',
                'created_at'    => $seededAt,
                'updated_at'    => $seededAt,
            ],
        ];
    }

    private function writeAll(array $products): void
    {
        file_put_contents(
            $this->dataPath(),
            json_encode(array_values($products), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    /**
     * READ: Ambil seluruh produk dari penyimpanan persisten.
     */
    public function findAll(): array
    {
        $path = $this->dataPath();

        if (! is_file($path)) {
            $seeded         = self::defaultSeedProducts();
            $stockOverrides = AppStorage::getStockOverrides();
            foreach ($seeded as &$product) {
                $key = (string) $product['id'];
                if (array_key_exists($key, $stockOverrides)) {
                    $product['stock'] = (int) $stockOverrides[$key];
                }
            }
            unset($product);

            $this->writeAll($seeded);

            return $seeded;
        }

        $raw     = file_get_contents($path);
        $decoded = $raw !== false ? json_decode($raw, true) : null;

        if (! is_array($decoded)) {
            $seeded = self::defaultSeedProducts();
            $this->writeAll($seeded);

            return $seeded;
        }

        return $decoded;
    }

    /**
     * READ (Single): Ambil satu produk berdasarkan ID.
     */
    public function find(int $id): ?array
    {
        foreach ($this->findAll() as $product) {
            if ((int) ($product['id'] ?? 0) === $id) {
                return $product;
            }
        }

        return null;
    }

    /**
     * CREATE: Tambah produk baru dan kembalikan data produk yang tersimpan.
     */
    public function insert(array $data): array
    {
        $products = $this->findAll();
        $maxId    = 0;
        foreach ($products as $p) {
            $maxId = max($maxId, (int) ($p['id'] ?? 0));
        }

        $categorySlug = strtolower(trim((string) ($data['category_slug'] ?? 'elektronik')));
        $categoryObj  = StoreData::getCategoryBySlug($categorySlug);
        $categoryName = $categoryObj['name'] ?? 'Elektronik';
        $categorySlug = $categoryObj['slug'] ?? 'elektronik';

        $name  = trim((string) ($data['name'] ?? ''));
        $image = trim((string) ($data['image'] ?? ''));
        if ($image === '') {
            $image = self::buildPlaceholderImage($name, $categorySlug);
        }

        $now = date('Y-m-d H:i:s');

        $newProduct = [
            'id'            => $maxId + 1,
            'name'          => $name,
            'category'      => $categoryName,
            'category_slug' => $categorySlug,
            'description'   => trim((string) ($data['description'] ?? '')),
            'details'       => trim((string) ($data['details'] ?? '')) !== ''
                ? trim((string) $data['details'])
                : trim((string) ($data['description'] ?? '')),
            'specs'         => is_array($data['specs'] ?? null) ? $data['specs'] : [],
            'price'         => max(0, (int) ($data['price'] ?? 0)),
            'stock'         => max(0, (int) ($data['stock'] ?? 0)),
            'rating'        => round(max(1.0, min(5.0, (float) ($data['rating'] ?? 4.8))), 1),
            'featured'      => ! empty($data['featured']),
            'image'         => $image,
            'created_at'    => $now,
            'updated_at'    => $now,
        ];

        $products[] = $newProduct;
        $this->writeAll($products);

        return $newProduct;
    }

    /**
     * UPDATE: Perbarui produk berdasarkan ID.
     */
    public function update(int $id, array $data): ?array
    {
        $products = $this->findAll();
        $updated  = null;

        foreach ($products as &$product) {
            if ((int) ($product['id'] ?? 0) !== $id) {
                continue;
            }

            if (array_key_exists('category_slug', $data)) {
                $categoryObj = StoreData::getCategoryBySlug(strtolower(trim((string) $data['category_slug'])));
                if ($categoryObj !== null) {
                    $product['category']      = $categoryObj['name'];
                    $product['category_slug'] = $categoryObj['slug'];
                }
            }

            if (array_key_exists('name', $data)) {
                $product['name'] = trim((string) $data['name']);
            }
            if (array_key_exists('description', $data)) {
                $product['description'] = trim((string) $data['description']);
            }
            if (array_key_exists('details', $data)) {
                $details = trim((string) $data['details']);
                $product['details'] = $details !== '' ? $details : $product['description'];
            }
            if (array_key_exists('specs', $data) && is_array($data['specs'])) {
                $product['specs'] = $data['specs'];
            }
            if (array_key_exists('price', $data)) {
                $product['price'] = max(0, (int) $data['price']);
            }
            if (array_key_exists('stock', $data)) {
                $product['stock'] = max(0, (int) $data['stock']);
            }
            if (array_key_exists('rating', $data)) {
                $product['rating'] = round(max(1.0, min(5.0, (float) $data['rating'])), 1);
            }
            if (array_key_exists('featured', $data)) {
                $product['featured'] = ! empty($data['featured']);
            }
            if (array_key_exists('image', $data)) {
                $newImage = trim((string) $data['image']);
                $product['image'] = $newImage !== ''
                    ? $newImage
                    : self::buildPlaceholderImage($product['name'], $product['category_slug']);
            }

            $product['updated_at'] = date('Y-m-d H:i:s');
            $updated = $product;
            break;
        }
        unset($product);

        if ($updated === null) {
            return null;
        }

        $this->writeAll($products);

        return $updated;
    }

    /**
     * UPDATE (Stock Only): Perbarui stok produk agar tersinkronisasi dengan /admin/stock.
     */
    public function updateStock(int $id, int $newStock): ?array
    {
        return $this->update($id, ['stock' => max(0, $newStock)]);
    }

    /**
     * DELETE: Hapus produk berdasarkan ID dan kembalikan data produk yang dihapus.
     */
    public function delete(int $id): ?array
    {
        $products  = $this->findAll();
        $deleted   = null;
        $remaining = [];

        foreach ($products as $product) {
            if ((int) ($product['id'] ?? 0) === $id) {
                $deleted = $product;
                continue;
            }
            $remaining[] = $product;
        }

        if ($deleted === null) {
            return null;
        }

        $this->writeAll($remaining);

        return $deleted;
    }

    /**
     * Filter, pencarian, dan pengurutan produk (digunakan di katalog & tabel admin).
     */
    public function filter(?string $query = null, ?string $categorySlug = null, ?string $sort = null): array
    {
        $products = $this->findAll();

        if ($categorySlug !== null && trim($categorySlug) !== '') {
            $slug     = strtolower(trim($categorySlug));
            $products = array_filter($products, static fn (array $p): bool => ($p['category_slug'] ?? '') === $slug);
        }

        if ($query !== null && trim($query) !== '') {
            $keyword  = mb_strtolower(trim($query));
            $products = array_filter($products, static function (array $p) use ($keyword): bool {
                $haystack = mb_strtolower(
                    '#' . ($p['id'] ?? '') . ' ' .
                    ($p['name'] ?? '') . ' ' .
                    ($p['category'] ?? '') . ' ' .
                    ($p['description'] ?? '') . ' ' .
                    ($p['details'] ?? '')
                );

                return str_contains($haystack, $keyword);
            });
        }

        $products = array_values($products);

        switch ($sort) {
            case 'newest':
                usort($products, static fn (array $a, array $b): int => (int) $b['id'] <=> (int) $a['id']);
                break;
            case 'price_asc':
                usort($products, static fn (array $a, array $b): int => (int) $a['price'] <=> (int) $b['price']);
                break;
            case 'price_desc':
                usort($products, static fn (array $a, array $b): int => (int) $b['price'] <=> (int) $a['price']);
                break;
            case 'name_asc':
                usort($products, static fn (array $a, array $b): int => strcmp((string) $a['name'], (string) $b['name']));
                break;
            case 'stock_asc':
                usort($products, static fn (array $a, array $b): int => (int) $a['stock'] <=> (int) $b['stock']);
                break;
            default:
                break;
        }

        return $products;
    }

    public static function parseSpecsText(string $rawText): array
    {
        $specs = [];
        $lines = preg_split('/\r\n|\r|\n/', $rawText) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode(':', $line, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $val = trim($parts[1]);
                if ($key !== '' && $val !== '') {
                    $specs[$key] = $val;
                }
            }
        }

        return $specs;
    }

    public static function formatSpecsText(array $specs): string
    {
        $lines = [];
        foreach ($specs as $key => $val) {
            $lines[] = $key . ': ' . $val;
        }

        return implode("\n", $lines);
    }

    public static function buildPlaceholderImage(string $name, string $categorySlug): string
    {
        $palette = match ($categorySlug) {
            'fashion'   => 'f0fdf4/166534',
            'aksesoris' => 'fef3c7/92400e',
            default     => 'eef2ff/1e3a8a',
        };

        $label = urlencode(mb_substr($name !== '' ? $name : 'Produk Baru', 0, 28));

        return 'https://placehold.co/600x400/' . $palette . '?text=' . $label;
    }

    public static function deleteLocalImageIfOwned(?string $imageUrl): void
    {
        if (empty($imageUrl) || ! str_starts_with($imageUrl, '/uploads/products/')) {
            return;
        }

        $filename = basename($imageUrl);
        $fullPath = self::uploadDir() . DIRECTORY_SEPARATOR . $filename;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
