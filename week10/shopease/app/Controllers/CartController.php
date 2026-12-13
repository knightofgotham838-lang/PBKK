<?php

namespace App\Controllers;

use App\Libraries\StoreData;

class CartController extends BaseController
{
    private function getCartItemsWithDetails(): array
    {
        $cart  = session()->get('cart') ?? [];
        $items = [];
        $subtotal = 0;

        foreach ($cart as $productId => $qty) {
            $product = StoreData::getProductById((int) $productId);
            if ($product === null) {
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

        $orderCode = 'SE-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $order = [
            'code'            => $orderCode,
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
            'status'          => 'Menunggu Pembayaran',
            'tracking_number' => null,
        ];

        $orders = session()->get('orders') ?? [];
        array_unshift($orders, $order);
        session()->set('orders', $orders);
        session()->remove('cart');

        return redirect()->to(base_url('orders'))
            ->with('success', 'Pesanan ' . $orderCode . ' berhasil dibuat! Anda dapat mengonfirmasi pembayaran dan melacak pengiriman di sini.');
    }

    public function orders()
    {
        $orders = session()->get('orders') ?? [];

        $data = [
            'title'       => 'Pesanan Saya - ShopEase',
            'active_menu' => 'orders',
            'orders'      => $orders,
        ];

        return view('frontend/orders', $data);
    }

    public function confirmPayment($code = null)
    {
        $orders  = session()->get('orders') ?? [];
        $updated = false;

        foreach ($orders as &$order) {
            if ($order['code'] === $code) {
                $order['status']          = 'Dikirim';
                $order['tracking_number'] = 'JNE' . random_int(1000000000, 9999999999);
                $updated                  = true;
                break;
            }
        }
        unset($order);

        if (!$updated) {
            return redirect()->to(base_url('orders'))->with('error', 'Pesanan tidak ditemukan.');
        }

        session()->set('orders', $orders);

        return redirect()->to(base_url('orders'))
            ->with('success', 'Pembayaran untuk pesanan ' . $code . ' terverifikasi. Pesanan sedang dikirim!');
    }
}
