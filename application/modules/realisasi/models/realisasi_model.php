<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Realisasi_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    public function get_anggaran_detail()
    {
        $this->db->select('*')
            ->from('view_anggaran_detail')
            ->group_by('id_bidang, id_rekening_program, id_rekening_kegiatan, id_rekening_kegiatan_sub, id_rekening_belanja, tahun')
            ->order_by('tahun', 'DESC');
        return $this->db->get();
    }

    public function get_realisasi_belanja($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $id_rekening_belanja, $tahun)
    {
        $this->db->select('*')
            ->from('view_anggaran_detail')
            ->join('view_anggaran_realisasi_rincian', 'view_anggaran_detail.id_anggaran = view_anggaran_realisasi_rincian.id_anggaran')
            ->where('view_anggaran_detail.id_bidang', $id_bidang)
            ->where('view_anggaran_detail.id_rekening_program', $id_rekening_program)
            ->where('view_anggaran_detail.id_rekening_kegiatan', $id_rekening_kegiatan)
            ->where('view_anggaran_detail.id_rekening_kegiatan_sub', $id_rekening_kegiatan_sub)
            ->where('view_anggaran_detail.id_rekening_belanja', $id_rekening_belanja)
            ->where('view_anggaran_detail.tahun', $tahun)
            ->order_by('view_anggaran_detail.id_rekening_belanja_sub', 'ASC');
        return $this->db->get();
    }

    public function insert_data($data, $table)
    {
        $this->db->insert($table, $data);
    }

    public function update_data($data, $table)
    {
        $this->db->where('id_anggaran', $data['id_anggaran']);
        $this->db->update($table, $data);
    }

    public function update_data_realisasi_rincian($data, $table)
    {
        $this->db->where('id_realisasi_rincian', $data['id_realisasi_rincian']);
        $this->db->update($table, $data);
    }

    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
