<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kontruksi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('kontruksi_model');
    }

    public function index()
    {
        $data['title'] = 'Progres Kontruksi';

        $data['list_data_kontruksi_paket'] = $this->kontruksi_model->get_data_kontruksi_paket()->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_kontruksi');
        $this->load->view('../../templates/footer');
    }

    public function detail($id_kontruksi_paket)
    {
        $data['title'] = 'Detail Progres Kontruksi';

        $data['list_data_kontruksi_paket_detail'] = $this->kontruksi_model->get_data_kontruksi_paket_detail($id_kontruksi_paket)->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_kontruksi_detail');
        $this->load->view('../../templates/footer');
    }
}
