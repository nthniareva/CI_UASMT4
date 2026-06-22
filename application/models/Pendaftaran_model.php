<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Untuk Admin
    public function ambil_semua_dengan_pasien()
    {
        $this->db->select('pendaftaran.*, pasien.nama_lengkap, pasien.no_telepon, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter');
        $this->db->order_by('pendaftaran.tanggal_daftar', 'DESC');
        return $this->db->get()->result();
    }

    public function ambil_by_id($id)
    {
        $this->db->select('pendaftaran.*, pasien.nama_lengkap, pasien.no_telepon, pasien.alamat, pasien.email, pasien.tanggal_lahir, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter');
        $this->db->where('pendaftaran.id_pendaftaran', $id);
        return $this->db->get()->row();
    }

    // Untuk Pasien
    public function ambil_by_pasien($id_pasien)
    {
        $this->db->select('pendaftaran.*, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter');
        $this->db->where('pendaftaran.id_pasien', $id_pasien);
        $this->db->order_by('pendaftaran.tanggal_daftar', 'DESC');
        return $this->db->get()->result();
    }

    public function tambah($data)
    {
        return $this->db->insert('pendaftaran', $data);
    }

    public function ubah_status($id, $status, $catatan = null)
    {
        $data = array('status' => $status);
        if ($catatan) {
            $data['catatan_admin'] = $catatan;
        }
        $this->db->where('id_pendaftaran', $id);
        return $this->db->update('pendaftaran', $data);
    }

    public function hitung_semua()
    {
        return $this->db->count_all('pendaftaran');
    }

    public function hitung_status($status)
    {
        $this->db->where('status', $status);
        return $this->db->count_all_results('pendaftaran');
    }
}