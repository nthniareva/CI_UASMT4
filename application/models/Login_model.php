<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function cek_login($username)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('admin');
        
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }
}