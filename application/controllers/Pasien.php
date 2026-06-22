<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->model('Pasien_model');
        $this->load->model('Pendaftaran_model');
        $this->load->model('Dokter_model');
    }

    public function login_pasien()
    {
        if ($this->session->userdata('pasien_login')) {
            redirect('pasien/form');
        }
        $this->load->view('pasien/login_pasien');
    }

    public function proses_login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->login_pasien();
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $pasien = $this->Pasien_model->cek_login($username);

            if ($pasien && password_verify($password, $pasien->password)) {
                $session_data = array(
                    'pasien_login' => TRUE,
                    'id_pasien' => $pasien->id_pasien,
                    'nama_pasien' => $pasien->nama_lengkap
                );
                $this->session->set_userdata($session_data);
                redirect('pasien/status');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('pasien/login');
            }
        }
    }

    public function daftar_pasien()
    {
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[pasien.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi', 'required|matches[password]');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('no_telepon', 'No Telepon', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('pasien/daftar');
        } else {
            $data = array(
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'alamat' => $this->input->post('alamat'),
                'no_telepon' => $this->input->post('no_telepon'),
                'email' => $this->input->post('email')
            );
            $this->Pasien_model->tambah($data);
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
            redirect('pasien/login');
        }
    }

    public function form_pendaftaran()
    {
        if (!$this->session->userdata('pasien_login')) {
            redirect('pasien/login');
        }
        $data['dokter'] = $this->Dokter_model->ambil_semua();
        
        $this->load->view('templates_pasien/header', $data);
        $this->load->view('templates_pasien/sidebar');
        $this->load->view('templates_pasien/topbar');
        $this->load->view('pasien/form_pendaftaran', $data);
        $this->load->view('templates_pasien/footer');
    }

    public function simpan_pendaftaran()
    {
        if (!$this->session->userdata('pasien_login')) {
            redirect('pasien/login');
        }

        $this->form_validation->set_rules('id_dokter', 'Dokter', 'required');
        $this->form_validation->set_rules('keluhan_penyakit', 'Keluhan', 'required|min_length[10]');
        $this->form_validation->set_rules('tanggal_kunjungan', 'Tanggal Kunjungan', 'required|callback_cek_tanggal');
        $this->form_validation->set_rules('jam_kunjungan', 'Jam', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->form_pendaftaran();
        } else {
            $data = array(
                'id_pasien' => $this->session->userdata('id_pasien'),
                'id_dokter' => $this->input->post('id_dokter'),
                'keluhan_penyakit' => $this->input->post('keluhan_penyakit'),
                'tanggal_kunjungan' => $this->input->post('tanggal_kunjungan'),
                'jam_kunjungan' => $this->input->post('jam_kunjungan'),
                'status' => 'Pending'
            );
            $this->Pendaftaran_model->tambah($data);
            $this->session->set_flashdata('success', 'Pendaftaran berhasil!');
            redirect('pasien/status');
        }
    }

    public function status_pendaftaran()
    {
        if (!$this->session->userdata('pasien_login')) {
            redirect('pasien/login');
        }
        $data['pendaftaran'] = $this->Pendaftaran_model->ambil_by_pasien($this->session->userdata('id_pasien'));
        
        $this->load->view('templates_pasien/header', $data);
        $this->load->view('templates_pasien/sidebar');
        $this->load->view('templates_pasien/topbar');
        $this->load->view('pasien/status', $data);
        $this->load->view('templates_pasien/footer');
    }

    public function cek_tanggal($tanggal)
    {
        if (strtotime($tanggal) < strtotime(date('Y-m-d'))) {
            $this->form_validation->set_message('cek_tanggal', '{field} tidak boleh tanggal yang sudah lewat');
            return FALSE;
        }
        return TRUE;
    }

    public function logout_pasien()
    {
        $this->session->unset_userdata('pasien_login');
        $this->session->unset_userdata('id_pasien');
        $this->session->unset_userdata('nama_pasien');
        redirect('pasien/login');
    }
}