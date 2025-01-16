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
        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
													Data berhasil ditambahkan !
													<button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
												</div>');
        redirect('rekening/rekening_kegiatan_sub');
    }

    //DELETE DATA
    function delete($id)
    {
        $where = array('id_rekening_kegiatan_sub' => $id);
        $this->rekening_model->delete_data($where, 'rekening_kegiatan_sub');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                    DATA BERHASIL DIHAPUS !
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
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

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                        DATA BERHASIL DIUPDATE !
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true" aria-label="Close"></button>
                                                    </div>');

        redirect('rekening/rekening_kegiatan_sub');
    }
}
