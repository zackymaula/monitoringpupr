<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Belanja extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekening_model');
    }

    public function index()
    {
        $data['title'] = 'Rekening Belanja';

        $data['rekening_belanja'] = $this->rekening_model->get_data('rekening_belanja')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja');
        $this->load->view('../../templates/footer');
    }

    public function sub()
    {
        $data['title'] = 'Sub Belanja';

        $data['rekening_belanja_sub'] = $this->rekening_model->get_data('rekening_belanja_sub')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_sub');
        $this->load->view('../../templates/footer');
    }

    public function sub_rincian()
    {
        $data['title'] = 'Rincian';

        $data['rekening_belanja_sub_rincian'] = $this->rekening_model->get_data('rekening_belanja_sub_rincian')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_belanja_sub_rincian');
        $this->load->view('../../templates/footer');
    }


    // INSERT DATA
    public function insert_belanja()
    {
        $data = array(
            'kode_rekening_belanja' => $this->input->post('kode_rekening_belanja'),
            'nama_rekening_belanja' => $this->input->post('nama_rekening_belanja'),
        );

        $this->rekening_model->insert_data($data, 'rekening_belanja');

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
        redirect('rekening/rekening_belanja');
    }


    public function insert_belanja_sub()
    {
        $data = array(
            'nama_rekening_belanja_sub' => $this->input->post('nama_rekening_belanja_sub'),
        );

        $this->rekening_model->insert_data($data, 'rekening_belanja_sub');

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
        redirect('rekening/rekening_belanja/sub');
    }

    public function insert_belanja_sub_rincian()
    {
        $data = array(
            'nama_rekening_belanja_sub_rincian' => $this->input->post('nama_rekening_belanja_sub_rincian'),
        );

        $this->rekening_model->insert_data($data, 'rekening_belanja_sub_rincian');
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
        redirect('rekening/rekening_belanja/sub_rincian');
    }


    //DELETE DATA
    function delete_belanja($id)
    {
        $where = array('id_rekening_belanja' => $id);
        $this->rekening_model->delete_data($where, 'rekening_belanja');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> DATA BERHASIL DIHAPUS !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('rekening/rekening_belanja');
    }

    function delete_belanja_sub($id)
    {
        $where = array('id_rekening_belanja_sub' => $id);
        $this->rekening_model->delete_data($where, 'rekening_belanja_sub');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> DATA BERHASIL DIHAPUS !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('rekening/rekening_belanja/sub');
    }

    function delete_belanja_sub_rincian($id)
    {
        $where = array('id_rekening_belanja_sub_rincian' => $id);
        $this->rekening_model->delete_data($where, 'rekening_belanja_sub_rincian');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> DATA BERHASIL DIHAPUS !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('rekening/rekening_belanja/sub_rincian');
    }


    //UPDATE DATA
    function update_belanja($id)
    {
        $data_update = array(
            'id_rekening_belanja' => $id,
            'kode_rekening_belanja' => $this->input->post('input_kode'),
            'nama_rekening_belanja' => $this->input->post('input_nama')
        );

        $this->rekening_model->update_belanja($data_update, 'rekening_belanja');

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

        redirect('rekening/rekening_belanja');
    }

    function update_belanja_sub($id)
    {
        $data_update = array(
            'id_rekening_belanja_sub' => $id,
            'nama_rekening_belanja_sub' => $this->input->post('input_nama')
        );

        $this->rekening_model->update_belanja_sub($data_update, 'rekening_belanja_sub');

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

        redirect('rekening/rekening_belanja/sub');
    }

    function update_belanja_sub_rincian($id)
    {
        $data_update = array(
            'id_rekening_belanja_sub_rincian' => $id,
            'nama_rekening_belanja_sub_rincian' => $this->input->post('input_nama')
        );

        $this->rekening_model->update_belanja_sub_rincian($data_update, 'rekening_belanja_sub_rincian');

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

        redirect('rekening/rekening_belanja/sub_rincian');
    }
}
