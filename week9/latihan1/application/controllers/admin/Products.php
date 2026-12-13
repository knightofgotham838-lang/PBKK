<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(['product_model', 'user_model']);
        if ($this->user_model->isNotLogin()) {
            redirect(site_url('admin/login'));
        }
    }

    public function index() {
        $data['products'] = $this->product_model->getAll();
        $this->load->view('admin/product/list', $data);
    }

    public function add() {
        $product = $this->product_model;
        $this->form_validation->set_rules($product->rules());

        if ($this->form_validation->run()) {
            $product->save();
            $this->session->set_flashdata('success', 'Produk berhasil disimpan.');
            redirect(site_url('admin/products'));
        }

        $this->load->view('admin/product/new_form');
    }

    public function edit($id = null) {
        if (!isset($id)) redirect('admin/products');

        $product = $this->product_model;
        $this->form_validation->set_rules($product->rules());

        if ($this->form_validation->run()) {
            $product->update();
            $this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
            redirect(site_url('admin/products'));
        }

        $data['product'] = $product->getById($id);
        if (!$data['product']) show_404();

        $this->load->view('admin/product/edit_form', $data);
    }

    public function delete($id = null) {
        if (!isset($id)) show_404();
        if ($this->product_model->delete($id)) {
            $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
            redirect(site_url('admin/products'));
        }
    }
}
