<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Beranda extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('beranda_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        // $data['bidang'] = $this->beranda_model->get_data('bidang')->result();
        $data['anggaran_total'] = $this->beranda_model->get_total_anggaran()->result();
        $data['bidang'] = $this->beranda_model->get_anggaran_join_bidang()->result();
        $data['rekening_program'] = $this->beranda_model->get_anggaran_join_rekening_program()->result();
        $data['rekening_kegiatan'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan()->result();
        $data['rekening_kegiatan_sub'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan_sub()->result();
        $data['rekening_belanja'] = $this->beranda_model->get_anggaran_join_rekening_belanja()->result();
        $data['rekening_belanja_sub'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub()->result();
        $data['rekening_belanja_sub_rincian'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub_rincian()->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_beranda');
        $this->load->view('../../templates/footer');
    }

    // public function detail_kegiatan()
    // {
    //     $data['title'] = 'Detail';

    //     $this->load->view('../../templates/header', $data);
    //     $this->load->view('../../templates/sidebar', $data);
    //     $this->load->view('v_detail');
    //     $this->load->view('../../templates/footer');
    // }

    // public function detail_kegiatan_belanja_modal()
    // {
    //     $data['title'] = 'Detail Belanja Modal';

    //     $this->load->view('../../templates/header', $data);
    //     $this->load->view('../../templates/sidebar', $data);
    //     $this->load->view('v_detail_belanja_modal');
    //     $this->load->view('../../templates/footer');
    // }


}
