<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kontruksi_detail extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('kontruksi_model');
    }

    public function detail($id_kontruksi_paket)
    {
        $data['title'] = 'Detail Progres Kontruksi';

        $data['list_data_kontruksi_paket_detail'] = $this->kontruksi_model->get_data_kontruksi_paket_detail($id_kontruksi_paket)->result();
        $data['list_data_kontruksi_progres_per_kontruksi'] = $this->kontruksi_model->get_data_kontruksi_progres_per_kontruksi($id_kontruksi_paket)->result();
        $data['list_data_kontruksi_dokumentasi'] = $this->kontruksi_model->get_data_kontruksi_dokumentasi()->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_kontruksi_detail');
        $this->load->view('../../templates/footer');
    }


    public function insert_progres_mingguan()
    {
        $nama_file_laporan = '';

        if (!empty($_FILES['input_file_laporan']['name'])) {

            $nama_file_laporan = md5(time() + rand(10, 10000));

            $config['upload_path']          = './assets/kontruksi_laporan/';
            $config['allowed_types']        = 'pdf';
            $config['max_size']             = 10000;
            $config['overwrite']            = TRUE;
            $config['file_name']            = $nama_file_laporan;
            $config['remove_spaces']        = TRUE;
            // $config['max_width']            = 1024;
            // $config['max_height']           = 768;

            $this->load->library('upload', $config);
            $this->upload->do_upload('input_file_laporan');

            $nama_file_laporan_save = $nama_file_laporan . '.pdf';
        }

        $id_kontruksi_paket = $this->input->post('input_id_kontruksi_paket');

        $data_insert = array(
            'id_kontruksi_paket' => $id_kontruksi_paket,
            'minggu_ke' => $this->input->post('input_minggu_ke'),
            'periode_start' => $this->input->post('input_tanggal_periode_mulai'),
            'periode_stop' => $this->input->post('input_tanggal_periode_selesai'),
            'rencana_pekerjaan' => $this->input->post('input_rencana_pekerjaan'),
            'realisasi_pekerjaan' => $this->input->post('input_realisasi_pekerjaan'),
            'kendala' => $this->input->post('input_kendala'),
            'tindak_lanjut' => $this->input->post('input_tindak_lanjut'),
            'file_laporan' => $nama_file_laporan_save
        );


        $this->kontruksi_model->insert_data($data_insert, 'kontruksi_progres');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> PROGRES MINGGUAN BERHASIL DITAMBAHKAN !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi/kontruksi_detail/detail/' . $id_kontruksi_paket);
    }

    public function delete_progres_mingguan()
    {
        $id_kontruksi_paket = $this->input->post('input_id_kontruksi_paket');
        $id_kontruksi_progres = $this->input->post('input_id_kontruksi_progres');
        $nama_file_laporan = $this->input->post('input_file_laporan');

        //PROSES HAPUS DATA PADA GAMBAR-GAMBAR DOKUMENTASI
        $list_data_kontruksi_dokumentasi_per_progres = $this->kontruksi_model->get_data_kontruksi_dokumentasi_per_progres($id_kontruksi_progres)->result();
        foreach ($list_data_kontruksi_dokumentasi_per_progres as $key) :
            unlink('./assets/kontruksi_foto/' . $key->nama_file);
        endforeach;
        $where_data_dokumentasi = array('id_kontruksi_progres' => $id_kontruksi_progres);
        $this->kontruksi_model->delete_data($where_data_dokumentasi, 'kontruksi_dokumentasi');

        //HAPUS FILE LAPORAN MINGGUAN
        unlink('./assets/kontruksi_laporan/' . $nama_file_laporan);

        //HAPUS DATA PROGRES MINGGUAN
        $where_data_progres_mingguan = array('id_kontruksi_progres' => $id_kontruksi_progres);
        $this->kontruksi_model->delete_data($where_data_progres_mingguan, 'kontruksi_progres');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> PROGRES MINGGUAN BERHASIL DIHAPUS !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi/kontruksi_detail/detail/' . $id_kontruksi_paket);
    }


    public function update_progres_mingguan()
    {
        $id_kontruksi_paket = $this->input->post('input_id_kontruksi_paket');
        $nama_file_laporan = $this->input->post('input_file_laporan_lama');

        //$nama_file_laporan = '';

        if (!empty($_FILES['input_file_laporan_baru']['name'])) {

            //HAPUS YANG LAMA DAHULU
            unlink('./assets/kontruksi_laporan/' . $nama_file_laporan);

            $nama_file_laporan = md5(time() + rand(10, 10000));

            $config['upload_path']          = './assets/kontruksi_laporan/';
            $config['allowed_types']        = 'pdf';
            $config['max_size']             = 10000;
            $config['overwrite']            = TRUE;
            $config['file_name']            = $nama_file_laporan;
            $config['remove_spaces']        = TRUE;
            // $config['max_width']            = 1024;
            // $config['max_height']           = 768;

            $this->load->library('upload', $config);
            $this->upload->do_upload('input_file_laporan_baru');

            $nama_file_laporan_save = $nama_file_laporan . '.pdf';
        } else {
            $nama_file_laporan_save = $nama_file_laporan;
        }

        $data_update = array(
            'id_kontruksi_progres' => $this->input->post('input_id_kontruksi_progres'),
            'minggu_ke' => $this->input->post('input_minggu_ke'),
            'periode_start' => $this->input->post('input_tanggal_periode_mulai'),
            'periode_stop' => $this->input->post('input_tanggal_periode_selesai'),
            'rencana_pekerjaan' => $this->input->post('input_rencana_pekerjaan'),
            'realisasi_pekerjaan' => $this->input->post('input_realisasi_pekerjaan'),
            'kendala' => $this->input->post('input_kendala'),
            'tindak_lanjut' => $this->input->post('input_tindak_lanjut'),
            'file_laporan' => $nama_file_laporan_save
        );


        $this->kontruksi_model->update_data_kontruksi_progres($data_update, 'kontruksi_progres');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> PROGRES MINGGUAN BERHASIL DIUPDATE !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi/kontruksi_detail/detail/' . $id_kontruksi_paket);
    }


    public function update_status_paket()
    {
        $id_kontruksi_paket = $this->input->post('input_id_kontruksi_paket');
        $status_progres = $this->input->post('input_status_progres_sekarang');
        if ($status_progres == 'Selesai') {
            $status_progres = 'Belum Selesai';
        } else {
            $status_progres = 'Selesai';
        }

        $data_update = array(
            'id_kontruksi_paket' => $id_kontruksi_paket,
            'status_progres' => $status_progres,
        );

        $this->kontruksi_model->update_data_kontruksi_paket($data_update, 'kontruksi_paket');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> PAKET BERHASIL DIRUBAH STATUSNYA !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi/kontruksi_detail/detail/' . $id_kontruksi_paket);
    }

    public function upload_gambar_progres_mingguan()
    {
        $nama_file_gambar = '';

        if (!empty($_FILES['input_file_gambar']['name'])) {

            // $file_name = $_FILES['userfile']['name'];
            $file_ext = pathinfo($_FILES['input_file_gambar']['name'], PATHINFO_EXTENSION);

            $nama_file_gambar = md5(time() + rand(10, 10000));

            $config['upload_path']          = './assets/kontruksi_foto/';
            $config['allowed_types']        = 'jpg|jpeg|png';
            $config['max_size']             = 10000;
            $config['overwrite']            = TRUE;
            $config['file_name']            = $nama_file_gambar;
            $config['remove_spaces']        = TRUE;
            // $config['max_width']            = 1024;
            // $config['max_height']           = 768;

            $this->load->library('upload', $config);
            $this->upload->do_upload('input_file_gambar');

            $nama_file_gambar_save = $nama_file_gambar . '.' . $file_ext;
        }

        $id_kontruksi_paket = $this->input->post('input_id_kontruksi_paket');
        $id_kontruksi_progres = $this->input->post('input_id_kontruksi_progres');

        $data_insert = array(
            'id_kontruksi_progres' => $id_kontruksi_progres,
            'nama_file' => $nama_file_gambar_save
        );


        $this->kontruksi_model->insert_data($data_insert, 'kontruksi_dokumentasi');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> DOKUMENTASI BERHASIL DIUPLOAD !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi/kontruksi_detail/detail/' . $id_kontruksi_paket);
    }

    public function delete_gambar_progres_mingguan($id)
    {
        list($id_kontruksi_paket, $id_kontruksi_dokumentasi, $nama_file) = explode('-', $id);

        unlink('./assets/kontruksi_foto/' . $nama_file);

        $where_data = array('id_kontruksi_dokumentasi' => $id_kontruksi_dokumentasi);
        $this->kontruksi_model->delete_data($where_data, 'kontruksi_dokumentasi');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> DOKUMENTASI BERHASIL DIHAPUS !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi/kontruksi_detail/detail/' . $id_kontruksi_paket);
    }
}
