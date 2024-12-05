<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Belanja_Operasional extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Rekening Belanja Operasional';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_operasional');
        $this->load->view('../../templates/footer');
    }
}
