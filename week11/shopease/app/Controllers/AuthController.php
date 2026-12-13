<?php

namespace App\Controllers;

use App\Libraries\AppStorage;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('is_logged_in') && session()->get('user')) {
            $role = session()->get('user')['role'] ?? 'customer';
            $target = in_array($role, ['admin', 'operator'], true) ? base_url('admin') : base_url('/');

            return redirect()->to($target)
                ->with('info', 'Anda sudah masuk sebagai ' . session()->get('user')['name'] . '.');
        }

        $data = [
            'title'       => 'Masuk - ShopEase',
            'active_menu' => 'login',
            'demoUsers'   => AppStorage::getDemoAccountHints(),
        ];

        return view('frontend/login', $data);
    }

    public function attemptLogin()
    {
        $identifier = trim((string) $this->request->getPost('identifier'));
        $password   = (string) $this->request->getPost('password');

        if ($identifier === '' || $password === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Email/username dan kata sandi wajib diisi.');
        }

        $user = AppStorage::findUserByIdentifier($identifier);

        if ($user === null || ! password_verify($password, (string) ($user['password_hash'] ?? ''))) {
            return redirect()->back()->withInput()
                ->with('error', 'Email/username atau kata sandi tidak sesuai.');
        }

        if (empty($user['is_active'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Akun Anda sedang dinonaktifkan oleh Administrator.');
        }

        $session = session();
        $oldSessionId = session_id();

        // Regenerate session ID immediately on login to prevent Session Fixation attacks
        $session->regenerate(true);
        $newSessionId = session_id();

        $session->set([
            'is_logged_in' => true,
            'user'         => [
                'id'       => (int) $user['id'],
                'name'     => $user['name'],
                'username' => $user['username'],
                'email'    => $user['email'],
                'role'     => $user['role'],
            ],
            'session_security' => [
                'old_id_prefix'  => substr((string) $oldSessionId, 0, 8) . '...',
                'new_id_prefix'  => substr((string) $newSessionId, 0, 8) . '...',
                'regenerated_at' => date('d M Y, H:i:s') . ' WIB',
                'auth_method'    => 'Session-Based Auth (password_verify + session_regenerate)',
            ],
        ]);

        $intendedUrl = $session->get('intended_url');
        $session->remove('intended_url');

        $roleLabel = match ($user['role']) {
            'admin'    => 'Administrator',
            'operator' => 'Operator Toko',
            default    => 'Customer',
        };

        $welcomeMsg = 'Selamat datang, ' . $user['name'] . ' (' . $roleLabel . ')! Session ID berhasil diregenerasi.';

        if (in_array($user['role'], ['admin', 'operator'], true)) {
            $redirectTo = ($intendedUrl && str_contains($intendedUrl, '/admin'))
                ? $intendedUrl
                : base_url('admin');

            return redirect()->to($redirectTo)->with('success', $welcomeMsg);
        }

        $redirectTo = ($intendedUrl && ! str_contains($intendedUrl, '/admin'))
            ? $intendedUrl
            : base_url('orders');

        return redirect()->to($redirectTo)->with('success', $welcomeMsg);
    }

    public function register()
    {
        if (session()->get('is_logged_in') && session()->get('user')) {
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title'       => 'Daftar Akun - ShopEase',
            'active_menu' => 'login',
        ];

        return view('frontend/register', $data);
    }

    public function attemptRegister()
    {
        $name            = trim((string) $this->request->getPost('name'));
        $username        = strtolower(trim((string) $this->request->getPost('username')));
        $email           = strtolower(trim((string) $this->request->getPost('email')));
        $password        = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');

        if ($name === '' || $username === '' || $email === '' || $password === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if (! preg_match('/^[a-z0-9_]{3,24}$/', $username)) {
            return redirect()->back()->withInput()
                ->with('error', 'Username harus 3–24 karakter dan hanya boleh huruf kecil, angka, atau underscore (_).');
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()
                ->with('error', 'Format email tidak valid.');
        }

        if (strlen($password) < 6) {
            return redirect()->back()->withInput()
                ->with('error', 'Kata sandi minimal 6 karakter.');
        }

        if ($password !== $passwordConfirm) {
            return redirect()->back()->withInput()
                ->with('error', 'Konfirmasi kata sandi tidak cocok.');
        }

        foreach (AppStorage::getUsers() as $existingUser) {
            if (strtolower($existingUser['email']) === $email) {
                return redirect()->back()->withInput()
                    ->with('error', 'Email tersebut sudah terdaftar. Silakan masuk.');
            }
            if (strtolower($existingUser['username']) === $username) {
                return redirect()->back()->withInput()
                    ->with('error', 'Username tersebut sudah digunakan. Pilih username lain.');
            }
        }

        // Role always forced to 'customer' on public registration
        $newUser = AppStorage::createUser($name, $username, $email, $password, 'customer');

        $session = session();
        $oldSessionId = session_id();
        $session->regenerate(true);
        $newSessionId = session_id();

        $session->set([
            'is_logged_in' => true,
            'user'         => [
                'id'       => (int) $newUser['id'],
                'name'     => $newUser['name'],
                'username' => $newUser['username'],
                'email'    => $newUser['email'],
                'role'     => $newUser['role'],
            ],
            'session_security' => [
                'old_id_prefix'  => substr((string) $oldSessionId, 0, 8) . '...',
                'new_id_prefix'  => substr((string) $newSessionId, 0, 8) . '...',
                'regenerated_at' => date('d M Y, H:i:s') . ' WIB',
                'auth_method'    => 'Session-Based Auth (password_hash + session_regenerate)',
            ],
        ]);

        return redirect()->to(base_url('orders'))
            ->with('success', 'Akun berhasil didaftarkan dengan password_hash() & session diregenerasi! Selamat datang, ' . $name . '.');
    }

    public function logout()
    {
        $session = session();
        $session->remove(['is_logged_in', 'user', 'session_security', 'cart', 'intended_url']);
        $session->regenerate(true);

        return redirect()->to(base_url('login'))
            ->with('info', 'Anda telah keluar. Sesi autentikasi di server telah dihapus dan diregenerasi.');
    }
}
