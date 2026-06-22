<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->model('Login_model');
    }

    public function index()
    {
        if ($this->session->userdata('login')) {
            redirect('admin/dashboard');
        }
        $this->load->view('login/index');
    }

    public function proses_login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $admin = $this->Login_model->cek_login($username);

            if ($admin && password_verify($password, $admin->password)) {
                $session_data = array(
                    'login' => TRUE,
                    'id_admin' => $admin->id_admin,
                    'nama_lengkap' => $admin->nama_lengkap
                );
                $this->session->set_userdata($session_data);
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('login');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}