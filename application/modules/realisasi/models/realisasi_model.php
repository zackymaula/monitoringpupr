<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Realisasi_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    public function get_list_kegiatan_sub()
    {
        //load session dari login / tabel pengguna
        $user = $this->session->userdata('user');
        extract($user);

        if ($hak_akses == '1' or $hak_akses == '2') {
            //VIEW ALL DATA
            // $this->db->select('*')
            //     ->from('view_anggaran_detail')
            //     ->group_by('id_bidang, id_rekening_program, id_rekening_kegiatan, id_rekening_kegiatan_sub, tahun')
            //     ->order_by('tahun', 'DESC');
            // return $this->db->get();

            $this->db->select('view_anggaran_detail.id_bidang, 
                            view_anggaran_detail.nama_bidang,
                            view_anggaran_detail.id_rekening_program, 
                            view_anggaran_detail.kode_rekening_program, 
                            view_anggaran_detail.nama_rekening_program,
                            view_anggaran_detail.id_rekening_kegiatan, 
                            view_anggaran_detail.kode_rekening_kegiatan, 
                            view_anggaran_detail.nama_rekening_kegiatan,
                            view_anggaran_detail.id_rekening_kegiatan_sub, 
                            view_anggaran_detail.kode_rekening_kegiatan_sub, 
                            view_anggaran_detail.nama_rekening_kegiatan_sub,
                            view_anggaran_detail.tahun,
                            SUM(view_anggaran_realisasi_rincian.nominal_anggaran) AS total_rekening_kegiatan_sub, 
                            SUM(view_anggaran_realisasi_rincian.total_realisasi) AS total_realisasi_rekening_kegiatan_sub, 
                            SUM(view_anggaran_realisasi_rincian.nominal_anggaran-view_anggaran_realisasi_rincian.total_realisasi) AS total_sisa_rekening_kegiatan_sub,
                            (SUM(view_anggaran_realisasi_rincian.total_realisasi) * 100 / SUM(view_anggaran_realisasi_rincian.nominal_anggaran)) AS persentase_realisasi_rekening_kegiatan_sub')
                ->from('view_anggaran_realisasi_rincian')
                ->join('view_anggaran_detail', 'view_anggaran_detail.id_anggaran = view_anggaran_realisasi_rincian.id_anggaran')
                ->group_by('view_anggaran_detail.id_bidang, 
                            view_anggaran_detail.id_rekening_program, 
                            view_anggaran_detail.id_rekening_kegiatan, 
                            view_anggaran_detail.id_rekening_kegiatan_sub,
                            view_anggaran_detail.tahun')
                ->order_by('view_anggaran_detail.tahun', 'DESC');
            return $this->db->get();
        } else {
            //VIEW CUMA ID NYA PPTK
            // $this->db->select('*')
            //     ->from('view_anggaran_detail')
            //     ->where('id_pengguna', $id_pengguna)
            //     ->group_by('id_bidang, id_rekening_program, id_rekening_kegiatan, id_rekening_kegiatan_sub, tahun')
            //     ->order_by('tahun', 'DESC')
            //     ->order_by('kode_rekening_kegiatan_sub', 'ASC');

            $this->db->select('view_anggaran_detail.id_bidang, 
                            view_anggaran_detail.nama_bidang,
                            view_anggaran_detail.id_rekening_program, 
                            view_anggaran_detail.kode_rekening_program, 
                            view_anggaran_detail.nama_rekening_program,
                            view_anggaran_detail.id_rekening_kegiatan, 
                            view_anggaran_detail.kode_rekening_kegiatan, 
                            view_anggaran_detail.nama_rekening_kegiatan,
                            view_anggaran_detail.id_rekening_kegiatan_sub, 
                            view_anggaran_detail.kode_rekening_kegiatan_sub, 
                            view_anggaran_detail.nama_rekening_kegiatan_sub,
                            view_anggaran_detail.tahun,
                            SUM(view_anggaran_realisasi_rincian.nominal_anggaran) AS total_rekening_kegiatan_sub, 
                            SUM(view_anggaran_realisasi_rincian.total_realisasi) AS total_realisasi_rekening_kegiatan_sub, 
                            SUM(view_anggaran_realisasi_rincian.nominal_anggaran-view_anggaran_realisasi_rincian.total_realisasi) AS total_sisa_rekening_kegiatan_sub,
                            (SUM(view_anggaran_realisasi_rincian.total_realisasi) * 100 / SUM(view_anggaran_realisasi_rincian.nominal_anggaran)) AS persentase_realisasi_rekening_kegiatan_sub')
                ->from('view_anggaran_realisasi_rincian')
                ->join('view_anggaran_detail', 'view_anggaran_detail.id_anggaran = view_anggaran_realisasi_rincian.id_anggaran')
                ->where('view_anggaran_detail.id_pengguna', $id_pengguna)
                ->group_by('view_anggaran_detail.id_bidang, 
                            view_anggaran_detail.id_rekening_program, 
                            view_anggaran_detail.id_rekening_kegiatan, 
                            view_anggaran_detail.id_rekening_kegiatan_sub,
                            view_anggaran_detail.tahun')
                ->order_by('view_anggaran_detail.tahun', 'DESC');
            return $this->db->get();
        }
    }

    // GET TOTAL SUB KEGIATAN
    public function get_total_anggaran_sub_kegiatan($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)
    {
        $this->db->select('SUM(nominal_anggaran) AS total_rekening_kegiatan_sub, 
                                SUM(total_realisasi) AS total_realisasi_rekening_kegiatan_sub, 
                                SUM(nominal_anggaran-total_realisasi) AS total_sisa_rekening_kegiatan_sub,
                                (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_rekening_kegiatan_sub')
            ->from('view_anggaran_realisasi_rincian')
            ->where('id_bidang = ' . $id_bidang)
            ->where('id_rekening_program = ' . $id_rekening_program)
            ->where('id_rekening_kegiatan = ' . $id_rekening_kegiatan)
            ->where('id_rekening_kegiatan_sub = ' . $id_rekening_kegiatan_sub)
            ->where('tahun = ' . $tahun)
            ->group_by('id_bidang, id_rekening_program, id_rekening_kegiatan, id_rekening_kegiatan_sub, tahun');
        return $this->db->get();
    }

    //LIST DI DETAIL LIST BELANJA
    public function get_list_belanja($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)
    {
        $this->db->select('*,
                            SUM(view_anggaran_realisasi_rincian.nominal_anggaran) AS total_rekening_belanja, 
                            SUM(view_anggaran_realisasi_rincian.total_realisasi) AS total_realisasi_rekening_belanja, 
                            SUM(view_anggaran_realisasi_rincian.nominal_anggaran-total_realisasi) AS total_sisa_rekening_belanja,
                            (SUM(view_anggaran_realisasi_rincian.total_realisasi) * 100 / SUM(view_anggaran_realisasi_rincian.nominal_anggaran)) AS persentase_realisasi_rekening_belanja')
            ->from('view_anggaran_detail')
            ->join('view_anggaran_realisasi_rincian', 'view_anggaran_detail.id_anggaran = view_anggaran_realisasi_rincian.id_anggaran')
            ->where('view_anggaran_detail.id_bidang', $id_bidang)
            ->where('view_anggaran_detail.id_rekening_program', $id_rekening_program)
            ->where('view_anggaran_detail.id_rekening_kegiatan', $id_rekening_kegiatan)
            ->where('view_anggaran_detail.id_rekening_kegiatan_sub', $id_rekening_kegiatan_sub)
            ->where('view_anggaran_detail.tahun', $tahun)
            ->group_by('
                        view_anggaran_detail.id_bidang,
                        view_anggaran_detail.id_rekening_program,
                        view_anggaran_detail.id_rekening_kegiatan,
                        view_anggaran_detail.id_rekening_kegiatan_sub, 
                        view_anggaran_detail.id_rekening_belanja, 
                        view_anggaran_detail.tahun')
            ->order_by('view_anggaran_detail.kode_rekening_belanja', 'ASC');
        return $this->db->get();
    }


    //LIST DI DETAIL LIST SUB BELANJA
    public function get_list_belanja_sub($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)
    {
        $this->db->select('*,
                            SUM(view_anggaran_realisasi_rincian.nominal_anggaran) AS total_rekening_belanja_sub, 
                            SUM(view_anggaran_realisasi_rincian.total_realisasi) AS total_realisasi_rekening_belanja_sub, 
                            SUM(view_anggaran_realisasi_rincian.nominal_anggaran-total_realisasi) AS total_sisa_rekening_belanja_sub,
                            (SUM(view_anggaran_realisasi_rincian.total_realisasi) * 100 / SUM(view_anggaran_realisasi_rincian.nominal_anggaran)) AS persentase_realisasi_rekening_belanja_sub')
            ->from('view_anggaran_detail')
            ->join('view_anggaran_realisasi_rincian', 'view_anggaran_detail.id_anggaran = view_anggaran_realisasi_rincian.id_anggaran')
            ->where('view_anggaran_detail.id_bidang', $id_bidang)
            ->where('view_anggaran_detail.id_rekening_program', $id_rekening_program)
            ->where('view_anggaran_detail.id_rekening_kegiatan', $id_rekening_kegiatan)
            ->where('view_anggaran_detail.id_rekening_kegiatan_sub', $id_rekening_kegiatan_sub)
            ->where('view_anggaran_detail.tahun', $tahun)
            ->group_by('
                        view_anggaran_detail.id_bidang,
                        view_anggaran_detail.id_rekening_program,
                        view_anggaran_detail.id_rekening_kegiatan,
                        view_anggaran_detail.id_rekening_kegiatan_sub, 
                        view_anggaran_detail.id_rekening_belanja, 
                        view_anggaran_detail.id_rekening_belanja_sub, 
                        view_anggaran_detail.tahun')
            ->order_by('view_anggaran_detail.nama_rekening_belanja_sub', 'ASC');
        return $this->db->get();
    }

    //LIST DI DETAIL LIST BELANJA SUB RINCIAN
    public function get_list_belanja_sub_rincian($id_bidang, $id_rekening_program, $id_rekening_kegiatan, $id_rekening_kegiatan_sub, $tahun)
    {
        $this->db->select('*')
            ->from('view_anggaran_detail')
            ->join('view_anggaran_realisasi_rincian', 'view_anggaran_detail.id_anggaran = view_anggaran_realisasi_rincian.id_anggaran')
            ->where('view_anggaran_detail.id_bidang', $id_bidang)
            ->where('view_anggaran_detail.id_rekening_program', $id_rekening_program)
            ->where('view_anggaran_detail.id_rekening_kegiatan', $id_rekening_kegiatan)
            ->where('view_anggaran_detail.id_rekening_kegiatan_sub', $id_rekening_kegiatan_sub)
            ->where('view_anggaran_detail.tahun', $tahun)
            ->order_by('view_anggaran_detail.nama_rekening_belanja_sub_rincian', 'ASC');
        return $this->db->get();
    }

    public function insert_data($data, $table)
    {
        $this->db->insert($table, $data);
    }

    //UPDATE REALISASI
    public function update_data_realisasi_rincian($data, $table)
    {
        $this->db->where('id_realisasi_rincian', $data['id_realisasi_rincian']);
        $this->db->update($table, $data);
    }

    //UPDATE DATA KONTRAK
    public function update_data_kontrak($data, $table)
    {
        $this->db->where('id_kontrak', $data['id_kontrak']);
        $this->db->update($table, $data);
    }

    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }
}
