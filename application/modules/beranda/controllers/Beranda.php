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
        $tahun_default = date("Y");

        $data['title'] = 'Dashboard';
        // $data['bidang'] = $this->beranda_model->get_data('bidang')->result();
        $data['anggaran_total'] = $this->beranda_model->get_total_anggaran($tahun_default)->result();
        $data['anggaran_bidang'] = $this->beranda_model->get_anggaran_join_bidang($tahun_default)->result();
        $data['rekening_program'] = $this->beranda_model->get_anggaran_join_rekening_program($tahun_default)->result();
        $data['rekening_kegiatan'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan($tahun_default)->result();
        $data['rekening_kegiatan_sub'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan_sub($tahun_default)->result();
        $data['rekening_belanja'] = $this->beranda_model->get_anggaran_join_rekening_belanja($tahun_default)->result();
        $data['rekening_belanja_sub'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub($tahun_default)->result();
        $data['rekening_belanja_sub_rincian'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub_rincian($tahun_default)->result();

        $data['total_realisasi_per_bulan'] =  $this->beranda_model->get_total_realisasi_per_bulan($tahun_default)->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_beranda');
        $this->load->view('../../templates/footer');
    }

    public function filter()
    {

        $tahun = $this->input->post('filter_tahun');

        $data['title'] = 'Dashboard';
        $data['anggaran_total'] = $this->beranda_model->get_total_anggaran($tahun)->result();
        $data['anggaran_bidang'] = $this->beranda_model->get_anggaran_join_bidang($tahun)->result();
        $data['rekening_program'] = $this->beranda_model->get_anggaran_join_rekening_program($tahun)->result();
        $data['rekening_kegiatan'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan($tahun)->result();
        $data['rekening_kegiatan_sub'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan_sub($tahun)->result();
        $data['rekening_belanja'] = $this->beranda_model->get_anggaran_join_rekening_belanja($tahun)->result();
        $data['rekening_belanja_sub'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub($tahun)->result();
        $data['rekening_belanja_sub_rincian'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub_rincian($tahun)->result();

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
