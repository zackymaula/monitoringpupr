<?php

defined('BASEPATH') or exit('No direct script access allowed');

class List_kontruksi_model extends CI_Model
{
    //CARA 2 - Datatables ServerSide
    var $table = 'view_kontruksi'; //nama tabel dari database
    var $column_order = array(
        null,
        'nama_bidang',
        'nama_paket',
        'metode_pemilihan',
        'cv_kontraktor',
        'cv_pengawas',
        'nilai_kontrak_kontruksi',
        'jangka_waktu',
        'tanggal_spmk_mulai',
        'tanggal_spmk_selesai',
        'tahun_kontruksi',
        'minggu_ke_terakhir',
        'rencana_pekerjaan_terakhir',
        'realisasi_pekerjaan_terakhir',
        'status_progres',
    ); //Sesuaikan dengan field
    var $column_search = array(
        'nama_bidang',
        'nama_paket',
        'metode_pemilihan',
        'cv_kontraktor',
        'cv_pengawas',
        'nilai_kontrak_kontruksi',
        'jangka_waktu',
        'tanggal_spmk_mulai',
        'tanggal_spmk_selesai',
        'tahun_kontruksi',
        'minggu_ke_terakhir',
        'rencana_pekerjaan_terakhir',
        'realisasi_pekerjaan_terakhir',
        'status_progres',
    ); //field yang diizin untuk pencarian 
    var $order = array('status_progres' => 'asc'); // default order 

    private function _get_datatables_query($FilterTahun, $FilterNamaBidang, $FilterMetodePemilihan)
    {

        $this->db->from($this->table);

        $i = 0;

        foreach ($this->column_search as $item) // looping awal
        {
            if ($_POST['search']['value']) // jika datatable mengirimkan pencarian dengan metode POST
            {

                if ($i === 0) // looping awal
                {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        //FILTER
        if ($FilterTahun != NULL) {
            $this->db->where("tahun_kontruksi = '" . $FilterTahun . "'");
        }

        if ($FilterNamaBidang != NULL) {
            $this->db->where("nama_bidang = '" . $FilterNamaBidang . "'");
        }

        if ($FilterMetodePemilihan != NULL) {
            $this->db->where("metode_pemilihan = '" . $FilterMetodePemilihan . "'");
        }

        //VIEW SESUAI BIDANG.
        $user = $this->session->userdata('user');
        extract($user);
        if ($id_bidang != '0') {
            $this->db->where("id_bidang = '" . $id_bidang . "'");
        }

        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables($FilterTahun, $FilterNamaBidang, $FilterMetodePemilihan)
    {
        $this->_get_datatables_query($FilterTahun, $FilterNamaBidang, $FilterMetodePemilihan);
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered($FilterTahun, $FilterNamaBidang, $FilterMetodePemilihan)
    {
        $this->_get_datatables_query($FilterTahun, $FilterNamaBidang, $FilterMetodePemilihan);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}
