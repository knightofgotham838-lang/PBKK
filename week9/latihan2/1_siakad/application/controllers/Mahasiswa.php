<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(['auth_model', 'mahasiswa_model']);
        $this->auth_model->checkLogin();
    }

    public function index() {
        $data['mahasiswa'] = $this->mahasiswa_model->getAll();
        $this->load->view('templates/header');
        $this->load->view('mahasiswa/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah() {
        if ($this->input->post()) {
            $foto = 'default.jpg';
            if (!empty($_FILES['foto']['name'])) {
                $config = [
                    'upload_path'   => './upload/mahasiswa/',
                    'allowed_types' => 'jpg|jpeg|png',
                    'file_name'     => $this->input->post('nrp'),
                    'overwrite'     => true,
                    'max_size'      => 2048
                ];
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('foto')) {
                    $foto = $this->upload->data('file_name');
                }
            }
            $this->mahasiswa_model->save([
                'nrp'      => $this->input->post('nrp'),
                'nama'     => $this->input->post('nama'),
                'jurusan'  => $this->input->post('jurusan'),
                'angkatan' => $this->input->post('angkatan'),
                'foto'     => $foto
            ]);
            redirect('mahasiswa');
        }
        $this->load->view('templates/header');
        $this->load->view('mahasiswa/form');
        $this->load->view('templates/footer');
    }

    public function hapus($nrp) {
        $this->mahasiswa_model->delete($nrp);
        redirect('mahasiswa');
    }
}
