<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kontruksi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('kontruksi_model');
    }

    public function index()
    {
        $data['title'] = 'Progres Kontruksi';

        $data['list_data_kontruksi_paket'] = $this->kontruksi_model->get_data_kontruksi_paket()->result();

        //untuk form
        $data['list_data_bidang'] = $this->kontruksi_model->get_data('bidang')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_kontruksi');
        $this->load->view('../../templates/footer');
    }

    // public function detail($id_kontruksi_paket)
    // {
    //     $data['title'] = 'Detail Progres Kontruksi';

    //     $data['list_data_kontruksi_paket_detail'] = $this->kontruksi_model->get_data_kontruksi_paket_detail($id_kontruksi_paket)->result();
    //     $data['list_data_kontruksi_progres_per_kontruksi'] = $this->kontruksi_model->get_data_kontruksi_progres_per_kontruksi($id_kontruksi_paket)->result();
    //     $data['list_data_kontruksi_dokumentasi'] = $this->kontruksi_model->get_data_kontruksi_dokumentasi()->result();

    //     $this->load->view('../../templates/header', $data);
    //     $this->load->view('../../templates/sidebar', $data);
    //     $this->load->view('v_kontruksi_detail');
    //     $this->load->view('../../templates/footer');
    // }

    public function insert_paket_proses()
    {
        $data_insert = array(
            'id_bidang' => $this->input->post('input_bidang'),
            'nama_paket' => $this->input->post('input_nama_paket'),
            'metode_pemilihan' => $this->input->post('input_metode_pemilihan'),
            'cv_kontraktor' => $this->input->post('input_kontraktor'),
            'cv_pengawas' => $this->input->post('input_pengawas'),
            'nilai_kontrak_kontruksi' => $this->input->post('input_nilai_kotrak'),
            'jangka_waktu' => $this->input->post('input_waktu_pengerjaan'),
            'tanggal_spmk_mulai' => $this->input->post('input_tanggal_spmk_mulai'),
            'tanggal_spmk_selesai' => $this->input->post('input_tanggal_spmk_selesai'),
            'jenis_kontruksi' => 'kontruksi', //ada yg non kontruksi, tapi belum di masukkan dalam aplikasi
            'tahun_kontruksi' => $this->input->post('input_tahun'),
            'status_progres' => 'Belum Selesai',
        );

        $this->kontruksi_model->insert_data($data_insert, 'kontruksi_paket');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													PAKET BERHASIL DITAMBAHKAN !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');

        redirect('kontruksi');
    }

    public function delete_data_paket_progres_dan_dokumentasi($id_kontruksi_paket)
    {
        //PROSES HAPUS DATA PADA GAMBAR-GAMBAR DOKUMENTASI
        $list_data_kontruksi_full = $this->kontruksi_model->get_data_kontruksi_full($id_kontruksi_paket)->result();
        foreach ($list_data_kontruksi_full as $key) :

            unlink('./assets/kontruksi_foto/' . $key->nama_file_dokumentasi);
            $where_data_dokumentasi = array('id_kontruksi_progres' =>  $key->id_kontruksi_progres);
            $this->kontruksi_model->delete_data($where_data_dokumentasi, 'kontruksi_dokumentasi');

            unlink('./assets/kontruksi_laporan/' . $key->file_laporan);
            $where_data_progres = array('id_kontruksi_paket' => $id_kontruksi_paket);
            $this->kontruksi_model->delete_data($where_data_progres, 'kontruksi_progres');

        endforeach;

        $where_data = array('id_kontruksi_paket' => $id_kontruksi_paket);
        $this->kontruksi_model->delete_data($where_data, 'kontruksi_paket');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													PAKET BERHASIL DIHAPUS !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');

        redirect('kontruksi');
    }


    public function update_paket_proses()
    {
        $data_update = array(
            'id_kontruksi_paket' => $this->input->post('input_id_kontruksi_paket'),
            'id_bidang' => $this->input->post('input_bidang'),
            'nama_paket' => $this->input->post('input_nama_paket'),
            'metode_pemilihan' => $this->input->post('input_metode_pemilihan'),
            'cv_kontraktor' => $this->input->post('input_kontraktor'),
            'cv_pengawas' => $this->input->post('input_pengawas'),
            'nilai_kontrak_kontruksi' => $this->input->post('input_nilai_kotrak'),
            'jangka_waktu' => $this->input->post('input_waktu_pengerjaan'),
            'tanggal_spmk_mulai' => $this->input->post('input_tanggal_spmk_mulai'),
            'tanggal_spmk_selesai' => $this->input->post('input_tanggal_spmk_selesai'),
            'tahun_kontruksi' => $this->input->post('input_tahun'),
        );

        $this->kontruksi_model->update_data_kontruksi_paket($data_update, 'kontruksi_paket');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													PAKET BERHASIL DIUPDATE !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');

        redirect('kontruksi');
    }
}
