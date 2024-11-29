<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Belanja_Sub_Sub extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Tambah Sub Sub Belanja';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_sub_sub');
        $this->load->view('../../templates/footer');
    }
}
