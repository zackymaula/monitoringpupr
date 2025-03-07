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

        $data['list_kegiatan_sub'] = $this->anggaran_model->get_list_kegiatan_sub()->result();
        $data['pengguna'] = $this->anggaran_model->get_data_pengguna_prioritas_3()->result();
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

    // public function proses_sebelum_view_klik_edit_pada_list($id_pengguna, $id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)
    // {
    //     $id =  $id_pengguna . '-' .  $id_bidang . '-' . $id_rekening_program . '-' . $id_rekening_kegiatan . '-' . $id_rekening_kegiatan_sub . '-' . $tahun;
    //     redirect('anggaran/input/' . $id);
    // }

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
        $data['total_anggaran_sub_kegiatan'] = $this->anggaran_model->get_total_anggaran_sub_kegiatan($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)->result();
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
        $id_rekening_belanja = $this->input->post('input_rekening_belanja');
        $id_rekening_belanja_sub = $this->input->post('input_rekening_belanja_sub');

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
                'id_rekening_belanja' => $id_rekening_belanja,
                'id_rekening_belanja_sub' => $id_rekening_belanja_sub,
                'id_rekening_belanja_sub_rincian' => $this->input->post('input_rekening_belanja_sub_rincian'),
                'spesifikasi' => $this->input->post('input_spesifikasi'),
                'nominal_anggaran' => $this->input->post('input_anggaran'),
                'kontrak' => $kontrak,
            );
        }

        $this->anggaran_model->insert_data($data_input, 'anggaran');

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
        $this->session->set_flashdata('last_id_rekening_belanja', $id_rekening_belanja);
        $this->session->set_flashdata('last_id_rekening_belanja_sub', $id_rekening_belanja_sub);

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

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i>  DATA BERHASIL DIHAPUS !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        $id =  $id_pengguna . '-' .  $id_bidang . '-' . $id_rekening_program . '-' . $id_rekening_kegiatan . '-' . $id_rekening_kegiatan_sub . '-' . $tahun;
        redirect('anggaran/input/' . $id);
    }

    //UPDATE DATA
    function update_proses($id_anggaran)
    {
        $data_anggaran = $this->anggaran_model->get_data_anggaran($id_anggaran)->row_array();

        $id_pengguna = $data_anggaran['id_pengguna'];
        $id_bidang = $data_anggaran['id_bidang'];
        $id_rekening_program = $data_anggaran['id_rekening_program'];
        $id_rekening_kegiatan = $data_anggaran['id_rekening_kegiatan'];
        $id_rekening_kegiatan_sub = $data_anggaran['id_rekening_kegiatan_sub'];
        $tahun = $data_anggaran['tahun'];


        $kontrak = $this->input->post('input_kontrak');
        if ($kontrak == '') {
            $kontrak = '0';
        }

        $data_update = array(
            'id_anggaran' => $id_anggaran,
            'spesifikasi' => $this->input->post('input_spesifikasi'),
            'nominal_anggaran' => $this->input->post('input_anggaran'),
            'kontrak' => $kontrak,
        );

        $this->anggaran_model->update_anggaran($data_update, 'anggaran');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i>  DATA BERHASIL DIUPDATE !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        $id =  $id_pengguna . '-' .  $id_bidang . '-' . $id_rekening_program . '-' . $id_rekening_kegiatan . '-' . $id_rekening_kegiatan_sub . '-' . $tahun;
        redirect('anggaran/input/' . $id);
    }
}
