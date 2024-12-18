<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggaran extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('anggaran_model');
    }

    public function index()
    {
        $data['title'] = 'Anggaran';

        $data['anggaran'] = $this->anggaran_model->get_anggaran_join_rekening()->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_anggaran');
        $this->load->view('../../templates/footer');
    }
}
