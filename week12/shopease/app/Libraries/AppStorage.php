<?php

namespace App\Libraries;

/**
 * Persistent JSON-backed storage in writable/data/ so users, orders,
 * and product stock survive logout/login across different user roles
 * without requiring external database setup.
 */
class AppStorage
{
    private static function dataDir(): string
    {
        $dir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'data';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir;
    }

    public static function paymentUploadDir(): string
    {
        $dir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'payments';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir;
    }

    private static function readJson(string $filename): ?array
    {
        $path = self::dataDir() . DIRECTORY_SEPARATOR . $filename;
        if (! is_file($path)) {
            return null;
        }

        $raw = file_get_contents($path);
        if ($raw === false) {
            return null;
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : null;
    }

    private static function writeJson(string $filename, array $data): void
    {
        $path = self::dataDir() . DIRECTORY_SEPARATOR . $filename;
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    /**
     * Demo accounts with plaintext hints for the login page ONLY.
     * Actual stored passwords are ALWAYS hashed with PHP's password_hash().
     */
    public static function getDemoAccountHints(): array
    {
        return [
            [
                'name'       => 'Budi Santoso (Customer)',
                'username'   => 'customer',
                'email'      => 'user@shopease.test',
                'password'   => 'password123',
                'role'       => 'customer',
                'role_label' => 'Customer',
                'badge'      => 'bg-secondary',
            ],
            [
                'name'       => 'Siti Rahma (Customer 2)',
                'username'   => 'siti',
                'email'      => 'siti@shopease.test',
                'password'   => 'siti123',
                'role'       => 'customer',
                'role_label' => 'Customer',
                'badge'      => 'bg-secondary',
            ],
            [
                'name'       => 'Raka Pratama (Operator Toko)',
                'username'   => 'operator',
                'email'      => 'operator@shopease.test',
                'password'   => 'operator123',
                'role'       => 'operator',
                'role_label' => 'Operator Toko',
                'badge'      => 'bg-warning text-dark',
            ],
            [
                'name'       => 'Admin ShopEase',
                'username'   => 'admin',
                'email'      => 'admin@shopease.test',
                'password'   => 'admin123',
                'role'       => 'admin',
                'role_label' => 'Administrator',
                'badge'      => 'bg-danger',
            ],
        ];
    }

    public static function getUsers(): array
    {
        $users = self::readJson('users.json');
        if ($users !== null) {
            return $users;
        }

        $now = date('Y-m-d H:i:s');
        $seeded = [
            [
                'id'            => 1,
                'name'          => 'Budi Santoso',
                'username'      => 'customer',
                'email'         => 'user@shopease.test',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'is_active'     => true,
                'created_at'    => $now,
            ],
            [
                'id'            => 2,
                'name'          => 'Siti Rahma',
                'username'      => 'siti',
                'email'         => 'siti@shopease.test',
                'password_hash' => password_hash('siti123', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'is_active'     => true,
                'created_at'    => $now,
            ],
            [
                'id'            => 3,
                'name'          => 'Raka Pratama',
                'username'      => 'operator',
                'email'         => 'operator@shopease.test',
                'password_hash' => password_hash('operator123', PASSWORD_DEFAULT),
                'role'          => 'operator',
                'is_active'     => true,
                'created_at'    => $now,
            ],
            [
                'id'            => 4,
                'name'          => 'Admin ShopEase',
                'username'      => 'admin',
                'email'         => 'admin@shopease.test',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'is_active'     => true,
                'created_at'    => $now,
            ],
        ];

        self::writeJson('users.json', $seeded);

        return $seeded;
    }

    public static function saveUsers(array $users): void
    {
        self::writeJson('users.json', array_values($users));
    }

    public static function findUserByIdentifier(string $identifier): ?array
    {
        $needle = strtolower(trim($identifier));
        foreach (self::getUsers() as $user) {
            if (strtolower($user['email']) === $needle || strtolower($user['username']) === $needle) {
                return $user;
            }
        }

        return null;
    }

    public static function findUserById(int $id): ?array
    {
        foreach (self::getUsers() as $user) {
            if ((int) $user['id'] === $id) {
                return $user;
            }
        }

        return null;
    }

    public static function createUser(string $name, string $username, string $email, string $plainPassword, string $role = 'customer'): array
    {
        $users = self::getUsers();
        $maxId = 0;
        foreach ($users as $u) {
            $maxId = max($maxId, (int) $u['id']);
        }

        $newUser = [
            'id'            => $maxId + 1,
            'name'          => $name,
            'username'      => strtolower($username),
            'email'         => strtolower($email),
            'password_hash' => password_hash($plainPassword, PASSWORD_DEFAULT),
            'role'          => $role,
            'is_active'     => true,
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        $users[] = $newUser;
        self::saveUsers($users);

        return $newUser;
    }

    public static function getOrders(): array
    {
        $orders = self::readJson('orders.json');
        if ($orders !== null) {
            self::ensureSeedProofFiles();
            return $orders;
        }

        self::ensureSeedProofFiles();

        $p1 = StoreData::getProductById(1);
        $p3 = StoreData::getProductById(3);
        $p4 = StoreData::getProductById(4);

        $seededOrders = [
            [
                'code'             => 'SE-20261213-A101',
                'user_id'          => 1,
                'customer_name'    => 'Budi Santoso',
                'customer_email'   => 'user@shopease.test',
                'created_at'       => '13 Des 2026, 10:15 WIB',
                'recipient_name'   => 'Budi Santoso',
                'phone'            => '081234567890',
                'address'          => 'Jl. Teknik Kimia No. 12, Sukolilo, Surabaya',
                'shipping_method'  => 'Reguler (2-3 hari)',
                'payment_method'   => 'Transfer Bank BCA',
                'items'            => [
                    [
                        'product'    => $p1,
                        'qty'        => 1,
                        'line_total' => $p1['price'],
                    ],
                ],
                'subtotal'         => $p1['price'],
                'shipping'         => 15000,
                'total'            => $p1['price'] + 15000,
                'payment_proof'    => 'proof-SE-20261213-A101.png',
                'payment_status'   => 'Menunggu Verifikasi',
                'status'           => 'Menunggu Verifikasi Pembayaran',
                'tracking_number'  => null,
                'verified_by'      => null,
                'verified_at'      => null,
            ],
            [
                'code'             => 'SE-20261213-B202',
                'user_id'          => 2,
                'customer_name'    => 'Siti Rahma',
                'customer_email'   => 'siti@shopease.test',
                'created_at'       => '13 Des 2026, 11:40 WIB',
                'recipient_name'   => 'Siti Rahma',
                'phone'            => '081987654321',
                'address'          => 'Jl. Dharmawangsa No. 45, Gubeng, Surabaya',
                'shipping_method'  => 'Next Day (1 hari)',
                'payment_method'   => 'Transfer Bank Mandiri',
                'items'            => [
                    [
                        'product'    => $p3,
                        'qty'        => 1,
                        'line_total' => $p3['price'],
                    ],
                    [
                        'product'    => $p4,
                        'qty'        => 1,
                        'line_total' => $p4['price'],
                    ],
                ],
                'subtotal'         => $p3['price'] + $p4['price'],
                'shipping'         => 15000,
                'total'            => $p3['price'] + $p4['price'] + 15000,
                'payment_proof'    => 'proof-SE-20261213-B202.png',
                'payment_status'   => 'Terverifikasi',
                'status'           => 'Diproses',
                'tracking_number'  => 'JNE8821049321',
                'verified_by'      => 'Admin ShopEase',
                'verified_at'      => '13 Des 2026, 12:05 WIB',
            ],
        ];

        self::writeJson('orders.json', $seededOrders);

        return $seededOrders;
    }

    public static function saveOrders(array $orders): void
    {
        self::writeJson('orders.json', array_values($orders));
    }

    public static function getOrdersForUser(int $userId): array
    {
        return array_values(array_filter(
            self::getOrders(),
            static fn (array $o): bool => (int) ($o['user_id'] ?? 0) === $userId
        ));
    }

    public static function findOrderByCode(string $code): ?array
    {
        foreach (self::getOrders() as $order) {
            if ($order['code'] === $code) {
                return $order;
            }
        }

        return null;
    }

    public static function getStockOverrides(): array
    {
        return self::readJson('stock.json') ?? [];
    }

    public static function setProductStock(int $productId, int $newStock): void
    {
        $overrides = self::getStockOverrides();
        $overrides[(string) $productId] = max(0, $newStock);
        self::writeJson('stock.json', $overrides);
    }

    /**
     * Generates clean PNG transfer-receipt images inside writable/uploads/payments/
     * (outside public/) for seeded demo orders if they don't exist yet.
     */
    public static function ensureSeedProofFiles(): void
    {
        $dir = self::paymentUploadDir();

        // Protect directory with .htaccess as extra defense-in-depth
        $htaccess = $dir . DIRECTORY_SEPARATOR . '.htaccess';
        if (! is_file($htaccess)) {
            file_put_contents($htaccess, "Deny from all\n");
        }

        $samples = [
            'proof-SE-20261213-A101.png' => [
                'code'   => 'SE-20261213-A101',
                'sender' => 'BUDI SANTOSO',
                'bank'   => 'BCA - 1234-5678-90',
                'amount' => 'Rp 314.000',
                'date'   => '13 Des 2026 10:18 WIB',
                'ref'    => 'TRX-BCA-98234101',
            ],
            'proof-SE-20261213-B202.png' => [
                'code'   => 'SE-20261213-B202',
                'sender' => 'SITI RAHMA',
                'bank'   => 'MANDIRI - 9876-5432-10',
                'amount' => 'Rp 985.000',
                'date'   => '13 Des 2026 11:45 WIB',
                'ref'    => 'TRX-MDR-77412202',
            ],
        ];

        foreach ($samples as $filename => $meta) {
            $target = $dir . DIRECTORY_SEPARATOR . $filename;
            if (is_file($target)) {
                continue;
            }

            if (function_exists('imagecreatetruecolor')) {
                $img = imagecreatetruecolor(620, 420);
                $bg  = imagecolorallocate($img, 248, 250, 252);
                $card = imagecolorallocate($img, 255, 255, 255);
                $border = imagecolorallocate($img, 203, 213, 225);
                $header = imagecolorallocate($img, 13, 110, 253);
                $white  = imagecolorallocate($img, 255, 255, 255);
                $dark   = imagecolorallocate($img, 30, 41, 59);
                $muted  = imagecolorallocate($img, 100, 116, 139);
                $green  = imagecolorallocate($img, 22, 163, 74);

                imagefilledrectangle($img, 0, 0, 620, 420, $bg);
                imagefilledrectangle($img, 24, 24, 596, 396, $card);
                imagerectangle($img, 24, 24, 596, 396, $border);
                imagefilledrectangle($img, 24, 24, 596, 96, $header);

                imagestring($img, 5, 48, 42, 'BUKTI TRANSFER PEMBAYARAN (PRIVAT)', $white);
                imagestring($img, 3, 48, 68, 'ShopEase Official Store - Protected Private Asset', $white);

                imagestring($img, 4, 48, 120, 'Status      : TRANSFER BERHASIL', $green);
                imagestring($img, 4, 48, 155, 'Kode Order  : ' . $meta['code'], $dark);
                imagestring($img, 4, 48, 190, 'Pengirim    : ' . $meta['sender'], $dark);
                imagestring($img, 4, 48, 225, 'Bank Tujuan : ' . $meta['bank'], $dark);
                imagestring($img, 5, 48, 260, 'Nominal     : ' . $meta['amount'], $header);
                imagestring($img, 3, 48, 300, 'Tanggal     : ' . $meta['date'], $muted);
                imagestring($img, 3, 48, 325, 'No. Ref     : ' . $meta['ref'], $muted);
                imagestring($img, 2, 48, 360, 'Disimpan di writable/uploads/payments/ (diluar folder public)', $muted);

                imagepng($img, $target);
                imagedestroy($img);
            } else {
                // Fallback valid 1x1 PNG if GD is unavailable
                $fallbackPng = base64_decode(
                    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
                );
                file_put_contents($target, $fallbackPng);
            }
        }
    }
}
