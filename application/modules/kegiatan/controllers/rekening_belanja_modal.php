<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Belanja_Modal extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Rekening Belanja Modal';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_modal');
        $this->load->view('../../templates/footer');
    }

    public function sub()
    {
        $data['title'] = 'Rekening Belanja Modal - Sub';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_modal_sub');
        $this->load->view('../../templates/footer');
    }

    public function sub_sub()
    {
        $data['title'] = 'Rekening Belanja Modal - Sub Sub';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_modal_sub_sub');
        $this->load->view('../../templates/footer');
    }
}
