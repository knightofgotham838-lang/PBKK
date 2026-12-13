<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Krs extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(['auth_model', 'mahasiswa_model', 'matakuliah_model', 'krs_model']);
        $this->auth_model->checkLogin();
    }

    public function index($nrp = null) {
        if (!$nrp) redirect('mahasiswa');
        $data['mhs']     = $this->mahasiswa_model->getByNrp($nrp);
        $data['krs']     = $this->krs_model->getByNrp($nrp);
        $data['list_mk'] = $this->matakuliah_model->getAll();
        $this->load->view('templates/header');
        $this->load->view('krs/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        $nrp = $this->input->post('nrp');
        $this->krs_model->add([
            'nrp'          => $nrp,
            'kode_mk'      => $this->input->post('kode_mk'),
            'tahun_ajaran' => $this->input->post('tahun_ajaran'),
            'nilai'        => $this->input->post('nilai') ?: '-'
        ]);
        redirect('krs/index/' . $nrp);
    }

    public function hapus($id_krs, $nrp) {
        $this->krs_model->delete($id_krs);
        redirect('krs/index/' . $nrp);
    }
}
