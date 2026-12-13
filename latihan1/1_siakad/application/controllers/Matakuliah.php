<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matakuliah extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(['auth_model', 'matakuliah_model']);
        $this->auth_model->checkLogin();
    }

    public function index() {
        $data['matakuliah'] = $this->matakuliah_model->getAll();
        $this->load->view('templates/header');
        $this->load->view('matakuliah/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        if ($this->input->post()) {
            $this->matakuliah_model->save([
                'kode_mk'  => $this->input->post('kode_mk'),
                'nama_mk'  => $this->input->post('nama_mk'),
                'sks'      => $this->input->post('sks'),
                'semester' => $this->input->post('semester')
            ]);
            redirect('matakuliah');
        }
        $this->load->view('templates/header');
        $this->load->view('matakuliah/form');
        $this->load->view('templates/footer');
    }

    public function hapus($kode_mk) {
        $this->matakuliah_model->delete($kode_mk);
        redirect('matakuliah');
    }
}
