<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pencarian_seluruh_data_model extends CI_Model
{
    //CARA 1 - Datatables ServerSide
    // function searchAndDisplay($katakunci = null, $start = 0, $length = 0)
    // {
    //     $builder = $this->db->from('view_anggaran_full');

    //     if ($katakunci) {
    //         $arr_katakunci = explode(" ", $katakunci);
    //         foreach ($arr_katakunci as $kata) {
    //             $builder = $builder->or_like('nama_bidang', $kata);
    //             $builder = $builder->or_like('nip', $kata);
    //             $builder = $builder->or_like('nama', $kata);
    //             $builder = $builder->or_like('kode_rekening_program', $kata);
    //         }
    //     }

    //     if ($start != 0 || $length != 0) {
    //         $builder = $builder->limit($length, $start);
    //     }

    //     return $builder->order_by('nama_bidang', 'ASC')->get()->result();
    // }

    //CARA 2 - Datatables ServerSide
    var $table = 'view_anggaran_full'; //nama tabel dari database
    var $column_order = array(
        null,
        'nama_bidang',
        'nip',
        'nama',
        'kode_rekening_program',
        'nama_rekening_program',
        'kode_rekening_kegiatan',
        'nama_rekening_kegiatan',
        'kode_rekening_kegiatan_sub',
        'nama_rekening_kegiatan_sub',
        'kode_rekening_belanja',
        'nama_rekening_belanja',
        'nama_rekening_belanja_sub',
        'nama_rekening_belanja_sub_rincian',
        'spesifikasi',
        'tahun',
        'nominal_anggaran',
        'nominal_bulan_1',
        'nominal_bulan_2',
        'nominal_bulan_3',
        'nominal_bulan_4',
        'nominal_bulan_5',
        'nominal_bulan_6',
        'nominal_bulan_7',
        'nominal_bulan_8',
        'nominal_bulan_9',
        'nominal_bulan_10',
        'nominal_bulan_11',
        'nominal_bulan_12',
        'total_realisasi',
        'sisa_anggaran',
        'nilai_kontrak',
        'spk_nomor',
        'spk_tanggal',
        'spmk_nomor',
        'spmk_tanggal',
        'spmk_tanggal_akhir',
        'waktu_pengerjaan',
        'cv_nama',
        'cv_alamat',
        'bast_nomor'
    ); //Sesuaikan dengan field
    var $column_search = array(
        'nama_bidang',
        'nip',
        'nama',
        'kode_rekening_program',
        'nama_rekening_program',
        'kode_rekening_kegiatan',
        'nama_rekening_kegiatan',
        'kode_rekening_kegiatan_sub',
        'nama_rekening_kegiatan_sub',
        'kode_rekening_belanja',
        'nama_rekening_belanja',
        'nama_rekening_belanja_sub',
        'nama_rekening_belanja_sub_rincian',
        'spesifikasi',
        'tahun',
        'nominal_anggaran',
        'nominal_bulan_1',
        'nominal_bulan_2',
        'nominal_bulan_3',
        'nominal_bulan_4',
        'nominal_bulan_5',
        'nominal_bulan_6',
        'nominal_bulan_7',
        'nominal_bulan_8',
        'nominal_bulan_9',
        'nominal_bulan_10',
        'nominal_bulan_11',
        'nominal_bulan_12',
        'total_realisasi',
        'sisa_anggaran',
        'nilai_kontrak',
        'spk_nomor',
        'spk_tanggal',
        'spmk_nomor',
        'spmk_tanggal',
        'spmk_tanggal_akhir',
        'waktu_pengerjaan',
        'cv_nama',
        'cv_alamat',
        'bast_nomor'
    ); //field yang diizin untuk pencarian 
    var $order = array('nama_bidang' => 'asc'); // default order 

    private function _get_datatables_query($FilterTahun, $FilterNamaBidang, $FilterPengguna, $FilterSubKegiatan, $FilterBelanja)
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
        if ($FilterTahun != NULL) {
            $this->db->where("tahun = '" . $FilterTahun . "'");
        }

        if ($FilterNamaBidang != NULL) {
            $this->db->where("nama_bidang = '" . $FilterNamaBidang . "'");
        }

        if ($FilterPengguna != NULL) {
            $this->db->where("nip = '" . $FilterPengguna . "'");
        }

        if ($FilterSubKegiatan != NULL) {
            $this->db->where("kode_rekening_kegiatan_sub = '" . $FilterSubKegiatan . "'");
        }

        if ($FilterBelanja != NULL) {
            $this->db->where("kode_rekening_belanja = '" . $FilterBelanja . "'");
        }

        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables($FilterTahun, $FilterNamaBidang, $FilterPengguna, $FilterSubKegiatan, $FilterBelanja)
    {
        $this->_get_datatables_query($FilterTahun, $FilterNamaBidang, $FilterPengguna, $FilterSubKegiatan, $FilterBelanja);
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered($FilterTahun, $FilterNamaBidang, $FilterPengguna, $FilterSubKegiatan, $FilterBelanja)
    {
        $this->_get_datatables_query($FilterTahun, $FilterNamaBidang, $FilterPengguna, $FilterSubKegiatan, $FilterBelanja);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}
