<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(['auth_model', 'product_model']);
        $this->auth_model->checkAdmin();
    }

    public function index() {
        $data['products'] = $this->product_model->getAll();
        $this->load->view('admin/header');
        $this->load->view('admin/produk_list', $data);
        $this->load->view('admin/footer');
    }

    public function tambah() {
        if ($this->input->post()) {
            $id = uniqid('sku_');
            $image = 'default.jpg';
            if (!empty($_FILES['image']['name'])) {
                $config = [
                    'upload_path'   => './upload/product/',
                    'allowed_types' => 'jpg|jpeg|png',
                    'file_name'     => $id,
                    'overwrite'     => true,
                    'max_size'      => 2048
                ];
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('image')) {
                    $image = $this->upload->data('file_name');
                }
            }
            $this->product_model->save([
                'product_id'  => $id,
                'name'        => $this->input->post('name'),
                'category'    => $this->input->post('category'),
                'price'       => $this->input->post('price'),
                'stock'       => $this->input->post('stock'),
                'image'       => $image,
                'description' => $this->input->post('description')
            ]);
            redirect('admin/produk');
        }
        $this->load->view('admin/header');
        $this->load->view('admin/produk_form');
        $this->load->view('admin/footer');
    }

    public function hapus($id) {
        $this->product_model->delete($id);
        redirect('admin/produk');
    }
}
