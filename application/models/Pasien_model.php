<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function ambil_semua()
    {
        return $this->db->order_by('id_pasien', 'DESC')->get('pasien')->result();
    }

    public function ambil_by_id($id)
    {
        $this->db->where('id_pasien', $id);
        return $this->db->get('pasien')->row();
    }

    public function cek_login($username)
    {
        $this->db->where('username', $username);
        return $this->db->get('pasien')->row();
    }

    public function tambah($data)
    {
        return $this->db->insert('pasien', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id_pasien', $id);
        return $this->db->update('pasien', $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_pasien', $id);
        return $this->db->delete('pasien');
    }

    public function hitung_semua()
    {
        return $this->db->count_all('pasien');
    }
}