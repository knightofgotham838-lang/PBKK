<?php

namespace App\Controllers;

use App\Libraries\AppStorage;

class PaymentProofController extends BaseController
{
    /**
     * Serve private transfer proof from writable/uploads/payments/ (outside public/).
     * Access is strictly validated on the server:
     * - Allowed: order owner (matching user_id), operator, or admin.
     * - Denied (403): any other customer.
     */
    public function show(?string $orderCode = null)
    {
        $sessionUser = session()->get('user');
        if (! is_array($sessionUser) || empty($sessionUser['id'])) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses bukti transfer.');
        }

        $order = AppStorage::findOrderByCode((string) $orderCode);
        if ($order === null) {
            return $this->response->setStatusCode(404)->setBody('Pesanan tidak ditemukan.');
        }

        $role      = strtolower((string) ($sessionUser['role'] ?? ''));
        $isStaff   = in_array($role, ['admin', 'operator'], true);
        $isOwner   = ((int) ($order['user_id'] ?? 0) === (int) $sessionUser['id']);

        if (! $isStaff && ! $isOwner) {
            $roleLabels = [
                'customer' => 'Customer',
                'operator' => 'Operator Toko',
                'admin'    => 'Administrator',
            ];

            $html = view('errors/forbidden', [
                'title'          => '403 Proteksi Aset Privat - ShopEase',
                'reason_title'   => 'Akses Aset Privat Ditolak (Bukti Transfer)',
                'reason_message' => 'Bukti transfer pesanan ' . $order['code'] . ' disimpan secara privat di writable/uploads/payments/ dan hanya boleh diakses oleh pemilik pesanan, Operator Toko, atau Administrator.',
                'requested_path' => '/payments/proof/' . $order['code'],
                'current_user'   => $sessionUser,
                'current_role'   => $roleLabels[$role] ?? ucfirst($role),
                'required_roles' => 'Pemilik Pesanan (' . $order['customer_name'] . ') / Operator Toko / Administrator',
                'guard_type'     => 'Proteksi Aset Privat',
            ]);

            return $this->response->setStatusCode(403)->setBody($html);
        }

        $filename = basename((string) ($order['payment_proof'] ?? ''));
        if ($filename === '') {
            return $this->response->setStatusCode(404)->setBody('Bukti transfer belum diunggah untuk pesanan ini.');
        }

        $baseDir  = realpath(AppStorage::paymentUploadDir());
        $filePath = $baseDir !== false ? realpath($baseDir . DIRECTORY_SEPARATOR . $filename) : false;

        if ($baseDir === false || $filePath === false || ! str_starts_with($filePath, $baseDir) || ! is_file($filePath)) {
            return $this->response->setStatusCode(404)->setBody('File bukti transfer tidak ditemukan di penyimpanan privat.');
        }

        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
        $content  = file_get_contents($filePath);

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', $mimeType)
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'private, no-store, no-cache, must-revalidate')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($content);
    }
}
