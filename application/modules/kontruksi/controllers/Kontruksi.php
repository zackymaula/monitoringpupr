<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kontruksi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('kontruksi_model');
        $this->load->model('list_kontruksi_model');
    }

    public function index()
    {
        $data['title'] = 'Progres Kontruksi';

        $data['list_data_kontruksi_paket'] = $this->kontruksi_model->get_data_kontruksi_paket()->result();

        //untuk form
        $data['list_data_bidang'] = $this->kontruksi_model->get_data('bidang')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_kontruksi');
        $this->load->view('../../templates/footer');
        $this->load->view('v_kontruksi_footer');
    }

    public function insert_paket_proses()
    {
        $data_insert = array(
            'id_bidang' => $this->input->post('input_bidang'),
            'nama_paket' => $this->input->post('input_nama_paket'),
            'metode_pemilihan' => $this->input->post('input_metode_pemilihan'),
            'cv_kontraktor' => $this->input->post('input_kontraktor'),
            'cv_pengawas' => $this->input->post('input_pengawas'),
            'nilai_kontrak_kontruksi' => $this->input->post('input_nilai_kotrak'),
            'jangka_waktu' => $this->input->post('input_waktu_pengerjaan'),
            'tanggal_spmk_mulai' => $this->input->post('input_tanggal_spmk_mulai'),
            'tanggal_spmk_selesai' => $this->input->post('input_tanggal_spmk_selesai'),
            'jenis_kontruksi' => 'kontruksi', //ada yg non kontruksi, tapi belum di masukkan dalam aplikasi
            'tahun_kontruksi' => $this->input->post('input_tahun'),
            'status_progres' => 'Belum Selesai',
        );

        $this->kontruksi_model->insert_data($data_insert, 'kontruksi_paket');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> PAKET BERHASIL DITAMBAHKAN !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi');
    }

    public function delete_data_paket_progres_dan_dokumentasi($id_kontruksi_paket)
    {
        //PROSES HAPUS DATA PADA GAMBAR-GAMBAR DOKUMENTASI
        $list_data_kontruksi_full = $this->kontruksi_model->get_data_kontruksi_full($id_kontruksi_paket)->result();
        foreach ($list_data_kontruksi_full as $key) :

            unlink('./assets/kontruksi_foto/' . $key->nama_file_dokumentasi);
            $where_data_dokumentasi = array('id_kontruksi_progres' =>  $key->id_kontruksi_progres);
            $this->kontruksi_model->delete_data($where_data_dokumentasi, 'kontruksi_dokumentasi');

            unlink('./assets/kontruksi_laporan/' . $key->file_laporan);
            $where_data_progres = array('id_kontruksi_paket' => $id_kontruksi_paket);
            $this->kontruksi_model->delete_data($where_data_progres, 'kontruksi_progres');

        endforeach;

        $where_data = array('id_kontruksi_paket' => $id_kontruksi_paket);
        $this->kontruksi_model->delete_data($where_data, 'kontruksi_paket');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> PAKET BERHASIL DIHAPUS !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi');
    }

    public function update_paket($id_kontruksi_paket)
    {
        $data['title'] = 'Edit Paket';

        $data['list_data_kontruksi_paket'] = $this->kontruksi_model->get_data_kontruksi_paket_detail($id_kontruksi_paket)->result();

        //untuk form
        $data['list_data_bidang'] = $this->kontruksi_model->get_data('bidang')->result();

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_paket_update');
        $this->load->view('../../templates/footer');
    }

    public function update_paket_proses()
    {
        $data_update = array(
            'id_kontruksi_paket' => $this->input->post('input_id_kontruksi_paket'),
            'id_bidang' => $this->input->post('input_bidang'),
            'nama_paket' => $this->input->post('input_nama_paket'),
            'metode_pemilihan' => $this->input->post('input_metode_pemilihan'),
            'cv_kontraktor' => $this->input->post('input_kontraktor'),
            'cv_pengawas' => $this->input->post('input_pengawas'),
            'nilai_kontrak_kontruksi' => $this->input->post('input_nilai_kotrak'),
            'jangka_waktu' => $this->input->post('input_waktu_pengerjaan'),
            'tanggal_spmk_mulai' => $this->input->post('input_tanggal_spmk_mulai'),
            'tanggal_spmk_selesai' => $this->input->post('input_tanggal_spmk_selesai'),
            'tahun_kontruksi' => $this->input->post('input_tahun'),
        );

        $this->kontruksi_model->update_data_kontruksi_paket($data_update, 'kontruksi_paket');

        $this->session->set_flashdata('pesan', '<div class="toast-container">
                                                    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
                                                        <div class="d-flex">
                                                            <div class="toast-body">
                                                                <i class="fas fa-check-circle"></i> PAKET BERHASIL DIUPDATE !
                                                            </div>
                                                            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>');

        redirect('kontruksi');
    }


    function data_list_kontruksi_Ajax()
    {
        if (!$this->session->userdata('user')) {
            redirect('login');
        } else {
            $user = $this->session->userdata('user');
            extract($user);
        }


        // CARA 2 - Datatables ServerSide
        if ($this->input->is_ajax_request() == true) {
            //$this->load->model('Laporan_seluruh_data_model', 'view_anggaran_full');

            $FilterTahun = $this->input->post('FilterTahun');
            $FilterNamaBidang = $this->input->post('FilterNamaBidang');
            $FilterMetodePemilihan = $this->input->post('FilterMetodePemilihan');

            $list = $this->list_kontruksi_model->get_datatables($FilterTahun, $FilterNamaBidang, $FilterMetodePemilihan);

            $data = array();
            $no = $_POST['start'];
            foreach ($list as $field) {

                $no++;
                $row = array();

                //UNTUK KOLOM STATUS PROGRES
                if ($field->status_progres == 'Selesai') {
                    $status_progres = '<span class="badge badge-success">' . $field->status_progres . '</span>';
                } else {
                    $status_progres = '<span class="badge badge-danger">' . $field->status_progres . '</span>';
                };

                $tombol_aksi = '<a href="' . base_url('kontruksi/kontruksi_detail/detail/') . $field->id_kontruksi_paket . '"type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-primary"></i>Detail</a><br>';
                if ($field->status_progres == 'Belum Selesai' and ($hak_akses == '1' or $hak_akses == '3')) {
                    $tombol_aksi = $tombol_aksi .
                        '<a href="' . base_url('kontruksi/update_paket/') . $field->id_kontruksi_paket . '" type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-warning">Edit</a>
                        <a href="' . base_url('kontruksi/delete_data_paket_progres_dan_dokumentasi/') . $field->id_kontruksi_paket . '" type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-danger" onclick="return confirm(\'Apakah Anda yakin ingin menghapus paket?\');">Hapus</a>';
                };
                // '<a href="#editPaket' . $field->id_kontruksi_paket . '" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-xs btn-warning">Edit</a><br>

                $row[] = $no;
                $row[] = $field->nama_bidang;
                $row[] = $field->nama_paket;
                $row[] = $field->metode_pemilihan;
                $row[] = $field->cv_kontraktor;
                $row[] = $field->cv_pengawas;
                $row[] = "Rp " . number_format($field->nilai_kontrak_kontruksi, 0, ",", ".") . ",-";
                $row[] = $field->jangka_waktu . ' Hari';
                $row[] = $field->tanggal_spmk_mulai;
                $row[] = $field->tanggal_spmk_selesai;
                $row[] = $field->tahun_kontruksi;
                $row[] = $field->rencana_pekerjaan_terakhir . ' %';
                $row[] = $field->realisasi_pekerjaan_terakhir . ' %';
                $row[] = $field->realisasi_pekerjaan_terakhir - $field->rencana_pekerjaan_terakhir . ' %';
                $row[] = $status_progres;
                $row[] = $tombol_aksi;
                $data[] = $row;
            }

            $output = array(
                "draw" => $_POST['draw'],
                "recordsTotal" => $this->list_kontruksi_model->count_all(),
                "recordsFiltered" => $this->list_kontruksi_model->count_filtered($FilterTahun, $FilterNamaBidang, $FilterMetodePemilihan),
                "data" => $data,
            );
            //output dalam format JSON
            echo json_encode($output);
        } else {
            exit('Maaf data tidak bisa ditampilkan');
        }
    }
}
