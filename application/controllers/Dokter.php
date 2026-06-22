<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->model('Dokter_model');

        if (!$this->session->userdata('login')) {
            redirect('login');
        }
    }

    public function index()
    {
        $data['dokter'] = $this->Dokter_model->ambil_semua();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('admin/dokter/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nama_dokter', 'Nama Dokter', 'required');
        $this->form_validation->set_rules('spesialis', 'Spesialis', 'required');
        $this->form_validation->set_rules('jadwal_praktek', 'Jadwal Praktek', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar');
            $this->load->view('admin/dokter/tambah');
            $this->load->view('templates/footer');
        } else {
            $data = array(
                'nama_dokter' => $this->input->post('nama_dokter'),
                'spesialis' => $this->input->post('spesialis'),
                'jadwal_praktek' => $this->input->post('jadwal_praktek'),
                'status' => $this->input->post('status')
            );
            $this->Dokter_model->tambah($data);
            $this->session->set_flashdata('success', 'Dokter berhasil ditambahkan');
            redirect('dokter');
        }
    }

    public function edit($id)
    {
        $data['dokter'] = $this->Dokter_model->ambil_by_id($id);

        $this->form_validation->set_rules('nama_dokter', 'Nama Dokter', 'required');
        $this->form_validation->set_rules('spesialis', 'Spesialis', 'required');
        $this->form_validation->set_rules('jadwal_praktek', 'Jadwal Praktek', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar');
            $this->load->view('admin/dokter/edit', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = array(
                'nama_dokter' => $this->input->post('nama_dokter'),
                'spesialis' => $this->input->post('spesialis'),
                'jadwal_praktek' => $this->input->post('jadwal_praktek'),
                'status' => $this->input->post('status')
            );
            $this->Dokter_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'Dokter berhasil diupdate');
            redirect('dokter');
        }
    }

    public function hapus($id)
    {
        $this->Dokter_model->hapus($id);
        $this->session->set_flashdata('success', 'Dokter berhasil dihapus');
        redirect('dokter');
    }

    public function detail($id)
    {
        $data['dokter'] = $this->Dokter_model->ambil_by_id($id);
        
        // Get statistics for this doctor
        $data['total_pendaftaran'] = $this->db->where('id_dokter', $id)->count_all_results('pendaftaran');
        $data['pending'] = $this->db->where('id_dokter', $id)->where('status', 'Pending')->count_all_results('pendaftaran');
        $data['disetujui'] = $this->db->where('id_dokter', $id)->where('status', 'Disetujui')->count_all_results('pendaftaran');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('admin/dokter/detail', $data);
        $this->load->view('templates/footer');
    }
}
