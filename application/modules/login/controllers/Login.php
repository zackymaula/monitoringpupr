<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

	public function index()
	{
		$this->load->view('v_login');
	}



	public function check($session)
	{
		session_start();
		$_SESSION['user'] = $session;

		if ($session == 'admin') {
			$_SESSION['name'] = 'Adminstrator';
			$_SESSION['role'] = 'Admin';
			redirect('beranda');
		} else if ($session == 'kadin') {
			$_SESSION['name'] = 'YONO HERYADI, ST.,MM';
			$_SESSION['role'] = 'Kepala Dinas';
			redirect('kadin/beranda');
		} else if ($session == 'staf') {
			$_SESSION['name'] = 'STAF';
			$_SESSION['role'] = 'Admin Bidang';
			redirect('staf/beranda');
		}
	}

	public function logout()
	{
		// remove all session variables
		session_unset();

		// destroy the session
		session_destroy();

		redirect('login');
	}
}
