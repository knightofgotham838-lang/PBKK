<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {
    public function getAll() {
        return $this->db->order_by('nrp', 'ASC')->get('mahasiswa')->result();
    }

    public function getByNrp($nrp) {
        return $this->db->get_where('mahasiswa', ['nrp' => $nrp])->row();
    }

    public function save($data) {
        return $this->db->insert('mahasiswa', $data);
    }

    public function update($nrp, $data) {
        return $this->db->update('mahasiswa', $data, ['nrp' => $nrp]);
    }

    public function delete($nrp) {
        return $this->db->delete('mahasiswa', ['nrp' => $nrp]);
    }
}
