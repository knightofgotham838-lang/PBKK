<?php

namespace App\Controllers;

use App\Libraries\AppStorage;
use App\Libraries\StoreData;

class CartController extends BaseController
{
    private function getCartItemsWithDetails(): array
    {
        $cart     = session()->get('cart') ?? [];
        $items    = [];
        $subtotal = 0;

        foreach ($cart as $productId => $qty) {
            $product = StoreData::getProductById((int) $productId);
            if ($product === null || $product['stock'] <= 0) {
                continue;
            }
            $quantity  = max(1, min((int) $qty, $product['stock']));
            $lineTotal = $product['price'] * $quantity;
            $subtotal += $lineTotal;

            $items[] = [
                'product'    => $product,
                'qty'        => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        return [
            'items'    => $items,
            'subtotal' => $subtotal,
            'shipping' => $subtotal > 0 ? 15000 : 0,
            'total'    => $subtotal > 0 ? $subtotal + 15000 : 0,
        ];
    }

    public function index()
    {
        $summary = $this->getCartItemsWithDetails();

        $data = [
            'title'       => 'Keranjang Belanja - ShopEase',
            'active_menu' => 'cart',
            'items'       => $summary['items'],
            'subtotal'    => $summary['subtotal'],
            'shipping'    => $summary['shipping'],
            'total'       => $summary['total'],
        ];

        return view('frontend/cart', $data);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $qty       = max(1, (int) ($this->request->getPost('qty') ?? 1));
        $buyNow    = (bool) $this->request->getPost('buy_now');

        $product = StoreData::getProductById($productId);
        if ($product === null) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        if ($product['stock'] <= 0) {
            return redirect()->back()->with('error', 'Stok produk sedang habis.');
        }

        $cart       = session()->get('cart') ?? [];
        $currentQty = (int) ($cart[$productId] ?? 0);
        $newQty     = min($product['stock'], $currentQty + $qty);

        $cart[$productId] = $newQty;
        session()->set('cart', $cart);

        if ($buyNow) {
            return redirect()->to(base_url('checkout'))
                ->with('success', $product['name'] . ' ditambahkan ke keranjang. Silakan selesaikan checkout.');
        }

        return redirect()->back()
            ->with('success', $product['name'] . ' (' . $qty . ' item) berhasil ditambahkan ke keranjang.');
    }

    public function update()
    {
        $productId = (int) $this->request->getPost('product_id');
        $qty       = (int) $this->request->getPost('qty');

        $product = StoreData::getProductById($productId);
        if ($product === null) {
            return redirect()->to(base_url('cart'))->with('error', 'Produk tidak ditemukan.');
        }

        $cart = session()->get('cart') ?? [];

        if ($qty <= 0) {
            unset($cart[$productId]);
            session()->set('cart', $cart);
            return redirect()->to(base_url('cart'))->with('info', $product['name'] . ' dihapus dari keranjang.');
        }

        $cart[$productId] = min($product['stock'], $qty);
        session()->set('cart', $cart);

        return redirect()->to(base_url('cart'))->with('success', 'Jumlah ' . $product['name'] . ' diperbarui.');
    }

    public function remove($id = null)
    {
        $productId = (int) $id;
        $cart      = session()->get('cart') ?? [];

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->set('cart', $cart);
        }

        return redirect()->to(base_url('cart'))->with('info', 'Produk dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->remove('cart');
        return redirect()->to(base_url('cart'))->with('info', 'Keranjang belanja dikosongkan.');
    }

    public function checkout()
    {
        $summary = $this->getCartItemsWithDetails();

        if (empty($summary['items'])) {
            return redirect()->to(base_url('cart'))
                ->with('warning', 'Keranjang belanja Anda masih kosong. Pilih produk terlebih dahulu.');
        }

        $data = [
            'title'       => 'Checkout - ShopEase',
            'active_menu' => 'cart',
            'items'       => $summary['items'],
            'subtotal'    => $summary['subtotal'],
            'shipping'    => $summary['shipping'],
            'total'       => $summary['total'],
            'user'        => session()->get('user'),
        ];

        return view('frontend/checkout', $data);
    }

    public function processCheckout()
    {
        $summary = $this->getCartItemsWithDetails();

        if (empty($summary['items'])) {
            return redirect()->to(base_url('cart'))
                ->with('warning', 'Keranjang belanja Anda kosong.');
        }

        $recipientName  = trim((string) $this->request->getPost('recipient_name'));
        $phone          = trim((string) $this->request->getPost('phone'));
        $address        = trim((string) $this->request->getPost('address'));
        $shippingMethod = trim((string) ($this->request->getPost('shipping_method') ?? 'Reguler (2-3 hari)'));
        $paymentMethod  = trim((string) ($this->request->getPost('payment_method') ?? 'Transfer Bank BCA'));

        if ($recipientName === '' || $phone === '' || $address === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Mohon lengkapi nama penerima, nomor telepon, dan alamat pengiriman.');
        }

        $user      = session()->get('user');
        $orderCode = 'SE-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $order = [
            'code'            => $orderCode,
            'user_id'         => (int) $user['id'],
            'customer_name'   => $user['name'],
            'customer_email'  => $user['email'],
            'created_at'      => date('d M Y, H:i') . ' WIB',
            'recipient_name'  => $recipientName,
            'phone'           => $phone,
            'address'         => $address,
            'shipping_method' => $shippingMethod,
            'payment_method'  => $paymentMethod,
            'items'           => $summary['items'],
            'subtotal'        => $summary['subtotal'],
            'shipping'        => $summary['shipping'],
            'total'           => $summary['total'],
            'payment_proof'   => null,
            'payment_status'  => 'Belum Diunggah',
            'status'          => 'Menunggu Pembayaran',
            'tracking_number' => null,
            'verified_by'     => null,
            'verified_at'     => null,
        ];

        $orders = AppStorage::getOrders();
        array_unshift($orders, $order);
        AppStorage::saveOrders($orders);
        session()->remove('cart');

        return redirect()->to(base_url('orders'))
            ->with('success', 'Pesanan ' . $orderCode . ' berhasil dibuat! Silakan unggah bukti transfer agar dapat diverifikasi Administrator.');
    }

    public function orders()
    {
        $user   = session()->get('user');
        $orders = AppStorage::getOrdersForUser((int) $user['id']);

        $data = [
            'title'           => 'Pesanan Saya - ShopEase',
            'active_menu'     => 'orders',
            'orders'          => $orders,
            'user'            => $user,
            'sessionSecurity' => session()->get('session_security'),
        ];

        return view('frontend/orders', $data);
    }

    public function uploadProof($code = null)
    {
        $user   = session()->get('user');
        $orders = AppStorage::getOrders();
        $found  = null;
        $idx    = null;

        foreach ($orders as $i => $order) {
            if ($order['code'] === $code) {
                $found = $order;
                $idx   = $i;
                break;
            }
        }

        if ($found === null) {
            return redirect()->to(base_url('orders'))->with('error', 'Pesanan tidak ditemukan.');
        }

        // Strict ownership check on server
        if ((int) ($found['user_id'] ?? 0) !== (int) $user['id']) {
            return $this->response->setStatusCode(403)->setBody(view('errors/forbidden', [
                'title'          => '403 Akses Ditolak - ShopEase',
                'reason_title'   => 'Akses Pesanan Orang Lain Ditolak',
                'reason_message' => 'Anda tidak diizinkan mengunggah bukti transfer untuk pesanan milik pelanggan lain.',
                'requested_path' => '/orders/upload-proof/' . $code,
                'current_user'   => $user,
                'current_role'   => 'Customer',
                'required_roles' => 'Pemilik Pesanan',
                'guard_type'     => 'Validasi Kepemilikan Pesanan',
            ]));
        }

        $file = $this->request->getFile('payment_proof');
        if ($file === null || ! $file->isValid()) {
            return redirect()->to(base_url('orders'))
                ->with('error', 'Pilih file bukti transfer (JPG/PNG/WEBP, maks 2MB) terlebih dahulu.');
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $ext        = strtolower((string) $file->guessExtension());
        if (! in_array($ext, $allowedExt, true)) {
            return redirect()->to(base_url('orders'))
                ->with('error', 'Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->to(base_url('orders'))
                ->with('error', 'Ukuran file maksimal 2MB.');
        }

        $uploadDir = AppStorage::paymentUploadDir();
        $newName   = 'proof-' . preg_replace('/[^A-Za-z0-9\-]/', '', (string) $code) . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $newName);

        $orders[$idx]['payment_proof']  = $newName;
        $orders[$idx]['payment_status'] = 'Menunggu Verifikasi';
        $orders[$idx]['status']         = 'Menunggu Verifikasi Pembayaran';

        AppStorage::saveOrders($orders);

        return redirect()->to(base_url('orders'))
            ->with('success', 'Bukti transfer pesanan ' . $code . ' berhasil disimpan secara privat di writable/uploads/payments/ dan menunggu verifikasi Administrator.');
    }
}
