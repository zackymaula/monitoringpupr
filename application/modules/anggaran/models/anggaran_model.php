<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Anggaran_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    // public function get_anggaran_join_rekening()
    // {
    //     $this->db->select('*, SUM(nominal_anggaran) AS total_rekening_belanja')
    //         ->from('anggaran')
    //         ->join('bidang', 'anggaran.id_bidang = bidang.id_bidang')
    //         ->join('rekening_kegiatan_sub', 'anggaran.id_rekening_kegiatan_sub = rekening_kegiatan_sub.id_rekening_kegiatan_sub')
    //         ->join('rekening_belanja', 'anggaran.id_rekening_belanja = rekening_belanja.id_rekening_belanja')
    //         ->group_by('anggaran.id_rekening_kegiatan_sub, anggaran.id_rekening_belanja')
    //         ->order_by('nama_bidang ASC, kode_rekening_kegiatan_sub ASC, kode_rekening_belanja ASC');
    //     return $this->db->get();
    // }

    public function get_data_pilih(
        $pilih_bidang,
        $pilih_rekening_program,
        $pilih_rekening_kegiatan,
        $pilih_rekening_kegiatan_sub,
        $pilih_rekening_belanja,
        $pilih_rekening_belanja_sub
    ) {
        $this->db->select('*')
            ->from('bidang, rekening_program, rekening_kegiatan, rekening_kegiatan_sub, rekening_belanja, rekening_belanja_sub')
            ->where('id_bidang', $pilih_bidang)
            ->where('id_rekening_program', $pilih_rekening_program)
            ->where('id_rekening_kegiatan', $pilih_rekening_kegiatan)
            ->where('id_rekening_kegiatan_sub', $pilih_rekening_kegiatan_sub)
            ->where('id_rekening_belanja', $pilih_rekening_belanja)
            ->where('id_rekening_belanja_sub', $pilih_rekening_belanja_sub);
        return $this->db->get();
    }

    public function get_data_pilih_belanja_sub_rincian(
        $pilih_bidang,
        $pilih_rekening_program,
        $pilih_rekening_kegiatan,
        $pilih_rekening_kegiatan_sub,
        $pilih_rekening_belanja,
        $pilih_rekening_belanja_sub,
        $pilih_tahun
    ) {
        $this->db->select('*')
            ->from('anggaran')
            ->join('bidang', 'anggaran.id_bidang = bidang.id_bidang')
            ->join('rekening_program', 'anggaran.id_rekening_program = rekening_program.id_rekening_program')
            ->join('rekening_kegiatan', 'anggaran.id_rekening_kegiatan = rekening_kegiatan.id_rekening_kegiatan')
            ->join('rekening_kegiatan_sub', 'anggaran.id_rekening_kegiatan_sub = rekening_kegiatan_sub.id_rekening_kegiatan_sub')
            ->join('rekening_belanja', 'anggaran.id_rekening_belanja = rekening_belanja.id_rekening_belanja')
            ->join('rekening_belanja_sub', 'anggaran.id_rekening_belanja_sub = rekening_belanja_sub.id_rekening_belanja_sub')
            ->join('rekening_belanja_sub_rincian', 'anggaran.id_rekening_belanja_sub_rincian = rekening_belanja_sub_rincian.id_rekening_belanja_sub_rincian')
            ->where('anggaran.id_bidang', $pilih_bidang)
            ->where('anggaran.id_rekening_program', $pilih_rekening_program)
            ->where('anggaran.id_rekening_kegiatan', $pilih_rekening_kegiatan)
            ->where('anggaran.id_rekening_kegiatan_sub', $pilih_rekening_kegiatan_sub)
            ->where('anggaran.id_rekening_belanja', $pilih_rekening_belanja)
            ->where('anggaran.id_rekening_belanja_sub', $pilih_rekening_belanja_sub)
            ->where('anggaran.tahun', $pilih_tahun);
        return $this->db->get();
    }

    public function insert_data($data, $table)
    {
        //INSERT ANGGARAN
        $this->db->trans_start();
        $this->db->insert($table, $data);
        $insert_id_anggaran = $this->db->insert_id();

        //INSERT REALISASI RINCIAN
        $data_realisasi_rincian_bulan_1 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_1);
        $insert_id_realisasi_rincian_bulan_1 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_2 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_2);
        $insert_id_realisasi_rincian_bulan_2 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_3 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_3);
        $insert_id_realisasi_rincian_bulan_3 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_4 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_4);
        $insert_id_realisasi_rincian_bulan_4 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_5 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_5);
        $insert_id_realisasi_rincian_bulan_5 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_6 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_6);
        $insert_id_realisasi_rincian_bulan_6 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_7 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_7);
        $insert_id_realisasi_rincian_bulan_7 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_8 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_8);
        $insert_id_realisasi_rincian_bulan_8 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_9 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_9);
        $insert_id_realisasi_rincian_bulan_9 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_10 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_10);
        $insert_id_realisasi_rincian_bulan_10 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_11 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_11);
        $insert_id_realisasi_rincian_bulan_11 = $this->db->insert_id();
        $data_realisasi_rincian_bulan_12 = array('id_anggaran' => $insert_id_anggaran, 'nominal_realisasi' => '0');
        $this->db->insert('realisasi_rincian', $data_realisasi_rincian_bulan_12);
        $insert_id_realisasi_rincian_bulan_12 = $this->db->insert_id();

        //INSERT REALISASI
        $data_realisasi = array(
            'id_anggaran' => $insert_id_anggaran,
            'bulan_1' => $insert_id_realisasi_rincian_bulan_1,
            'bulan_2' => $insert_id_realisasi_rincian_bulan_2,
            'bulan_3' => $insert_id_realisasi_rincian_bulan_3,
            'bulan_4' => $insert_id_realisasi_rincian_bulan_4,
            'bulan_5' => $insert_id_realisasi_rincian_bulan_5,
            'bulan_6' => $insert_id_realisasi_rincian_bulan_6,
            'bulan_7' => $insert_id_realisasi_rincian_bulan_7,
            'bulan_8' => $insert_id_realisasi_rincian_bulan_8,
            'bulan_9' => $insert_id_realisasi_rincian_bulan_9,
            'bulan_10' => $insert_id_realisasi_rincian_bulan_10,
            'bulan_11' => $insert_id_realisasi_rincian_bulan_11,
            'bulan_12' => $insert_id_realisasi_rincian_bulan_12,
        );
        $this->db->insert('realisasi', $data_realisasi);
        $this->db->trans_complete();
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

    public function get_data_anggaran($where)
    {
        $this->db->select('*')
            ->from('anggaran')
            ->where('id_anggaran', $where);
        return $this->db->get();
    }
}
