<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('auth_model');
    }

    public function login() {
        if ($this->input->post()) {
            if ($this->auth_model->login($this->input->post('username'), $this->input->post('password'))) {
                redirect('dashboard');
            }
            $this->session->set_flashdata('error', 'Username atau password salah.');
        }
        $this->load->view('auth/login');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
