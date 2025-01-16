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
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil ditambahkan !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');
        redirect('rekening/rekening_program');
    }

    //DELETE DATA
    function delete($id)
    {
        $where = array('id_rekening_program' => $id);
        $this->rekening_model->delete_data($where, 'rekening_program');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                            DATA BERHASIL DIHAPUS !
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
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

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                                DATA BERHASIL DIUPDATE !
                                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
                                                            </div>');

        redirect('rekening/rekening_program');
    }
}
