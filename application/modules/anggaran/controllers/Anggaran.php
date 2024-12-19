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

        //$data['anggaran'] = $this->anggaran_model->get_anggaran_join_rekening()->result();

        $data['bidang'] = $this->anggaran_model->get_data('bidang')->result();
        $data['rekening_program'] = $this->anggaran_model->get_data('rekening_program')->result();
        $data['rekening_kegiatan'] = $this->anggaran_model->get_data('rekening_kegiatan')->result();
        $data['rekening_kegiatan_sub'] = $this->anggaran_model->get_data('rekening_kegiatan_sub')->result();
        $data['rekening_belanja'] = $this->anggaran_model->get_data('rekening_belanja')->result();
        $data['rekening_belanja_sub'] = $this->anggaran_model->get_data('rekening_belanja_sub')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_anggaran_input');
        $this->load->view('../../templates/footer');
    }

    public function input_rincian()
    {
        $data['title'] = ' Tambah Anggaran Rincian';


        $pilih_tahun = $this->input->post('pilih_tahun');
        $pilih_bidang = $this->input->post('pilih_bidang');
        $pilih_rekening_program = $this->input->post('pilih_rekening_program');
        $pilih_rekening_kegiatan = $this->input->post('pilih_rekening_kegiatan');
        $pilih_rekening_kegiatan_sub = $this->input->post('pilih_rekening_kegiatan_sub');
        $pilih_rekening_belanja = $this->input->post('pilih_rekening_belanja');
        $pilih_rekening_belanja_sub = $this->input->post('pilih_rekening_belanja_sub');

        $data['pilih_tahun'] = array(
            'pilih_tahun' =>  $pilih_tahun
        );


        $data['data_pilih'] = $this->anggaran_model->get_data_pilih(
            $pilih_bidang,
            $pilih_rekening_program,
            $pilih_rekening_kegiatan,
            $pilih_rekening_kegiatan_sub,
            $pilih_rekening_belanja,
            $pilih_rekening_belanja_sub
        )->result();

        $data['data_pilih_belanja_sub_rincian'] = $this->anggaran_model->get_data_pilih_belanja_sub_rincian(
            $pilih_bidang,
            $pilih_rekening_program,
            $pilih_rekening_kegiatan,
            $pilih_rekening_kegiatan_sub,
            $pilih_rekening_belanja,
            $pilih_rekening_belanja_sub,
            $pilih_tahun
        )->result();

        $data['rekening_belanja_sub_rincian'] = $this->anggaran_model->get_data('rekening_belanja_sub_rincian')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_anggaran_input_rincian');
        $this->load->view('../../templates/footer');
    }

    public function input_rincian_proses() {}
}
