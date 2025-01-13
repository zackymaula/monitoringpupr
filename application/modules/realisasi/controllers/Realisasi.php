<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Realisasi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('realisasi_model');
    }

    public function index()
    {
        $data['title'] = 'Realisasi';

        $data['list_kegiatan_sub'] = $this->realisasi_model->get_list_kegiatan_sub()->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi');
        $this->load->view('../../templates/footer');
    }

    public function belanja_detail($id)
    {
        $data['title'] = 'Realisasi Anggaran';

        list($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun) = explode('-', $id);

        // $data['realisasi_belanja'] = $this->realisasi_model->get_realisasi_belanja($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();

        $data['list_belanja'] = $this->realisasi_model->get_list_belanja($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub'] = $this->realisasi_model->get_list_belanja_sub($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
        $data['list_belanja_sub_rincian'] = $this->realisasi_model->get_list_belanja_sub_rincian($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();


        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_detail');
        $this->load->view('../../templates/footer');
    }

    public function edit_realisasi_belanja_rincian($id_realisasi_rincian, $id)
    {
        $data['title'] = 'Realisasi Belanja';

        $data_update = array(
            'id_realisasi_rincian' => $id_realisasi_rincian,
            'nominal_realisasi' => $this->input->post('nominal_realisasi'),
        );

        $this->realisasi_model->update_data_realisasi_rincian($data_update, 'realisasi_rincian');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													DATA REALISASI BERHASIL DIUPDATE !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');

        redirect('realisasi/belanja_detail/' . $id);
    }
}
