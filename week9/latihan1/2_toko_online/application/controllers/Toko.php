<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Toko extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(['product_model', 'order_model']);
    }

    public function index() {
        $data['products'] = $this->product_model->getAll();
        $this->load->view('toko/header');
        $this->load->view('toko/katalog', $data);
        $this->load->view('toko/footer');
    }

    public function tambah_keranjang($id) {
        $p = $this->product_model->getById($id);
        if (!$p) show_404();
        $this->cart->insert([
            'id'    => $p->product_id,
            'qty'   => 1,
            'price' => $p->price,
            'name'  => $p->name
        ]);
        redirect('toko/keranjang');
    }

    public function keranjang() {
        $this->load->view('toko/header');
        $this->load->view('toko/keranjang');
        $this->load->view('toko/footer');
    }

    public function hapus_keranjang() {
        $this->cart->destroy();
        redirect('toko');
    }

    public function checkout() {
        if ($this->cart->total_items() == 0) redirect('toko');
        if ($this->input->post()) {
            $order_id = $this->order_model->createOrder(
                $this->input->post('customer_name'),
                $this->input->post('phone'),
                $this->input->post('address'),
                $this->cart->contents(),
                $this->cart->total()
            );
            if ($order_id) {
                $this->cart->destroy();
                $this->session->set_flashdata('success', "Pesanan #$order_id berhasil dibuat!");
                redirect('toko');
            }
        }
        $this->load->view('toko/header');
        $this->load->view('toko/checkout');
        $this->load->view('toko/footer');
    }
}
