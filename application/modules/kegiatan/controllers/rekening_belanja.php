<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Belanja extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Tambah Rekening Belanja';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja');
        $this->load->view('../../templates/footer');
    }
}
