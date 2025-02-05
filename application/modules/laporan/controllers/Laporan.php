<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('laporan_model');
    }

    public function index()
    {
        $data['title'] = 'Laporan';

        $data['list_data_laporan_seluruhnnya'] = $this->laporan_model->get_data_laporan_seluruhnnya()->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_laporan');
        $this->load->view('../../templates/footer');
    }
}
