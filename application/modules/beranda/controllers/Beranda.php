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
        // $tahun_default = '2024';

        //load session dari login / tabel pengguna
        if (!$this->session->userdata('user')) {
            redirect('login');
        } else {
            $user = $this->session->userdata('user');
            extract($user);
        }

        if ($hak_akses == '1' or $hak_akses == '2') {

            $data['title'] = 'Dashboard';
            $data['anggaran_total'] = $this->beranda_model->get_total_anggaran($tahun_default)->result();
            // $data['bidang'] = $this->beranda_model->get_data('bidang')->result();
            // $data['anggaran_bidang'] = $this->beranda_model->get_anggaran_join_bidang($tahun_default)->result();
            // $data['rekening_program'] = $this->beranda_model->get_anggaran_join_rekening_program($tahun_default)->result();
            // $data['rekening_kegiatan'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan($tahun_default)->result();
            // $data['rekening_kegiatan_sub'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan_sub($tahun_default)->result();
            // $data['rekening_belanja'] = $this->beranda_model->get_anggaran_join_rekening_belanja($tahun_default)->result();
            // $data['rekening_belanja_sub'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub($tahun_default)->result();

            // $data['statistik_total_realisasi_per_bulan'] = $this->statistik_total_realisasi_per_bulan($tahun_default);
            // $data['list_sub_kegiatan'] = $this->beranda_model->get_list_sub_kegiatan($tahun_default)->result();

            $this->load->view('../../templates/header', $data);
            $this->load->view('../../templates/sidebar', $data);
            $this->load->view('v_beranda');
            $this->load->view('../../templates/footer');
        } else {

            $data['title'] = 'Dashboard';

            // $data['anggaran_total'] = $this->beranda_model->get_total_anggaran($tahun_default)->result();
            // $data['bidang'] = $this->beranda_model->get_data('bidang')->result();
            // $data['anggaran_bidang'] = $this->beranda_model->get_anggaran_join_bidang($tahun_default)->result();
            // $data['rekening_program'] = $this->beranda_model->get_anggaran_join_rekening_program($tahun_default)->result();
            // $data['rekening_kegiatan'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan($tahun_default)->result();
            // $data['rekening_kegiatan_sub'] = $this->beranda_model->get_anggaran_join_rekening_kegiatan_sub($tahun_default)->result();
            // $data['rekening_belanja'] = $this->beranda_model->get_anggaran_join_rekening_belanja($tahun_default)->result();
            // $data['rekening_belanja_sub'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub($tahun_default)->result();

            $this->load->view('../../templates/header', $data);
            $this->load->view('../../templates/sidebar', $data);
            $this->load->view('v_beranda_minimalis');
            $this->load->view('../../templates/footer');
        }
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
        // $data['rekening_belanja_sub_rincian'] = $this->beranda_model->get_anggaran_join_rekening_belanja_sub_rincian($tahun)->result();

        // $data['statistik_total_realisasi_per_bulan'] =  $this->statistik_total_realisasi_per_bulan($tahun);
        // $data['list_sub_kegiatan'] = $this->beranda_model->get_list_sub_kegiatan($tahun)->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_beranda');
        $this->load->view('../../templates/footer');
    }

    function statistik_total_realisasi_per_bulan($tahun)
    {
        $data_db =  $this->beranda_model->get_total_realisasi_per_bulan($tahun)->result();

        $array_total_realisasi_per_bulan = [];

        foreach ($data_db as $key) :
            $array_total_realisasi_per_bulan[] = [$key->bulan, (int)$key->total_realisasi_per_bulan];
        endforeach;

        // return json_encode($array_total_realisasi_per_bulan, JSON_PRETTY_PRINT);
        echo json_encode($array_total_realisasi_per_bulan, JSON_PRETTY_PRINT);
    }

    public function belanja_detail($id)
    {
        $data['title'] = 'Detail Anggaran';

        list($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun) = explode('-', $id);

        $data['total_anggaran_sub_kegiatan'] = $this->beranda_model->get_total_anggaran_sub_kegiatan($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja'] = $this->beranda_model->get_list_belanja($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub'] = $this->beranda_model->get_list_belanja_sub($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub_rincian'] = $this->beranda_model->get_list_belanja_sub_rincian($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_belanja_detail');
        $this->load->view('../../templates/footer');
    }
}
