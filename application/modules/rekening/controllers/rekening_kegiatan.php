<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Kegiatan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekening_model');
    }

    public function index()
    {
        $data['title'] = 'Rekening Kegiatan';

        $data['rekening_kegiatan'] = $this->rekening_model->get_data('rekening_kegiatan')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_kegiatan');
        $this->load->view('../../templates/footer');
    }
}
