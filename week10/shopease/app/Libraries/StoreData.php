<?php

namespace App\Libraries;

class StoreData
{
    public static function getCategories(): array
    {
        return [
            [
                'name'        => 'Elektronik',
                'slug'        => 'elektronik',
                'icon'        => 'bi-laptop',
                'description' => 'Gadget, audio, dan perangkat pintar pilihan.',
            ],
            [
                'name'        => 'Fashion',
                'slug'        => 'fashion',
                'icon'        => 'bi-bag-heart',
                'description' => 'Sepatu, pakaian kasual, dan gaya harian.',
            ],
            [
                'name'        => 'Aksesoris',
                'slug'        => 'aksesoris',
                'icon'        => 'bi-watch',
                'description' => 'Jam tangan, tas, dan pelengkap aktivitas.',
            ],
        ];
    }

    public static function getCategoryBySlug(string $slug): ?array
    {
        foreach (self::getCategories() as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }

    public static function getProducts(): array
    {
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
            ],
            [
                'id'            => 2,
                'name'          => 'Sneakers Casual',
                'category'      => 'Fashion',
                'category_slug' => 'fashion',
                'description'   => 'Sepatu casual pria nyaman untuk aktivitas harian.',
                'details'       => 'Sneakers ringan berbahan mesh breathable dengan sol karet anti-slip. Cocok untuk kuliah, bekerja, maupun jalan santai seharian tanpa membuat kaki cepat lelah.',
                'specs'         => [
                    'Material Upper' => 'Breathable Mesh & Synthetic Leather',
                    'Outsole'        => 'Karet Anti-Slip Ringan',
                    'Ukuran Tersedia'=> '39 - 44',
                    'Warna'          => 'Putih / Abu-abu Netral',
                ],
                'price'         => 350000,
                'stock'         => 15,
                'rating'        => 4.7,
                'featured'      => true,
                'image'         => 'https://placehold.co/600x400/f0fdf4/166534?text=Sneakers+Casual',
            ],
            [
                'id'            => 3,
                'name'          => 'Smart Watch',
                'category'      => 'Aksesoris',
                'category_slug' => 'aksesoris',
                'description'   => 'Jam tangan digital dengan fitur pelacak kebugaran.',
                'details'       => 'Pantau detak jantung, jumlah langkah, kualitas tidur, dan notifikasi smartphone langsung dari pergelangan tangan Anda. Tahan cipratan air IP68 dan kompatibel dengan Android maupun iOS.',
                'specs'         => [
                    'Layar'       => '1.69" IPS Touch Display',
                    'Ketahanan'   => 'Tahan Air IP68',
                    'Sensor'      => 'Detak Jantung, SpO2, Pedometer',
                    'Daya Tahan'  => '7 Hari Penggunaan Normal',
                ],
                'price'         => 450000,
                'stock'         => 10,
                'rating'        => 4.9,
                'featured'      => true,
                'image'         => 'https://placehold.co/600x400/fef3c7/92400e?text=Smart+Watch',
            ],
            [
                'id'            => 4,
                'name'          => 'Mechanical Keyboard',
                'category'      => 'Elektronik',
                'category_slug' => 'elektronik',
                'description'   => 'Keyboard mekanikal ergonomis untuk kerja dan gaming.',
                'details'       => 'Keyboard mekanikal layout 75% yang ringkas dengan hot-swappable switch dan lampu latar RGB. Memberikan sensasi mengetik responsif untuk coding, menulis, dan bermain game.',
                'specs'         => [
                    'Layout'       => '75% Compact (84 Tombol)',
                    'Switch'       => 'Tactile Brown Switch (Hot-Swappable)',
                    'Backlight'    => 'RGB 18 Mode',
                    'Koneksi'      => 'USB Type-C Detachable',
                ],
                'price'         => 520000,
                'stock'         => 8,
                'rating'        => 4.9,
                'featured'      => true,
                'image'         => 'https://placehold.co/600x400/f3e8ff/6b21a8?text=Mechanical+Keyboard',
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
            ],
            [
                'id'            => 7,
                'name'          => 'Tas Ransel Laptop 15"',
                'category'      => 'Aksesoris',
                'category_slug' => 'aksesoris',
                'description'   => 'Ransel minimalis dengan kompartemen empuk untuk laptop hingga 15 inci.',
                'details'       => 'Dirancang untuk mobilitas harian mahasiswa dan profesional. Dilengkapi slot laptop berlapis busa tebal, kantong botol minum samping, dan bahan anti air ringan.',
                'specs'         => [
                    'Kapasitas'    => '22 Liter (Laptop hingga 15.6")',
                    'Material'     => 'Polyester Oxford Water-Resistant',
                    'Kompartemen'  => '1 Utama, 1 Slot Laptop, 2 Depan',
                    'Dimensi'      => '44 x 30 x 15 cm',
                ],
                'price'         => 245000,
                'stock'         => 12,
                'rating'        => 4.8,
                'featured'      => false,
                'image'         => 'https://placehold.co/600x400/ffedd5/9a3412?text=Tas+Ransel+Laptop',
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
            ],
        ];
    }

    public static function getFeaturedProducts(): array
    {
        return array_values(array_filter(
            self::getProducts(),
            static fn (array $product): bool => !empty($product['featured'])
        ));
    }

    public static function getProductById(int $id): ?array
    {
        foreach (self::getProducts() as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }

    public static function filterProducts(?string $query = null, ?string $categorySlug = null, ?string $sort = null): array
    {
        $products = self::getProducts();

        if ($categorySlug !== null && trim($categorySlug) !== '') {
            $slug = strtolower(trim($categorySlug));
            $products = array_filter($products, static fn (array $p): bool => $p['category_slug'] === $slug);
        }

        if ($query !== null && trim($query) !== '') {
            $keyword = mb_strtolower(trim($query));
            $products = array_filter($products, static function (array $p) use ($keyword): bool {
                $haystack = mb_strtolower(
                    $p['name'] . ' ' . $p['category'] . ' ' . $p['description'] . ' ' . ($p['details'] ?? '')
                );
                return str_contains($haystack, $keyword);
            });
        }

        $products = array_values($products);

        switch ($sort) {
            case 'price_asc':
                usort($products, static fn (array $a, array $b): int => $a['price'] <=> $b['price']);
                break;
            case 'price_desc':
                usort($products, static fn (array $a, array $b): int => $b['price'] <=> $a['price']);
                break;
            case 'name_asc':
                usort($products, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));
                break;
            default:
                break;
        }

        return $products;
    }

    public static function getRelatedProducts(array $product, int $limit = 3): array
    {
        $sameCategory = [];
        $others = [];

        foreach (self::getProducts() as $item) {
            if ($item['id'] === $product['id']) {
                continue;
            }
            if ($item['category_slug'] === $product['category_slug']) {
                $sameCategory[] = $item;
            } else {
                $others[] = $item;
            }
        }

        return array_slice(array_merge($sameCategory, $others), 0, $limit);
    }

    public static function getDefaultUsers(): array
    {
        return [
            [
                'name'     => 'Pelanggan Demo',
                'email'    => 'user@shopease.test',
                'password' => 'password123',
                'role'     => 'customer',
            ],
            [
                'name'     => 'Admin ShopEase',
                'email'    => 'admin@shopease.test',
                'password' => 'admin123',
                'role'     => 'admin',
            ],
        ];
    }
}
