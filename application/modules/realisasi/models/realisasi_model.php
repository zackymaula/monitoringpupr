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
            //->where('tahun = ' . '2024')
            ->group_by('id_bidang, id_rekening_program, id_rekening_kegiatan, id_rekening_kegiatan_sub, id_rekening_belanja, tahun');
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
