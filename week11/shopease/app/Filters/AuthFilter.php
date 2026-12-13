<?php

namespace App\Filters;

use App\Libraries\AppStorage;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Custom server-side Authentication & RBAC Filter.
 *
 * Usage in Routes:
 * - 'auth'                -> must be logged in (any role)
 * - 'auth:customer'       -> must have role 'customer'
 * - 'auth:operator,admin' -> must have role 'operator' or 'admin'
 * - 'auth:admin'          -> must have role 'admin' only
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $isLoggedIn = (bool) $session->get('is_logged_in');
        $sessionUser = $session->get('user');

        if (! $isLoggedIn || ! is_array($sessionUser) || empty($sessionUser['id'])) {
            $intendedUrl = current_url();
            if ($request->getMethod() === 'GET') {
                $session->set('intended_url', $intendedUrl);
            }

            return redirect()->to(base_url('login'))
                ->with('error', 'Akses ditolak: Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
        }

        // Re-verify account state & role from server storage on every protected request
        $freshUser = AppStorage::findUserById((int) $sessionUser['id']);
        if ($freshUser === null || empty($freshUser['is_active'])) {
            $session->destroy();
            return redirect()->to(base_url('login'))
                ->with('error', 'Sesi Anda telah diakhiri karena akun tidak aktif atau tidak ditemukan.');
        }

        // Keep session role synced with latest server-side record
        if ($sessionUser['role'] !== $freshUser['role'] || $sessionUser['name'] !== $freshUser['name']) {
            $sessionUser['role'] = $freshUser['role'];
            $sessionUser['name'] = $freshUser['name'];
            $session->set('user', $sessionUser);
        }

        // Role-Based Access Control (RBAC) check
        if (! empty($arguments)) {
            $allowedRoles = array_map(
                static fn (string $r): string => strtolower(trim($r)),
                $arguments
            );

            $userRole = strtolower((string) $freshUser['role']);

            if (! in_array($userRole, $allowedRoles, true)) {
                $roleLabels = [
                    'customer' => 'Customer',
                    'operator' => 'Operator Toko',
                    'admin'    => 'Administrator',
                ];

                $requiredLabels = array_map(
                    static fn (string $r): string => $roleLabels[$r] ?? ucfirst($r),
                    $allowedRoles
                );

                $html = view('errors/forbidden', [
                    'title'          => '403 Akses Ditolak - ShopEase',
                    'reason_title'   => 'Otorisasi Ditolak oleh AuthFilter (RBAC)',
                    'reason_message' => 'Role akun Anda (' . ($roleLabels[$userRole] ?? $userRole) . ') tidak memiliki hak akses ke halaman ini.',
                    'requested_path' => '/' . ltrim($request->getUri()->getPath(), '/'),
                    'current_user'   => $freshUser,
                    'current_role'   => $roleLabels[$userRole] ?? $userRole,
                    'required_roles' => implode(' / ', $requiredLabels),
                    'guard_type'     => 'AuthFilter RBAC',
                ]);

                return service('response')
                    ->setStatusCode(403)
                    ->setBody($html);
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing required
    }
}
