<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->model('Pendaftaran_model');
        $this->load->model('Pasien_model');
        $this->load->model('Dokter_model');

        if (!$this->session->userdata('login')) {
            redirect('login');
        }
    }

    public function dashboard()
    {
        $data['total_pendaftaran'] = $this->Pendaftaran_model->hitung_semua();
        $data['pending'] = $this->Pendaftaran_model->hitung_status('Pending');
        $data['disetujui'] = $this->Pendaftaran_model->hitung_status('Disetujui');
        $data['ditolak'] = $this->Pendaftaran_model->hitung_status('Ditolak');
        $data['total_pasien'] = $this->Pasien_model->hitung_semua();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function pendaftaran()
    {
        $data['pendaftaran'] = $this->Pendaftaran_model->ambil_semua_dengan_pasien();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pendaftaran/index', $data);
        $this->load->view('templates/footer');
    }

    public function detail_pendaftaran($id)
    {
        $data['pendaftaran'] = $this->Pendaftaran_model->ambil_by_id($id);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pendaftaran/detail', $data);
        $this->load->view('templates/footer');
    }

    public function setujui_pendaftaran($id)
    {
        $this->Pendaftaran_model->ubah_status($id, 'Disetujui', $this->input->post('catatan'));
        $this->session->set_flashdata('success', 'Pendaftaran berhasil disetujui');
        redirect('admin/pendaftaran');
    }

    public function tolak_pendaftaran($id)
    {
        $this->Pendaftaran_model->ubah_status($id, 'Ditolak', $this->input->post('catatan'));
        $this->session->set_flashdata('success', 'Pendaftaran berhasil ditolak');
        redirect('admin/pendaftaran');
    }

    public function pasien()
    {
        $data['pasien'] = $this->Pasien_model->ambil_semua();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pasien/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_pasien()
    {
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[pasien.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('no_telepon', 'No Telepon', 'required');
        $this->form_validation->set_rules('email', 'Email', 'valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar');
            $this->load->view('admin/pasien/tambah');
            $this->load->view('templates/footer');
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
            $this->session->set_flashdata('success', 'Pasien berhasil ditambahkan');
            redirect('admin/pasien');
        }
    }

    public function edit_pasien($id)
    {
        $data['pasien'] = $this->Pasien_model->ambil_by_id($id);

        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('no_telepon', 'No Telepon', 'required');
        $this->form_validation->set_rules('email', 'Email', 'valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('templates/topbar');
            $this->load->view('admin/pasien/edit', $data);
            $this->load->view('templates/footer');
        } else {
            $update_data = array(
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'alamat' => $this->input->post('alamat'),
                'no_telepon' => $this->input->post('no_telepon'),
                'email' => $this->input->post('email')
            );
            if ($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            }
            $this->Pasien_model->update($id, $update_data);
            $this->session->set_flashdata('success', 'Pasien berhasil diupdate');
            redirect('admin/pasien');
        }
    }

    public function hapus_pasien($id)
    {
        $this->Pasien_model->hapus($id);
        $this->session->set_flashdata('success', 'Pasien berhasil dihapus');
        redirect('admin/pasien');
    }

    public function laporan()
    {
        $data['total_pendaftaran'] = $this->Pendaftaran_model->hitung_semua();
        $data['pending'] = $this->Pendaftaran_model->hitung_status('Pending');
        $data['disetujui'] = $this->Pendaftaran_model->hitung_status('Disetujui');
        $data['ditolak'] = $this->Pendaftaran_model->hitung_status('Ditolak');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('templates/footer');
    }

    public function laporan_csv()
    {
        $this->load->dbutil();
        $this->load->helper('download');

        $query = $this->db->query("
            SELECT 
                p.nama_lengkap as Nama_Pasien,
                p.no_telepon as No_Telepon,
                d.nama_dokter as Dokter,
                d.spesialis as Spesialis,
                pnd.keluhan_penyakit as Keluhan,
                pnd.tanggal_kunjungan as Tanggal_Kunjungan,
                pnd.jam_kunjungan as Jam,
                pnd.status as Status
            FROM pendaftaran pnd
            JOIN pasien p ON pnd.id_pasien = p.id_pasien
            JOIN dokter d ON pnd.id_dokter = d.id_dokter
            ORDER BY pnd.tanggal_daftar DESC
        ");

        $data = $this->dbutil->csv_from_result($query);
        force_download('laporan_pendaftaran_' . date('Y-m-d') . '.csv', $data);
    }

    public function laporan_pdf()
    {
        $this->load->library('Pdf');

        $data['pendaftaran'] = $this->Pendaftaran_model->ambil_semua_dengan_pasien();
        $data['total_pendaftaran'] = $this->Pendaftaran_model->hitung_semua();
        $data['pending'] = $this->Pendaftaran_model->hitung_status('Pending');
        $data['disetujui'] = $this->Pendaftaran_model->hitung_status('Disetujui');
        $data['ditolak'] = $this->Pendaftaran_model->hitung_status('Ditolak');

        $html = $this->load->view('admin/laporan/cetak_pdf', $data, true);

        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->loadHtml($html);
        $this->pdf->render();
        $this->pdf->stream('laporan_pendaftaran_' . date('Y-m-d') . '.pdf', array('Attachment' => 0));
    }
}