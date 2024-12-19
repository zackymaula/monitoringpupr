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

    public function insert_belanja()
    {
        $data = array(
            'kode_rekening_belanja' => $this->input->post('kode_rekening_belanja'),
            'nama_rekening_belanja' => $this->input->post('nama_rekening_belanja'),
        );

        $this->rekening_model->insert_data($data, 'rekening_belanja');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil ditambahkan !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');
        redirect('rekening/rekening_belanja');
    }


    public function insert_belanja_sub()
    {
        $data = array(
            'nama_rekening_belanja_sub' => $this->input->post('nama_rekening_belanja_sub'),
        );

        $this->rekening_model->insert_data($data, 'rekening_belanja_sub');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil ditambahkan !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');
        redirect('rekening/rekening_belanja/sub');
    }

    public function insert_belanja_sub_rincian()
    {
        $data = array(
            'nama_rekening_belanja_sub_rincian' => $this->input->post('nama_rekening_belanja_sub_rincian'),
        );

        $this->rekening_model->insert_data($data, 'rekening_belanja_sub_rincian');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil ditambahkan !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');
        redirect('rekening/rekening_belanja/sub_rincian');
    }
}
