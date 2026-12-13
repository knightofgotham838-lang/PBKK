<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {
    public function getAll() {
        return $this->db->get('products')->result();
    }

    public function getById($id) {
        return $this->db->get_where('products', ['product_id' => $id])->row();
    }

    public function save($data) {
        return $this->db->insert('products', $data);
    }

    public function delete($id) {
        return $this->db->delete('products', ['product_id' => $id]);
    }
}
