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

        $data['pengguna'] = $this->anggaran_model->get_data_penggun_prioritas_3()->result();
        $data['bidang'] = $this->anggaran_model->get_data('bidang', 'id_bidang', 'asc')->result();
        $data['rekening_program'] = $this->anggaran_model->get_data('rekening_program', 'kode_rekening_program', 'asc')->result();
        $data['rekening_kegiatan'] = $this->anggaran_model->get_data('rekening_kegiatan', 'kode_rekening_kegiatan', 'asc')->result();
        $data['rekening_kegiatan_sub'] = $this->anggaran_model->get_data('rekening_kegiatan_sub', 'kode_rekening_kegiatan_sub', 'asc')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_anggaran_input');
        $this->load->view('../../templates/footer');
    }

    public function proses_sebelum_view()
    {
        $tahun = $this->input->post('input_tahun');
        $id_pengguna = $this->input->post('input_pengguna');
        $id_bidang = $this->input->post('input_bidang');
        $id_rekening_program = $this->input->post('input_rekening_program');
        $id_rekening_kegiatan = $this->input->post('input_rekening_kegiatan');
        $id_rekening_kegiatan_sub = $this->input->post('input_rekening_kegiatan_sub');

        $id =  $id_pengguna . '-' .  $id_bidang . '-' . $id_rekening_program . '-' . $id_rekening_kegiatan . '-' . $id_rekening_kegiatan_sub . '-' . $tahun;
        redirect('anggaran/input/' . $id);
    }

    public function input($id)
    {
        $data['title'] = 'Input Anggaran';

        list($id_pengguna, $id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun) = explode('-', $id);

        //MENAMPILKAN DATA PADA FORM
        $data['list_data_form'] = $this->anggaran_model->get_data_pilih(
            $id_pengguna,
            $id_bidang,
            $id_rekening_program,
            $id_rekening_kegiatan,
            $id_rekening_kegiatan_sub
        )->result();
        $data['list_data_form_tahun'] = array(
            'tahun' =>  $tahun
        );

        //MENAMPIKAN DATA YANG DI FORM DROPDOWN
        $data['list_rekening_belanja'] = $this->anggaran_model->get_data('rekening_belanja', 'kode_rekening_belanja', 'asc')->result();
        $data['list_rekening_belanja_sub'] = $this->anggaran_model->get_data('rekening_belanja_sub', 'nama_rekening_belanja_sub', 'asc')->result();
        $data['list_rekening_belanja_sub_rincian'] = $this->anggaran_model->get_data('rekening_belanja_sub_rincian', 'nama_rekening_belanja_sub_rincian', 'asc')->result();

        //MENAMPILKAN DATA DETAIL BELANJA
        $data['list_belanja'] = $this->anggaran_model->get_list_belanja($id_pengguna, $id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub'] = $this->anggaran_model->get_list_belanja_sub($id_pengguna, $id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub_rincian'] = $this->anggaran_model->get_list_belanja_sub_rincian($id_pengguna, $id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_anggaran_input_rincian');
        $this->load->view('../../templates/footer');
    }

    public function input_proses()
    {
        $tahun = $this->input->post('input_tahun');
        $id_pengguna = $this->input->post('input_pengguna');
        $id_bidang = $this->input->post('input_bidang');
        $id_rekening_program = $this->input->post('input_rekening_program');
        $id_rekening_kegiatan = $this->input->post('input_rekening_kegiatan');
        $id_rekening_kegiatan_sub = $this->input->post('input_rekening_kegiatan_sub');

        $kontrak = $this->input->post('input_kontrak');
        if ($kontrak == '') {
            $kontrak = '0';
        }

        if (isset($_POST['proses_submit'])) {

            //DATA DARI FORM
            $data_input = array(
                'tahun' => $tahun,
                'id_pengguna' => $id_pengguna,
                'id_bidang' => $id_bidang,
                'id_rekening_program' => $id_rekening_program,
                'id_rekening_kegiatan' => $id_rekening_kegiatan,
                'id_rekening_kegiatan_sub' => $id_rekening_kegiatan_sub,
                'id_rekening_belanja' => $this->input->post('input_rekening_belanja'),
                'id_rekening_belanja_sub' => $this->input->post('input_rekening_belanja_sub'),
                'id_rekening_belanja_sub_rincian' => $this->input->post('input_rekening_belanja_sub_rincian'),
                'spesifikasi' => $this->input->post('input_spesifikasi'),
                'nominal_anggaran' => $this->input->post('input_anggaran'),
                'kontrak' => $kontrak,
            );
        }

        $this->anggaran_model->insert_data($data_input, 'anggaran');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                DATA BERHASIL DITAMBAHKAN !
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
                                                </div>');

        $id =  $id_pengguna . '-' .  $id_bidang . '-' . $id_rekening_program . '-' . $id_rekening_kegiatan . '-' . $id_rekening_kegiatan_sub . '-' . $tahun;
        redirect('anggaran/input/' . $id);
    }


    function delete_proses($id_anggaran)
    {
        $data_anggaran = $this->anggaran_model->get_data_anggaran($id_anggaran)->row_array();

        $id_pengguna = $data_anggaran['id_pengguna'];
        $id_bidang = $data_anggaran['id_bidang'];
        $id_rekening_program = $data_anggaran['id_rekening_program'];
        $id_rekening_kegiatan = $data_anggaran['id_rekening_kegiatan'];
        $id_rekening_kegiatan_sub = $data_anggaran['id_rekening_kegiatan_sub'];
        $tahun = $data_anggaran['tahun'];

        //DELETE DATA ANGGARAN
        $where_anggaran = array('id_anggaran' => $id_anggaran);
        $this->anggaran_model->delete_data($where_anggaran, 'anggaran');
        //DELETE DATA REALISASI
        $where_realisasi = array('id_anggaran' => $id_anggaran);
        $this->anggaran_model->delete_data($where_realisasi, 'realisasi');
        //DELETE DATA REALISASI RINCIAN
        $where_realisasi_rincian = array('id_anggaran' => $id_anggaran);
        $this->anggaran_model->delete_data($where_realisasi_rincian, 'realisasi_rincian');
        //DELETE DATA KONTRAK
        $where_kontrak = array('id_anggaran' => $id_anggaran);
        $this->anggaran_model->delete_data($where_kontrak, 'kontrak');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                DATA BERHASIL DIHAPUS !
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
                                                </div>');

        $id =  $id_pengguna . '-' .  $id_bidang . '-' . $id_rekening_program . '-' . $id_rekening_kegiatan . '-' . $id_rekening_kegiatan_sub . '-' . $tahun;
        redirect('anggaran/input/' . $id);
    }









    // ===============================================================
    // ===============================================================
    // ===============================================================
    // ===============================================================
    // ===============================================================
    // ===============================================================

    public function input_rekening_belanja_sub_rincian()
    {
        $this->menampilkan_data_anggaran_kembali('');
    }

    public function input_rekening_belanja_sub_rincian_proses()
    {
        //INPUT KE DATABASE
        $data_input_anggaran = array(
            'tahun' => $this->input->post('input_tahun'),
            'id_bidang' => $this->input->post('input_bidang'),
            'id_rekening_program' => $this->input->post('input_rekening_program'),
            'id_rekening_kegiatan' => $this->input->post('input_rekening_kegiatan'),
            'id_rekening_kegiatan_sub' => $this->input->post('input_rekening_kegiatan_sub'),
            'id_rekening_belanja' => $this->input->post('input_rekening_belanja'),
            'id_rekening_belanja_sub' => $this->input->post('input_rekening_belanja_sub'),
            'id_rekening_belanja_sub_rincian' => $this->input->post('input_rekening_belanja_sub_rincian'),
            'spesifikasi' => $this->input->post('input_spesifikasi'),
            'nominal_anggaran' => $this->input->post('input_anggaran'),
        );


        $this->anggaran_model->insert_data($data_input_anggaran, 'anggaran');
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil ditambahkan !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');

        $this->menampilkan_data_anggaran_kembali('');
    }

    function delete_rekening_belanja_sub_rincian($id_anggaran)
    {
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil dihapus !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');
        $this->menampilkan_data_anggaran_kembali($id_anggaran);
    }

    //PROSES UNTUK MENAMPILKAN DATA KEMBALI KE HALAMAN INPUT belanja_sub_rincian
    function menampilkan_data_anggaran_kembali($id_anggaran)
    {
        $data['title'] = ' Tambah Anggaran Rincian';

        //GET DATA DARI DATABASE UNTUK DITAMPILKAN ULANG

        $data_anggaran = $this->anggaran_model->get_data_anggaran($id_anggaran)->row_array();

        if ($id_anggaran != '') {

            $pilih_tahun = $data_anggaran['tahun'];
            $pilih_bidang = $data_anggaran['id_bidang'];
            $pilih_rekening_program = $data_anggaran['id_rekening_program'];
            $pilih_rekening_kegiatan = $data_anggaran['id_rekening_kegiatan'];
            $pilih_rekening_kegiatan_sub = $data_anggaran['id_rekening_kegiatan_sub'];
            $pilih_rekening_belanja = $data_anggaran['id_rekening_belanja'];
            $pilih_rekening_belanja_sub = $data_anggaran['id_rekening_belanja_sub'];
        } else {
            $pilih_tahun = $this->input->post('input_tahun');
            $pilih_bidang = $this->input->post('input_bidang');
            $pilih_rekening_program = $this->input->post('input_rekening_program');
            $pilih_rekening_kegiatan = $this->input->post('input_rekening_kegiatan');
            $pilih_rekening_kegiatan_sub = $this->input->post('input_rekening_kegiatan_sub');
            $pilih_rekening_belanja = $this->input->post('input_rekening_belanja');
            $pilih_rekening_belanja_sub = $this->input->post('input_rekening_belanja_sub');
        }

        //MENAMPILKAN DETAIL DATA YANG DI FORM
        $data['data_pilih'] = $this->anggaran_model->get_data_pilih(
            $pilih_bidang,
            $pilih_rekening_program,
            $pilih_rekening_kegiatan,
            $pilih_rekening_kegiatan_sub,
            $pilih_rekening_belanja,
            $pilih_rekening_belanja_sub
        )->result();
        $data['pilih_tahun'] = array(
            'pilih_tahun' =>  $pilih_tahun
        );

        //MENAMPIKAN LIST DATA belanja_sub_rincian YANG DI FORM DROPDOWN
        $data['rekening_belanja_sub_rincian'] = $this->anggaran_model->get_data('rekening_belanja_sub_rincian')->result();

        //DELETE DATA
        if ($id_anggaran != '') {
            //DELETE DATA ANGGARAN
            $where_anggaran = array('id_anggaran' => $id_anggaran);
            $this->anggaran_model->delete_data($where_anggaran, 'anggaran');
            //DELETE DATA REALISASI
            $where_realisasi = array('id_anggaran' => $id_anggaran);
            $this->anggaran_model->delete_data($where_realisasi, 'realisasi');
            //DELETE DATA REALISASI RINCIAN
            $where_realisasi_rincian = array('id_anggaran' => $id_anggaran);
            $this->anggaran_model->delete_data($where_realisasi_rincian, 'realisasi_rincian');
        }

        //MENAMPILKAN LIST DATA belanja_sub_rincian YANG DI LISTVIEW BAWAH
        $data['data_pilih_belanja_sub_rincian'] = $this->anggaran_model->get_data_pilih_belanja_sub_rincian(
            $pilih_bidang,
            $pilih_rekening_program,
            $pilih_rekening_kegiatan,
            $pilih_rekening_kegiatan_sub,
            $pilih_rekening_belanja,
            $pilih_rekening_belanja_sub,
            $pilih_tahun
        )->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_anggaran_input_rincian');
        $this->load->view('../../templates/footer');
    }
}
