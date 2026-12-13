<?php

namespace App\Controllers;

use App\Libraries\StoreData;

class AuthController extends BaseController
{
    private function getAllUsers(): array
    {
        $defaultUsers    = StoreData::getDefaultUsers();
        $registeredUsers = session()->get('registered_users') ?? [];

        return array_merge($defaultUsers, $registeredUsers);
    }

    public function login()
    {
        if (session()->get('user')) {
            return redirect()->to(base_url('/'))
                ->with('info', 'Anda sudah masuk sebagai ' . session()->get('user')['name'] . '.');
        }

        $data = [
            'title'       => 'Masuk - ShopEase',
            'active_menu' => 'login',
            'demoUsers'   => StoreData::getDefaultUsers(),
        ];

        return view('frontend/login', $data);
    }

    public function attemptLogin()
    {
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Email dan kata sandi wajib diisi.');
        }

        foreach ($this->getAllUsers() as $user) {
            if (strtolower($user['email']) === $email && $user['password'] === $password) {
                session()->set('user', [
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'role'  => $user['role'],
                ]);

                return redirect()->to(base_url('/'))
                    ->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
            }
        }

        return redirect()->back()->withInput()
            ->with('error', 'Email atau kata sandi tidak sesuai. Gunakan akun demo atau daftar akun baru.');
    }

    public function register()
    {
        if (session()->get('user')) {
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
        $email           = strtolower(trim((string) $this->request->getPost('email')));
        $password        = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');

        if ($name === '' || $email === '' || $password === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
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

        foreach ($this->getAllUsers() as $existingUser) {
            if (strtolower($existingUser['email']) === $email) {
                return redirect()->back()->withInput()
                    ->with('error', 'Email tersebut sudah terdaftar. Silakan masuk.');
            }
        }

        $newUser = [
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
            'role'     => 'customer',
        ];

        $registeredUsers   = session()->get('registered_users') ?? [];
        $registeredUsers[] = $newUser;
        session()->set('registered_users', $registeredUsers);

        session()->set('user', [
            'name'  => $newUser['name'],
            'email' => $newUser['email'],
            'role'  => $newUser['role'],
        ]);

        return redirect()->to(base_url('/'))
            ->with('success', 'Akun berhasil dibuat! Selamat berbelanja, ' . $name . '.');
    }

    public function logout()
    {
        session()->remove('user');
        return redirect()->to(base_url('/'))
            ->with('info', 'Anda telah keluar dari akun ShopEase.');
    }
}
