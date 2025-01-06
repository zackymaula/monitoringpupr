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

        $data['anggaran_detail'] = $this->realisasi_model->get_anggaran_detail()->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi');
        $this->load->view('../../templates/footer');
    }

    public function edit_realisasi_belanja($id)
    {
        $data['title'] = 'Realisasi Belanja';

        list($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $id_rekening_belanja, $tahun) = explode('-', $id);

        $data['realisasi_belanja'] = $this->realisasi_model->get_realisasi_belanja($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $id_rekening_belanja, $tahun)->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_realisasi_belanja');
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
													Data realisasi berhasil diupdate !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');

        redirect('realisasi/edit_realisasi_belanja/' . $id);
    }
}
