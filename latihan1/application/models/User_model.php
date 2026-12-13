<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    private $_table = 'users';

    public function doLogin() {
        $post = $this->input->post();
        $this->db->where('email', $post['email'])->or_where('username', $post['email']);
        $user = $this->db->get($this->_table)->row();

        if ($user && password_verify($post['password'], $user->password)) {
            $this->session->set_userdata(['user_logged' => $user]);
            $this->db->update($this->_table, ['last_login' => date('Y-m-d H:i:s')], ['user_id' => $user->user_id]);
            return true;
        }
        return false;
    }

    public function isNotLogin() {
        return $this->session->userdata('user_logged') === null;
    }
}
