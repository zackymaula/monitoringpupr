<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Program extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekening_model');
    }

    public function index()
    {
        $data['title'] = 'Rekening Program';

        $data['rekening_program'] = $this->rekening_model->get_data('rekening_program')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_program');
        $this->load->view('../../templates/footer');
    }
}
