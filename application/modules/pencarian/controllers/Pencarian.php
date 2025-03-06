<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pencarian extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pencarian_model');
        $this->load->model('pencarian_seluruh_data_model');
    }

    public function index()
    {
        $data['title'] = 'Pencarian';

        $data['list_kegiatan_sub'] = $this->pencarian_model->get_list_kegiatan_sub()->result();
        $data['pengguna'] = $this->pencarian_model->get_data_pengguna_prioritas_3()->result();
        $data['bidang'] = $this->pencarian_model->get_data('bidang', 'id_bidang', 'asc')->result();
        // $data['rekening_program'] = $this->pencarian_model->get_data('rekening_program', 'kode_rekening_program', 'asc')->result();
        // $data['rekening_kegiatan'] = $this->pencarian_model->get_data('rekening_kegiatan', 'kode_rekening_kegiatan', 'asc')->result();
        $data['rekening_kegiatan_sub'] = $this->pencarian_model->get_data('rekening_kegiatan_sub', 'kode_rekening_kegiatan_sub', 'asc')->result();
        $data['rekening_belanja'] = $this->pencarian_model->get_data('rekening_belanja', 'kode_rekening_belanja', 'asc')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_pencarian');
        $this->load->view('../../templates/footer');
        $this->load->view('v_pencarian_footer');
    }

    public function sub_kegiatan_detail($id)
    {
        $data['title'] = 'Detail';

        list($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun) = explode('-', $id);

        $data['total_anggaran_sub_kegiatan'] = $this->pencarian_model->get_total_anggaran_sub_kegiatan($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja'] = $this->pencarian_model->get_list_belanja($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub'] = $this->pencarian_model->get_list_belanja_sub($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub_rincian'] = $this->pencarian_model->get_list_belanja_sub_rincian($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_pencarian_detail');
        $this->load->view('../../templates/footer');
    }

    function data_pencarian_seluruhnya_Ajax()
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

            $FilterTahun = $this->input->post('FilterTahun');
            $FilterNamaBidang = $this->input->post('FilterNamaBidang');
            $FilterPengguna = $this->input->post('FilterPengguna');
            $FilterSubKegiatan = $this->input->post('FilterSubKegiatan');
            $FilterBelanja = $this->input->post('FilterBelanja');

            $list = $this->pencarian_seluruh_data_model->get_datatables($FilterTahun, $FilterNamaBidang, $FilterPengguna, $FilterSubKegiatan, $FilterBelanja);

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
                $row[] = "Rp " . number_format($field->nominal_anggaran, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_1, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_2, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_3, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_4, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_5, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_6, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_7, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_8, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_9, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_10, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_11, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nominal_bulan_12, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->total_realisasi, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->sisa_anggaran, 0, ",", ".") . ",-";
                $row[] = "Rp " . number_format($field->nilai_kontrak, 0, ",", ".") . ",-";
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
                "recordsTotal" => $this->pencarian_seluruh_data_model->count_all(),
                "recordsFiltered" => $this->pencarian_seluruh_data_model->count_filtered($FilterTahun, $FilterNamaBidang, $FilterPengguna, $FilterSubKegiatan, $FilterBelanja),
                "data" => $data,
            );
            //output dalam format JSON
            echo json_encode($output);
        } else {
            exit('Maaf data tidak bisa ditampilkan');
        }
    }
}
