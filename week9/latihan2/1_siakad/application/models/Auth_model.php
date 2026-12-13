<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {
    public function login($username, $password) {
        $user = $this->db->get_where('users', ['username' => $username])->row();
        if ($user && password_verify($password, $user->password)) {
            $this->session->set_userdata('siakad_user', $user);
            return true;
        }
        return false;
    }

    public function checkLogin() {
        if (!$this->session->userdata('siakad_user')) {
            redirect('auth/login');
        }
    }
}
