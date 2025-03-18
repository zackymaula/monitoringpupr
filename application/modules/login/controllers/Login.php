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
			// $this->load->view('v_login_maintenance');
		}
	}

	public function confirm()
	{
		//load session library

		$usernm = $_POST['input_usernm'];
		$passwd = $_POST['input_passwd'];

		// PROSES DECRYPT PASSWORD
		$passwd_decrypt = $this->decrypt($passwd);

		$data = $this->login_model->get_data($usernm, $passwd_decrypt);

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

	public function decrypt($passwd)
	{
		// $passwd = '123456';
		$key = 'pupr_silampu_2025';
		$hash = hash_hmac('sha256', $passwd, $key);	// DIRUBAH KE sha256
		$base_encode = base64_encode($hash);		// DIRUBAH KE base64

		return $base_encode;
		// echo $base_encode;

		// $base_decode = base64_decode($base_encode);
		// echo 'hash : ' . $hash;
		// echo '<br>';
		// echo 'base encode : ' . $base_encode;
		// echo '<br>';
		// echo 'base decode : ' . $base_decode;
	}
}
