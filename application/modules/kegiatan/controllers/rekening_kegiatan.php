<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Kegiatan extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Tambah Rekening Kegiatan';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_kegiatan');
        $this->load->view('../../templates/footer');
    }
}
