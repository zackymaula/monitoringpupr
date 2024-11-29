<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggaran extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Input Anggaran';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_anggaran');
        $this->load->view('../../templates/footer');
    }
}
