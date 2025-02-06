<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('laporan_model');
    }

    public function index()
    {
        $data['title'] = 'Laporan';

        $data['list_data_laporan_seluruhnnya'] = $this->laporan_model->get_data_laporan_seluruhnnya()->result();
        $data['list_data_rekap_realisasi_total_per_bulan'] = $this->laporan_model->get_data_rekap_realisasi_total_per_bulan()->result();
        $data['list_data_rekap_realisasi_total_seluruhnya'] = $this->laporan_model->get_data_rekap_realisasi_total_seluruhnya()->result();
        $data['list_data_rekap_realisasi_persentase'] = $this->laporan_model->get_data_rekap_realisasi_persentase()->result();
        $data['list_data_rekap_realisasi_persentase_total'] = $this->laporan_model->get_data_rekap_realisasi_persentase_total()->result();

        $data['statistik_data_rekap_realisasi_total_per_bulan'] =  $this->statistik_rekap_realisasi_total_per_bulan();
        $data['statistik_data_rekap_realisasi_persentase'] =  $this->statistik_rekap_realisasi_persentase();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_laporan');
        $this->load->view('../../templates/footer');
    }


    function statistik_rekap_realisasi_total_per_bulan()
    {
        $data_db =  $this->laporan_model->get_data_statistik_rekap_realisasi_total_per_bulan()->result();

        $array_statistik_rekap_realisasi_total_per_bulan = [];

        foreach ($data_db as $key) :
            $array_statistik_rekap_realisasi_total_per_bulan[] = [
                'y' => $key->bulan, 
                'a' => (int)$key->total_realisasi_sekretariat, 
                'b' => (int)$key->total_realisasi_tata_ruang, 
                'c' => (int)$key->total_realisasi_bina_marga, 
                'd' => (int)$key->total_realisasi_cipta_karya, 
                'e' => (int)$key->total_realisasi_sumber_daya_air
            ];
        endforeach;

        return json_encode($array_statistik_rekap_realisasi_total_per_bulan, JSON_PRETTY_PRINT);
    }

    // TRICK FROM ChatGPT
    // function statistik_rekap_realisasi_total_per_bulan()
    // {
    //     $data = [
    //         ['y' => 'Januari2', 'a' => 200, 'b' => 30, 'c' => 10],
    //         ['y' => 'Februari', 'a' => 100, 'b' => 25, 'c' => 100],
    //         ['y' => 'Maret', 'a' => 60, 'b' => 25, 'c' => 60],
    //         ['y' => 'April', 'a' => 75, 'b' => 35, 'c' => 75],
    //         ['y' => 'Mei', 'a' => 90, 'b' => 20, 'c' => 90],
    //         ['y' => 'Juni', 'a' => 75, 'b' => 15, 'c' => 75],
    //         ['y' => 'Juli', 'a' => 50, 'b' => 10, 'c' => 50],
    //         ['y' => 'Agustus', 'a' => 75, 'b' => 25, 'c' => 75],
    //         ['y' => 'September', 'a' => 30, 'b' => 10, 'c' => 30],
    //         ['y' => 'Oktober', 'a' => 75, 'b' => 5, 'c' => 75],
    //         ['y' => 'November', 'a' => 60, 'b' => 8, 'c' => 60],
    //         ['y' => 'Desember', 'a' => 75, 'b' => 5, 'c' => 75],
    //     ];

    //     // echo json_encode($data, JSON_PRETTY_PRINT);
    //     return json_encode($data, JSON_PRETTY_PRINT);
    // }

    function statistik_rekap_realisasi_persentase()
    {
        $data_db =  $this->laporan_model->get_data_rekap_realisasi_persentase()->result();

        $array_statistik_rekap_realisasi_persentase = [];

        foreach ($data_db as $key) :
            $array_statistik_rekap_realisasi_persentase[] = [
                'y' => $key->nama_bidang, 
                'x' => (double)number_format($key->persentase_realisasi_anggaran, 2, ".", "")

                // ['y' => 'Sekretariat', 'x' => 1000],
                // ['y' => 'Tata Ruang', 'x' => 2000],
                // ['y' => 'Cipta Karya', 'x' => 1500],
                // ['y' => 'Bina Marga', 'x' => 3000],
                // ['y' => 'Sumber Daya Air', 'x' => 4000],
            ];
        endforeach;

        return json_encode($array_statistik_rekap_realisasi_persentase, JSON_PRETTY_PRINT);
    }
}
