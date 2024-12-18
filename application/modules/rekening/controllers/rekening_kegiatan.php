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

    public function insert()
    {
        $data = array(
            'kode_rekening_kegiatan' => $this->input->post('kode_rekening_kegiatan'),
            'nama_rekening_kegiatan' => $this->input->post('nama_rekening_kegiatan'),
        );

        $this->rekening_model->insert_data($data, 'rekening_kegiatan');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil ditambahkan !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');
        redirect('rekening/rekening_kegiatan');
    }
}
