<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kontruksi_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    public function get_data_kontruksi_paket()
    {
        //load session dari login / tabel pengguna
        $user = $this->session->userdata('user');
        extract($user);

        if ($hak_akses == '1' or $hak_akses == '2') {
            //VIEW ALL DATA
            $this->db->select('*')
                ->from('view_kontruksi')
                ->order_by('status_progres', 'ASC');
            // $this->db->select('*')
            //     ->from('kontruksi_paket')
            //     ->join('bidang', 'kontruksi_paket.id_bidang = bidang.id_bidang')
            //     ->order_by('kontruksi_paket.status_progres', 'ASC');
            return $this->db->get();
        } else {
            //VIEW SESUAI BIDANG
            $this->db->select('*')
                ->from('view_kontruksi')
                ->where('id_bidang', $id_bidang)
                ->order_by('status_progres', 'ASC');
            // $this->db->select('*')
            //     ->from('kontruksi_paket')
            //     ->join('bidang', 'kontruksi_paket.id_bidang = bidang.id_bidang')
            //     ->where('kontruksi_paket.id_bidang', $id_bidang)
            //     ->order_by('kontruksi_paket.status_progres', 'ASC');
            return $this->db->get();
        }
    }

    public function get_data_kontruksi_paket_detail($id_kontruksi_paket)
    {
        $this->db->select('*')
            ->from('kontruksi_paket')
            ->join('bidang', 'kontruksi_paket.id_bidang = bidang.id_bidang')
            ->where('kontruksi_paket.id_kontruksi_paket', $id_kontruksi_paket);
        return $this->db->get();
    }

    public function get_data_kontruksi_progres_per_kontruksi($id_kontruksi_paket)
    {
        $this->db->select('*')
            ->from('kontruksi_progres')
            ->where('id_kontruksi_paket', $id_kontruksi_paket)
            ->order_by('minggu_ke', 'ASC');
        return $this->db->get();
    }

    public function get_data_kontruksi_dokumentasi()
    {
        $this->db->select('*')
            ->from('kontruksi_dokumentasi');
        return $this->db->get();
    }

    public function get_data_kontruksi_dokumentasi_per_progres($id_kontruksi_progres)
    {
        $this->db->select('*')
            ->from('kontruksi_dokumentasi')
            ->where('id_kontruksi_progres', $id_kontruksi_progres);
        return $this->db->get();
    }

    public function insert_data($data, $table)
    {
        $this->db->insert($table, $data);
    }

    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

    //UPDATE DATA KONTRUKSI PAKET
    public function update_data_kontruksi_paket($data, $table)
    {
        $this->db->where('id_kontruksi_paket', $data['id_kontruksi_paket']);
        $this->db->update($table, $data);
    }

    //UPDATE DATA KONTRUKSI PROGRES
    public function update_data_kontruksi_progres($data, $table)
    {
        $this->db->where('id_kontruksi_progres', $data['id_kontruksi_progres']);
        $this->db->update($table, $data);
    }

    //UNTUK PROSES DELETE PAKET
    public function get_data_kontruksi_full($id_kontruksi_paket)
    {
        $this->db->select('kp.id_kontruksi_paket, kpr.id_kontruksi_progres, kpr.file_laporan, kd.id_kontruksi_dokumentasi, kd.nama_file AS nama_file_dokumentasi')
            ->from('kontruksi_paket kp')
            ->join('kontruksi_progres kpr', 'kp.id_kontruksi_paket = kpr.id_kontruksi_paket', 'left')
            ->join('kontruksi_dokumentasi kd', 'kpr.id_kontruksi_progres = kd.id_kontruksi_progres', 'left')
            ->where('kp.id_kontruksi_paket', $id_kontruksi_paket);
        return $this->db->get();
    }
}
