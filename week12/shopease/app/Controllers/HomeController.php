<?php

namespace App\Controllers;

use App\Libraries\StoreData;

class HomeController extends BaseController
{
    public function index()
    {
        $data = [
            'title'            => 'ShopEase - Online Store',
            'active_menu'      => 'home',
            'categories'       => StoreData::getCategories(),
            'featuredProducts' => StoreData::getFeaturedProducts(),
        ];

        return view('frontend/home', $data);
    }

    public function about()
    {
        $data = [
            'title'       => 'Tentang Kami - ShopEase',
            'active_menu' => 'about',
        ];

        return view('frontend/about', $data);
    }

    public function contact()
    {
        $data = [
            'title'       => 'Kontak - ShopEase',
            'active_menu' => 'contact',
        ];

        return view('frontend/contact', $data);
    }

    public function sendContact()
    {
        $name    = trim((string) $this->request->getPost('name'));
        $email   = trim((string) $this->request->getPost('email'));
        $message = trim((string) $this->request->getPost('message'));

        if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Mohon lengkapi nama, email yang valid, dan pesan Anda.');
        }

        return redirect()->to(base_url('contact'))
            ->with('success', 'Terima kasih, ' . $name . '! Pesan Anda telah kami terima dan tim ShopEase akan segera menghubungi Anda.');
    }
}
