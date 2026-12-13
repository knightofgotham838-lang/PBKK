<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matakuliah_model extends CI_Model {
    public function getAll() {
        return $this->db->order_by('semester', 'ASC')->get('mata_kuliah')->result();
    }

    public function save($data) {
        return $this->db->insert('mata_kuliah', $data);
    }

    public function delete($kode_mk) {
        return $this->db->delete('mata_kuliah', ['kode_mk' => $kode_mk]);
    }
}
