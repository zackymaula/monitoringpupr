<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Anggaran_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    public function get_anggaran_join_rekening()
    {
        $this->db->select('*, SUM(nominal_anggaran) AS total_rekening_belanja')
            ->from('anggaran')
            ->join('bidang', 'anggaran.id_bidang = bidang.id_bidang')
            ->join('rekening_kegiatan_sub', 'anggaran.id_rekening_kegiatan_sub = rekening_kegiatan_sub.id_rekening_kegiatan_sub')
            ->join('rekening_belanja', 'anggaran.id_rekening_belanja = rekening_belanja.id_rekening_belanja')
            ->group_by('anggaran.id_rekening_kegiatan_sub, anggaran.id_rekening_belanja')
            ->order_by('nama_bidang ASC, kode_rekening_kegiatan_sub ASC, kode_rekening_belanja ASC');
        return $this->db->get();
    }

    public function get_data_pilih($pilih_bidang, $pilih_rekening_program)
    {
        $this->db->select('*')
            ->from('bidang, rekening_program')
            // ->join('rekening_program', 'NATURAL')
            ->where('id_bidang', $pilih_bidang)
            ->where('id_rekening_program', $pilih_rekening_program);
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

    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
