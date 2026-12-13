<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
    public function index() {
        $data['judul'] = 'Beranda';
        $this->load->view('welcome_message', $data);
    }

    public function about() {
        $data['judul'] = 'Tentang Kami';
        $this->load->view('about', $data);
    }

    public function contact() {
        $data['judul'] = 'Kontak';
        $this->load->view('contact', $data);
    }
}
