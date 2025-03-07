<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Kegiatan_Sub extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekening_model');
    }

    public function index()
    {
        $data['title'] = 'Rekening Sub Kegiatan';

        $data['rekening_kegiatan_sub'] = $this->rekening_model->get_data('rekening_kegiatan_sub')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_kegiatan_sub');
        $this->load->view('../../templates/footer');
    }

    public function insert()
    {
        $data = array(
            'kode_rekening_kegiatan_sub' => $this->input->post('kode_rekening_kegiatan_sub'),
            'nama_rekening_kegiatan_sub' => $this->input->post('nama_rekening_kegiatan_sub'),
        );

        $this->rekening_model->insert_data($data, 'rekening_kegiatan_sub');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i>  DATA BERHASIL DITAMBAHKAN !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');
        redirect('rekening/rekening_kegiatan_sub');
    }

    //DELETE DATA
    function delete($id)
    {
        $where = array('id_rekening_kegiatan_sub' => $id);
        $this->rekening_model->delete_data($where, 'rekening_kegiatan_sub');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i>   DATA BERHASIL DIHAPUS !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('rekening/rekening_kegiatan_sub');
    }

    //UPDATE DATA
    function update($id)
    {
        $data_update = array(
            'id_rekening_kegiatan_sub' => $id,
            'kode_rekening_kegiatan_sub' => $this->input->post('input_kode'),
            'nama_rekening_kegiatan_sub' => $this->input->post('input_nama')
        );

        $this->rekening_model->update_kegiatan_sub($data_update, 'rekening_kegiatan_sub');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> DATA BERHASIL DIUPDATE !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('rekening/rekening_kegiatan_sub');
    }
}
