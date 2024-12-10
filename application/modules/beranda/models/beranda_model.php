<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Beranda_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    public function get_anggaran_join_rekening_program()
    {
        $this->db->select('*')
            ->from('anggaran')
            ->join('rekening_program', 'anggaran.id_rekening_program = rekening_program.id_rekening_program')
            ->group_by('anggaran.id_rekening_program');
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

/* End of file Siswa_model.php */
