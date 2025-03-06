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

        $data['total_anggaran_sub_kegiatan'] = $this->realisasi_model->get_total_anggaran_sub_kegiatan($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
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

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> DATA REALISASI BERHASIL DIUPDATE !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('realisasi/belanja_detail/' . $id);
    }


    public function edit_data_kontrak($id_kontrak, $id)
    {
        $data_update = array(
            'id_kontrak' => $id_kontrak,
            'nilai_kontrak' => $this->input->post('input_nilai_kontrak'),
            'spk_nomor' => $this->input->post('input_spk_nomor'),
            'spk_tanggal' => $this->input->post('input_spk_tanggal'),
            'spmk_nomor' => $this->input->post('input_spmk_nomor'),
            'spmk_tanggal' => $this->input->post('input_spmk_tanggal'),
            'spmk_tanggal_akhir' => $this->input->post('input_spmk_tanggal_akhir'),
            'waktu_pengerjaan' => $this->input->post('input_waktu_pengerjaan'),
            'cv_nama' => $this->input->post('input_cv_nama'),
            'cv_alamat' => $this->input->post('input_cv_alamat'),
            'bast_nomor' => $this->input->post('input_bast_nomor')
        );

        $this->realisasi_model->update_data_kontrak($data_update, 'kontrak');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> DATA KONTRAK BERHASIL DIUPDATE !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('realisasi/belanja_detail/' . $id);
    }
}
