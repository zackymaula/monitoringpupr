<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Kegiatan_Sub extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekening_model');
    }

    public function index()
    {
        $data['title'] = 'Rekening Sub Kegiatan';

        $data['rekening_kegiatan_sub'] = $this->rekening_model->get_data('rekening_kegiatan_sub')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_kegiatan_sub');
        $this->load->view('../../templates/footer');
    }
}
