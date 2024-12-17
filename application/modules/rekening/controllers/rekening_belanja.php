<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Belanja extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekening_model');
    }

    public function index()
    {
        $data['title'] = 'Rekening Belanja';

        $data['rekening_belanja'] = $this->rekening_model->get_data('rekening_belanja')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja');
        $this->load->view('../../templates/footer');
    }

    public function sub()
    {
        $data['title'] = 'Sub Belanja';

        $data['rekening_belanja_sub'] = $this->rekening_model->get_data('rekening_belanja_sub')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_sub');
        $this->load->view('../../templates/footer');
    }

    public function sub_rincian()
    {
        $data['title'] = 'Sub Belanja Rincian';

        $data['rekening_belanja_sub_rincian'] = $this->rekening_model->get_data('rekening_belanja_sub_rincian')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_sub_rincian');
        $this->load->view('../../templates/footer');
    }
}
