<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('laporan_model');
        $this->load->model('laporan_seluruh_data_model');
    }

    public function index()
    {

        $tahun_default = date("Y");

        $data['title'] = 'Laporan';

        // $data['list_data_laporan_seluruhnnya'] = $this->laporan_model->get_data_laporan_seluruhnnya()->result();
        $data['list_data_rekap_realisasi_total_per_bulan'] = $this->laporan_model->get_data_rekap_realisasi_total_per_bulan()->result();
        $data['list_data_rekap_realisasi_total_seluruhnya'] = $this->laporan_model->get_data_rekap_realisasi_total_seluruhnya()->result();
        $data['list_data_rekap_realisasi_persentase'] = $this->laporan_model->get_data_rekap_realisasi_persentase()->result();
        $data['list_data_rekap_realisasi_persentase_total'] = $this->laporan_model->get_data_rekap_realisasi_persentase_total()->result();

        $data['statistik_data_rekap_realisasi_total_per_bulan'] =  $this->statistik_rekap_realisasi_total_per_bulan();
        $data['statistik_data_rekap_realisasi_persentase'] =  $this->statistik_rekap_realisasi_persentase();

        $data['anggaran_total'] = $this->laporan_model->get_total_anggaran($tahun_default)->result();
        $data['bidang'] = $this->laporan_model->get_data('bidang')->result();
        $data['anggaran_bidang'] = $this->laporan_model->get_anggaran_join_bidang($tahun_default)->result();
        $data['rekening_program'] = $this->laporan_model->get_anggaran_join_rekening_program($tahun_default)->result();
        $data['rekening_kegiatan'] = $this->laporan_model->get_anggaran_join_rekening_kegiatan($tahun_default)->result();
        $data['rekening_kegiatan_sub'] = $this->laporan_model->get_anggaran_join_rekening_kegiatan_sub($tahun_default)->result();
        $data['rekening_belanja'] = $this->laporan_model->get_anggaran_join_rekening_belanja($tahun_default)->result();
        $data['rekening_belanja_sub'] = $this->laporan_model->get_anggaran_join_rekening_belanja_sub($tahun_default)->result();

        // $this->load->view('v_laporan_header', $data);
        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_laporan');
        $this->load->view('../../templates/footer');
        $this->load->view('v_laporan_footer');
    }


    public function belanja_detail($id)
    {
        $data['title'] = 'Detail Anggaran';

        list($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun) = explode('-', $id);

        $data['total_anggaran_sub_kegiatan'] = $this->laporan_model->get_total_anggaran_sub_kegiatan($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja'] = $this->laporan_model->get_list_belanja($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub'] = $this->laporan_model->get_list_belanja_sub($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub_rincian'] = $this->laporan_model->get_list_belanja_sub_rincian($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_belanja_detail');
        $this->load->view('../../templates/footer');
    }


    function data_laporan_seluruhnya_Ajax()
    {

        // CARA 1 - Datatables ServerSide
        // $param['draw'] = $this->input->get_post('draw', true);
        // $start = $this->input->get_post('start', true);
        // $length = $this->input->get_post('length', true);
        // $search_value = $this->input->get_post('search', true)['value'] ?? ''; // Sesuaikan dengan datatables

        // // Ambil data dari model
        // $data = $this->laporan_seluruh_data_model->searchAndDisplay($search_value, $start, $length);
        // $total_count = $this->laporan_seluruh_data_model->searchAndDisplay($search_value);

        // // Format JSON response
        // $json_data = array(
        //     'draw' => intval($param['draw']),
        //     'recordsTotal' => count($total_count),
        //     'recordsFiltered' => count($total_count),
        //     'data' => $data
        // );

        // echo json_encode($json_data);


        // CARA 2 - Datatables ServerSide
        if ($this->input->is_ajax_request() == true) {
            //$this->load->model('Laporan_seluruh_data_model', 'view_anggaran_full');
            $list = $this->laporan_seluruh_data_model->get_datatables();
            $data = array();
            $no = $_POST['start'];
            foreach ($list as $field) {

                $no++;
                $row = array();

                $row[] = $no;
                $row[] = $field->nama_bidang;
                $row[] = $field->nip;
                $row[] = $field->nama;
                $row[] = $field->kode_rekening_program;
                $row[] = $field->nama_rekening_program;
                $row[] = $field->kode_rekening_kegiatan;
                $row[] = $field->nama_rekening_kegiatan;
                $row[] = $field->kode_rekening_kegiatan_sub;
                $row[] = $field->nama_rekening_kegiatan_sub;
                $row[] = $field->kode_rekening_belanja;
                $row[] = $field->nama_rekening_belanja;
                $row[] = $field->nama_rekening_belanja_sub;
                $row[] = $field->nama_rekening_belanja_sub_rincian;
                $row[] = $field->spesifikasi;
                $row[] = $field->tahun;
                $row[] = $field->nominal_anggaran;
                $row[] = $field->nominal_bulan_1;
                $row[] = $field->nominal_bulan_2;
                $row[] = $field->nominal_bulan_3;
                $row[] = $field->nominal_bulan_4;
                $row[] = $field->nominal_bulan_5;
                $row[] = $field->nominal_bulan_6;
                $row[] = $field->nominal_bulan_7;
                $row[] = $field->nominal_bulan_8;
                $row[] = $field->nominal_bulan_9;
                $row[] = $field->nominal_bulan_10;
                $row[] = $field->nominal_bulan_11;
                $row[] = $field->nominal_bulan_12;
                $row[] = $field->total_realisasi;
                $row[] = $field->sisa_anggaran;
                $row[] = $field->nilai_kontrak;
                $row[] = $field->spk_nomor;
                $row[] = $field->spk_tanggal;
                $row[] = $field->spmk_nomor;
                $row[] = $field->spmk_tanggal;
                $row[] = $field->spmk_tanggal_akhir;
                $row[] = $field->waktu_pengerjaan;
                $row[] = $field->cv_nama;
                $row[] = $field->cv_alamat;
                $row[] = $field->bast_nomor;
                $data[] = $row;
            }




            $output = array(
                "draw" => $_POST['draw'],
                "recordsTotal" => $this->laporan_seluruh_data_model->count_all(),
                "recordsFiltered" => $this->laporan_seluruh_data_model->count_filtered(),
                "data" => $data,
            );
            //output dalam format JSON
            echo json_encode($output);
        } else {
            exit('Maaf data tidak bisa ditampilkan');
        }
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
                // 'y' => $key->nama_bidang,
                // 'x' => (float)number_format($key->persentase_realisasi_anggaran, 2, ".", "")

                // ['y' => 'Sekretariat', 'x' => 1000],
                // ['y' => 'Tata Ruang', 'x' => 2000],
                // ['y' => 'Cipta Karya', 'x' => 1500],
                // ['y' => 'Bina Marga', 'x' => 3000],
                // ['y' => 'Sumber Daya Air', 'x' => 4000],

                $key->nama_bidang,
                (float)number_format($key->persentase_realisasi_anggaran, 2, ".", "")
                // var flotBarsData = [
                //     ["Jan", 28],
                //     ["Feb", 42],
                //     ["Mar", 25],
                //     ["Apr", 23],
                //     ["May", 37],
                //     ["Jun", 33],
                //     ["Jul", 18],
                //     ["Aug", 14],
                //     ["Sep", 18],
                //     ["Oct", 15],
                //     ["Nov", 4],
                //     ["Dec", 7]
                // ];
            ];
        endforeach;

        return json_encode($array_statistik_rekap_realisasi_persentase, JSON_PRETTY_PRINT);
    }
}
