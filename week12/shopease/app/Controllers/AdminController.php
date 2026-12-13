<?php

namespace App\Controllers;

use App\Libraries\AppStorage;
use App\Libraries\StoreData;
use App\Models\ProductModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $orders   = AppStorage::getOrders();
        $products = StoreData::getProducts();
        $users    = AppStorage::getUsers();

        $pendingVerification = 0;
        $shippedCount        = 0;
        foreach ($orders as $order) {
            if (($order['payment_status'] ?? '') === 'Menunggu Verifikasi') {
                $pendingVerification++;
            }
            if (($order['status'] ?? '') === 'Dikirim') {
                $shippedCount++;
            }
        }

        $lowStockCount = 0;
        foreach ($products as $p) {
            if ($p['stock'] <= 10) {
                $lowStockCount++;
            }
        }

        $customerCount = count(array_filter(
            $users,
            static fn (array $u): bool => $u['role'] === 'customer'
        ));

        return view('admin/dashboard', [
            'title'               => 'Dashboard Admin - ShopEase',
            'active_admin'        => 'dashboard',
            'user'                => session()->get('user'),
            'sessionSecurity'     => session()->get('session_security'),
            'totalOrders'         => count($orders),
            'totalProducts'       => count($products),
            'pendingVerification' => $pendingVerification,
            'shippedCount'        => $shippedCount,
            'lowStockCount'       => $lowStockCount,
            'customerCount'       => $customerCount,
            'recentOrders'        => array_slice($orders, 0, 5),
        ]);
    }

    public function orders()
    {
        return view('admin/orders', [
            'title'        => 'Daftar Pesanan - Panel Admin ShopEase',
            'active_admin' => 'orders',
            'user'         => session()->get('user'),
            'orders'       => AppStorage::getOrders(),
        ]);
    }

    public function shipments()
    {
        return view('admin/shipments', [
            'title'        => 'Manajemen Pengiriman - Panel Admin ShopEase',
            'active_admin' => 'shipments',
            'user'         => session()->get('user'),
            'orders'       => AppStorage::getOrders(),
        ]);
    }

    public function updateShipment(?string $code = null)
    {
        $trackingNumber = trim((string) $this->request->getPost('tracking_number'));
        $status         = trim((string) $this->request->getPost('status'));

        $allowedStatuses = ['Diproses', 'Dikirim', 'Selesai'];
        if (! in_array($status, $allowedStatuses, true)) {
            return redirect()->to(base_url('admin/shipments'))
                ->with('error', 'Status pengiriman tidak valid.');
        }

        $orders  = AppStorage::getOrders();
        $updated = false;

        foreach ($orders as &$order) {
            if ($order['code'] === $code) {
                $order['status'] = $status;
                if ($trackingNumber !== '') {
                    $order['tracking_number'] = strtoupper($trackingNumber);
                } elseif ($status === 'Dikirim' && empty($order['tracking_number'])) {
                    $order['tracking_number'] = 'JNE' . random_int(1000000000, 9999999999);
                }
                $updated = true;
                break;
            }
        }
        unset($order);

        if (! $updated) {
            return redirect()->to(base_url('admin/shipments'))->with('error', 'Pesanan tidak ditemukan.');
        }

        AppStorage::saveOrders($orders);

        return redirect()->to(base_url('admin/shipments'))
            ->with('success', 'Pengiriman pesanan ' . $code . ' berhasil diperbarui menjadi "' . $status . '".');
    }

    public function stock()
    {
        return view('admin/stock', [
            'title'        => 'Manajemen Stok - Panel Admin ShopEase',
            'active_admin' => 'stock',
            'user'         => session()->get('user'),
            'products'     => StoreData::getProducts(),
        ]);
    }

    public function updateStock($id = null)
    {
        $productId = (int) $id;
        $newStock  = (int) $this->request->getPost('stock');

        $product = StoreData::getProductById($productId);
        if ($product === null) {
            return redirect()->to(base_url('admin/stock'))->with('error', 'Produk tidak ditemukan.');
        }

        if ($newStock < 0 || $newStock > 9999) {
            return redirect()->to(base_url('admin/stock'))->with('error', 'Jumlah stok harus antara 0 hingga 9999.');
        }

        (new ProductModel())->updateStock($productId, $newStock);
        AppStorage::setProductStock($productId, $newStock);

        return redirect()->to(base_url('admin/stock'))
            ->with('success', 'Stok "' . $product['name'] . '" berhasil diperbarui menjadi ' . $newStock . ' unit.');
    }

    // === ADMIN ONLY (Protected by auth:admin in Routes) ===

    public function payments()
    {
        return view('admin/payments', [
            'title'        => 'Verifikasi Pembayaran (Admin) - ShopEase',
            'active_admin' => 'payments',
            'user'         => session()->get('user'),
            'orders'       => AppStorage::getOrders(),
        ]);
    }

    public function verifyPayment(?string $code = null)
    {
        $decision = strtolower(trim((string) $this->request->getPost('decision')));
        if (! in_array($decision, ['approve', 'reject'], true)) {
            return redirect()->to(base_url('admin/payments'))->with('error', 'Aksi verifikasi tidak valid.');
        }

        $admin   = session()->get('user');
        $orders  = AppStorage::getOrders();
        $updated = false;

        foreach ($orders as &$order) {
            if ($order['code'] === $code) {
                if ($decision === 'approve') {
                    $order['payment_status'] = 'Terverifikasi';
                    $order['status']         = 'Diproses';
                } else {
                    $order['payment_status'] = 'Ditolak';
                    $order['status']         = 'Pembayaran Ditolak';
                }
                $order['verified_by'] = $admin['name'] ?? 'Administrator';
                $order['verified_at'] = date('d M Y, H:i') . ' WIB';
                $updated = true;
                break;
            }
        }
        unset($order);

        if (! $updated) {
            return redirect()->to(base_url('admin/payments'))->with('error', 'Pesanan tidak ditemukan.');
        }

        AppStorage::saveOrders($orders);

        $msg = $decision === 'approve'
            ? 'Pembayaran pesanan ' . $code . ' berhasil DIVERIFIKASI oleh Administrator.'
            : 'Pembayaran pesanan ' . $code . ' DITOLAK. Pelanggan perlu mengunggah ulang bukti transfer.';

        return redirect()->to(base_url('admin/payments'))->with('success', $msg);
    }

    public function customers()
    {
        return view('admin/customers', [
            'title'        => 'Pengelolaan Pelanggan & Pengguna (Admin) - ShopEase',
            'active_admin' => 'customers',
            'user'         => session()->get('user'),
            'users'        => AppStorage::getUsers(),
        ]);
    }

    public function toggleCustomerStatus($id = null)
    {
        $targetId    = (int) $id;
        $currentUser = session()->get('user');

        if ($targetId === (int) ($currentUser['id'] ?? 0)) {
            return redirect()->to(base_url('admin/customers'))
                ->with('error', 'Anda tidak dapat menonaktifkan akun Administrator yang sedang digunakan.');
        }

        $users   = AppStorage::getUsers();
        $updated = null;

        foreach ($users as &$u) {
            if ((int) $u['id'] === $targetId) {
                $u['is_active'] = empty($u['is_active']);
                $updated = $u;
                break;
            }
        }
        unset($u);

        if ($updated === null) {
            return redirect()->to(base_url('admin/customers'))->with('error', 'Pengguna tidak ditemukan.');
        }

        AppStorage::saveUsers($users);

        $stateLabel = ! empty($updated['is_active']) ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->to(base_url('admin/customers'))
            ->with('success', 'Akun ' . $updated['name'] . ' (@' . $updated['username'] . ') berhasil ' . $stateLabel . '.');
    }

    public function updateUserRole($id = null)
    {
        $targetId    = (int) $id;
        $newRole     = strtolower(trim((string) $this->request->getPost('role')));
        $currentUser = session()->get('user');

        if (! in_array($newRole, ['customer', 'operator', 'admin'], true)) {
            return redirect()->to(base_url('admin/customers'))->with('error', 'Role tidak valid.');
        }

        if ($targetId === (int) ($currentUser['id'] ?? 0) && $newRole !== 'admin') {
            return redirect()->to(base_url('admin/customers'))
                ->with('error', 'Anda tidak dapat menurunkan role akun Administrator Anda sendiri.');
        }

        $users   = AppStorage::getUsers();
        $updated = null;

        foreach ($users as &$u) {
            if ((int) $u['id'] === $targetId) {
                $u['role'] = $newRole;
                $updated   = $u;
                break;
            }
        }
        unset($u);

        if ($updated === null) {
            return redirect()->to(base_url('admin/customers'))->with('error', 'Pengguna tidak ditemukan.');
        }

        AppStorage::saveUsers($users);

        return redirect()->to(base_url('admin/customers'))
            ->with('success', 'Role akun ' . $updated['name'] . ' diubah menjadi "' . $newRole . '".');
    }
}
