<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Beranda_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    public function get_total_anggaran()
    {
        $this->db->select('SUM(nominal_anggaran) AS anggaran_total, tahun')
            ->from('anggaran');
        return $this->db->get();
    }

    public function get_anggaran_join_bidang()
    {
        $this->db->select('bidang.id_bidang, bidang.nama_bidang, SUM(nominal_anggaran) AS total_anggaran_bidang')
            ->from('anggaran')
            ->join('bidang', 'anggaran.id_bidang = bidang.id_bidang', 'right')
            ->group_by('bidang.id_bidang');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_program()
    {
        $this->db->select('*, SUM(nominal_anggaran) AS total_rekening_program')
            ->from('anggaran')
            ->join('rekening_program', 'anggaran.id_rekening_program = rekening_program.id_rekening_program')
            ->group_by('anggaran.id_rekening_program');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_kegiatan()
    {
        $this->db->select('*, SUM(nominal_anggaran) AS total_rekening_kegiatan')
            ->from('anggaran')
            ->join('rekening_kegiatan', 'anggaran.id_rekening_kegiatan = rekening_kegiatan.id_rekening_kegiatan')
            ->group_by('anggaran.id_rekening_kegiatan');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_kegiatan_sub()
    {
        $this->db->select('*, SUM(nominal_anggaran) AS total_rekening_kegiatan_sub')
            ->from('anggaran')
            ->join('rekening_kegiatan_sub', 'anggaran.id_rekening_kegiatan_sub = rekening_kegiatan_sub.id_rekening_kegiatan_sub')
            ->group_by('anggaran.id_rekening_kegiatan_sub');
        return $this->db->get();
    }

    // public function get_anggaran_join_rekening_belanja2()
    // {
    //     // SELECT *, SUM(nominal_anggaran) AS total 
    //     // FROM anggaran
    //     // JOIN rekening_belanja
    //     // ON anggaran.id_rekening_belanja = rekening_belanja.id_rekening_belanja
    //     // GROUP BY anggaran.id_rekening_kegiatan_sub, anggaran.id_rekening_belanja
    //     $this->db->select('*')
    //         ->from('anggaran')
    //         ->join('rekening_belanja', 'anggaran.id_rekening_belanja = rekening_belanja.id_rekening_belanja');
    //     //->group_by('anggaran.id_rekening_belanja');
    //     return $this->db->get();
    // }

    public function get_anggaran_join_rekening_belanja()
    {
        $this->db->select('*, SUM(nominal_anggaran) AS total_rekening_belanja')
            ->from('anggaran')
            ->join('rekening_belanja', 'anggaran.id_rekening_belanja = rekening_belanja.id_rekening_belanja')
            ->group_by('anggaran.id_rekening_kegiatan_sub, anggaran.id_rekening_belanja');
        return $this->db->get();
    }

    // public function get_anggaran_join_rekening_belanja_sub2()
    // {
    //     // SELECT *, SUM(nominal_anggaran) AS total 
    //     // FROM anggaran
    //     // JOIN rekening_belanja_sub
    //     // ON anggaran.id_rekening_belanja_sub = rekening_belanja_sub.id_rekening_belanja_sub
    //     // GROUP BY anggaran.id_rekening_kegiatan_sub, anggaran.id_rekening_belanja, anggaran.id_rekening_belanja_sub
    //     $this->db->select('*')
    //         ->from('anggaran')
    //         ->join('rekening_belanja_sub', 'anggaran.id_rekening_belanja_sub = rekening_belanja_sub.id_rekening_belanja_sub');
    //     //->group_by('anggaran.id_rekening_belanja_sub');
    //     return $this->db->get();
    // }

    public function get_anggaran_join_rekening_belanja_sub()
    {
        $this->db->select('*, SUM(nominal_anggaran) AS total_rekening_belanja_sub')
            ->from('anggaran')
            ->join('rekening_belanja_sub', 'anggaran.id_rekening_belanja_sub = rekening_belanja_sub.id_rekening_belanja_sub')
            ->group_by('anggaran.id_rekening_kegiatan_sub, anggaran.id_rekening_belanja, anggaran.id_rekening_belanja_sub');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_belanja_sub_rincian()
    {
        $this->db->select('*')
            ->from('anggaran')
            ->join('rekening_belanja_sub_rincian', 'anggaran.id_rekening_belanja_sub_rincian = rekening_belanja_sub_rincian.id_rekening_belanja_sub_rincian');
        //->group_by('anggaran.id_rekening_belanja_sub');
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
