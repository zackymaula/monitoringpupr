<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Kegiatan_Sub extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Tambah Rekening Sub Kegiatan';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_kegiatan_sub');
        $this->load->view('../../templates/footer');
    }
}
