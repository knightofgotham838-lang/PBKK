<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('auth_model');
        $this->auth_model->checkLogin();
    }

    public function index() {
        $data['jml_mhs'] = $this->db->count_all('mahasiswa');
        $data['jml_mk']  = $this->db->count_all('mata_kuliah');
        $data['jml_krs'] = $this->db->count_all('krs');
        $this->load->view('templates/header');
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
