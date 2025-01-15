<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('login_model');
	}

	public function index()
	{
		//restrict users to go back to login if session has been set
		if ($this->session->userdata('user')) {
			redirect('beranda');
		} else {
			$this->load->view('v_login');
		}
	}

	public function confirm()
	{
		//load session library

		$usernm = $_POST['input_usernm'];
		$passwd = $_POST['input_passwd'];

		$data = $this->login_model->get_data($usernm, $passwd);

		if ($data) {
			$this->session->set_userdata('user', $data);
			redirect('beranda');
		} else {
			header('location:' . base_url() . $this->index());
			$this->session->set_flashdata('error', 'Login gagal. Username atau password salah.');
		}
	}

	public function logout()
	{
		// remove all session variables
		session_unset();

		// destroy the session
		session_destroy();

		$this->session->unset_userdata('user');

		redirect('login');
	}

	//===================================
	//===================================
	//===================================

	//BYPASS
	public function bypass($session)
	{
		session_start();
		$_SESSION['user'] = $session;

		if ($session == 'admin') {
			redirect('beranda');
		}
	}
}
