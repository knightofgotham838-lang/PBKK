<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(['auth_model', 'order_model']);
        $this->auth_model->checkAdmin();
    }

    public function index() {
        $data['orders'] = $this->order_model->getAllOrders();
        $this->load->view('admin/header');
        $this->load->view('admin/pesanan_list', $data);
        $this->load->view('admin/footer');
    }

    public function status($order_id, $status) {
        if (in_array($status, ['pending', 'paid', 'shipped'])) {
            $this->order_model->updateStatus($order_id, $status);
        }
        redirect('admin/pesanan');
    }
}
