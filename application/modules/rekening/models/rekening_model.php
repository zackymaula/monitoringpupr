<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Rekening_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    public function insert_data($data, $table)
    {
        $this->db->insert($table, $data);
    }

    public function update_program($data, $table)
    {
        $this->db->where('id_rekening_program', $data['id_rekening_program']);
        $this->db->update($table, $data);
    }

    public function update_kegiatan($data, $table)
    {
        $this->db->where('id_rekening_kegiatan', $data['id_rekening_kegiatan']);
        $this->db->update($table, $data);
    }

    public function update_kegiatan_sub($data, $table)
    {
        $this->db->where('id_rekening_kegiatan_sub', $data['id_rekening_kegiatan_sub']);
        $this->db->update($table, $data);
    }

    public function update_belanja($data, $table)
    {
        $this->db->where('id_rekening_belanja', $data['id_rekening_belanja']);
        $this->db->update($table, $data);
    }

    public function update_belanja_sub($data, $table)
    {
        $this->db->where('id_rekening_belanja_sub', $data['id_rekening_belanja_sub']);
        $this->db->update($table, $data);
    }

    public function update_belanja_sub_rincian($data, $table)
    {
        $this->db->where('id_rekening_belanja_sub_rincian', $data['id_rekening_belanja_sub_rincian']);
        $this->db->update($table, $data);
    }

    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
