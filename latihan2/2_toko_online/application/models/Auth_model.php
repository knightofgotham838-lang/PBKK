<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {
    public function login($username, $password) {
        $user = $this->db->get_where('users', ['username' => $username])->row();
        if ($user && password_verify($password, $user->password)) {
            $this->session->set_userdata('toko_admin', $user);
            return true;
        }
        return false;
    }

    public function checkAdmin() {
        if (!$this->session->userdata('toko_admin')) {
            redirect('admin/auth/login');
        }
    }
}
