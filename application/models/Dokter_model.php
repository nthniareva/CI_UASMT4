<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function ambil_semua()
    {
        return $this->db->get('dokter')->result();
    }

    public function ambil_yang_aktif()
    {
        $this->db->where('status', 'Aktif');
        return $this->db->get('dokter')->result();
    }

    public function ambil_by_id($id)
    {
        $this->db->where('id_dokter', $id);
        return $this->db->get('dokter')->row();
    }

    public function tambah($data)
    {
        return $this->db->insert('dokter', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id_dokter', $id);
        return $this->db->update('dokter', $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_dokter', $id);
        return $this->db->delete('dokter');
    }

    public function hitung_semua()
    {
        return $this->db->count_all('dokter');
    }
}
