<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Krs_model extends CI_Model {
    public function getByNrp($nrp) {
        $this->db->select('krs.*, mata_kuliah.nama_mk, mata_kuliah.sks, mata_kuliah.semester');
        $this->db->from('krs');
        $this->db->join('mata_kuliah', 'mata_kuliah.kode_mk = krs.kode_mk');
        $this->db->where('krs.nrp', $nrp);
        return $this->db->get()->result();
    }

    public function add($data) {
        return $this->db->insert('krs', $data);
    }

    public function updateNilai($id_krs, $nilai) {
        return $this->db->update('krs', ['nilai' => $nilai], ['id_krs' => $id_krs]);
    }

    public function delete($id_krs) {
        return $this->db->delete('krs', ['id_krs' => $id_krs]);
    }
}
