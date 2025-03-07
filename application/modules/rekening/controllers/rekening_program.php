<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_Program extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekening_model');
    }

    public function index()
    {
        $data['title'] = 'Rekening Program';

        $data['rekening_program'] = $this->rekening_model->get_data('rekening_program')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_rekening_program');
        $this->load->view('../../templates/footer');
    }

    public function insert()
    {
        $data = array(
            'kode_rekening_program' => $this->input->post('kode_rekening_program'),
            'nama_rekening_program' => $this->input->post('nama_rekening_program'),
        );

        $this->rekening_model->insert_data($data, 'rekening_program');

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
        redirect('rekening/rekening_program');
    }

    //DELETE DATA
    function delete($id)
    {
        $where = array('id_rekening_program' => $id);
        $this->rekening_model->delete_data($where, 'rekening_program');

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

        redirect('rekening/rekening_program');
    }

    //UPDATE DATA
    function update($id)
    {
        $data_update = array(
            'id_rekening_program' => $id,
            'kode_rekening_program' => $this->input->post('input_kode'),
            'nama_rekening_program' => $this->input->post('input_nama')
        );

        $this->rekening_model->update_program($data_update, 'rekening_program');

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

        redirect('rekening/rekening_program');
    }
}
