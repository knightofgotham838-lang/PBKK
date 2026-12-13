<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
    }

    public function index() {
        if (!$this->user_model->isNotLogin()) {
            redirect(site_url('admin'));
        }

        if ($this->input->post()) {
            if ($this->user_model->doLogin()) {
                redirect(site_url('admin'));
            }
            $this->session->set_flashdata('error', 'Username/Email atau password salah.');
        }

        $this->load->view('admin/login_page');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect(site_url('admin/login'));
    }
}
