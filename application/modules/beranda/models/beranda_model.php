<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Beranda_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
    }

    public function get_total_anggaran($tahun)
    {
        $this->db->select('SUM(nominal_anggaran) AS total_anggaran, 
                            SUM(total_realisasi) AS total_realisasi_anggaran, 
                            SUM(nominal_anggaran-total_realisasi) AS total_sisa_anggaran,
                            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_anggaran,
                            (SUM(nominal_anggaran-total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_sisa_anggaran,
                            tahun')
            ->where('tahun = ' . $tahun)
            ->from('view_anggaran_realisasi_rincian');
        return $this->db->get();
    }

    public function get_anggaran_join_bidang($tahun)
    {
        $this->db->select('bidang.id_bidang, bidang.nama_bidang, 
                            SUM(nominal_anggaran) AS total_anggaran_bidang, 
                            SUM(total_realisasi) AS total_realisasi_anggaran_bidang, 
                            SUM(nominal_anggaran-total_realisasi) AS total_sisa_anggaran_bidang,
                            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_anggaran_bidang')
            ->from('view_anggaran_realisasi_rincian')
            ->join('bidang', 'view_anggaran_realisasi_rincian.id_bidang = bidang.id_bidang', 'right')
            ->where('tahun = ' . $tahun)
            ->group_by('bidang.id_bidang')
            ->order_by('bidang.id_bidang', 'ASC');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_program($tahun)
    {
        $this->db->select('*, 
                            SUM(nominal_anggaran) AS total_rekening_program, 
                            SUM(total_realisasi) AS total_realisasi_rekening_program, 
                            SUM(nominal_anggaran-total_realisasi) AS total_sisa_rekening_program,
                            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_rekening_program')
            ->from('view_anggaran_realisasi_rincian')
            ->join('rekening_program', 'view_anggaran_realisasi_rincian.id_rekening_program = rekening_program.id_rekening_program')
            ->where('tahun = ' . $tahun)
            ->group_by('
                        view_anggaran_realisasi_rincian.id_bidang,
                        view_anggaran_realisasi_rincian.id_rekening_program')
            ->order_by('rekening_program.kode_rekening_program', 'ASC');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_kegiatan($tahun)
    {
        $this->db->select('*, 
                            SUM(nominal_anggaran) AS total_rekening_kegiatan, 
                            SUM(total_realisasi) AS total_realisasi_rekening_kegiatan, 
                            SUM(nominal_anggaran-total_realisasi) AS total_sisa_rekening_kegiatan,
                            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_rekening_kegiatan')
            ->from('view_anggaran_realisasi_rincian')
            ->join('rekening_kegiatan', 'view_anggaran_realisasi_rincian.id_rekening_kegiatan = rekening_kegiatan.id_rekening_kegiatan')
            ->where('tahun = ' . $tahun)
            ->group_by('
                        view_anggaran_realisasi_rincian.id_bidang,
                        view_anggaran_realisasi_rincian.id_rekening_program,
                        view_anggaran_realisasi_rincian.id_rekening_kegiatan')
            ->order_by('rekening_kegiatan.kode_rekening_kegiatan', 'ASC');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_kegiatan_sub($tahun)
    {
        $this->db->select('*, 
                            SUM(nominal_anggaran) AS total_rekening_kegiatan_sub, 
                            SUM(total_realisasi) AS total_realisasi_rekening_kegiatan_sub, 
                            SUM(nominal_anggaran-total_realisasi) AS total_sisa_rekening_kegiatan_sub,
                            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_rekening_kegiatan_sub')
            ->from('view_anggaran_realisasi_rincian')
            ->join('rekening_kegiatan_sub', 'view_anggaran_realisasi_rincian.id_rekening_kegiatan_sub = rekening_kegiatan_sub.id_rekening_kegiatan_sub')
            ->where('tahun = ' . $tahun)
            ->group_by('
                        view_anggaran_realisasi_rincian.id_bidang,
                        view_anggaran_realisasi_rincian.id_rekening_program,
                        view_anggaran_realisasi_rincian.id_rekening_kegiatan,
                        view_anggaran_realisasi_rincian.id_rekening_kegiatan_sub')
            ->order_by('rekening_kegiatan_sub.kode_rekening_kegiatan_sub', 'ASC');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_belanja($tahun)
    {
        $this->db->select('*, 
                            SUM(nominal_anggaran) AS total_rekening_belanja, 
                            SUM(total_realisasi) AS total_realisasi_rekening_belanja, 
                            SUM(nominal_anggaran-total_realisasi) AS total_sisa_rekening_belanja,
                            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_rekening_belanja')
            ->from('view_anggaran_realisasi_rincian')
            ->join('rekening_belanja', 'view_anggaran_realisasi_rincian.id_rekening_belanja = rekening_belanja.id_rekening_belanja')
            ->where('tahun = ' . $tahun)
            ->group_by('
                        view_anggaran_realisasi_rincian.id_bidang,
                        view_anggaran_realisasi_rincian.id_rekening_program,
                        view_anggaran_realisasi_rincian.id_rekening_kegiatan,
                        view_anggaran_realisasi_rincian.id_rekening_kegiatan_sub, 
                        view_anggaran_realisasi_rincian.id_rekening_belanja')
            ->order_by('rekening_belanja.kode_rekening_belanja', 'ASC');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_belanja_sub($tahun)
    {
        $this->db->select('*,
                            SUM(nominal_anggaran) AS total_rekening_belanja_sub, 
                            SUM(total_realisasi) AS total_realisasi_rekening_belanja_sub, 
                            SUM(nominal_anggaran-total_realisasi) AS total_sisa_rekening_belanja_sub,
                            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_rekening_belanja_sub')
            ->from('view_anggaran_realisasi_rincian')
            ->join('rekening_belanja_sub', 'view_anggaran_realisasi_rincian.id_rekening_belanja_sub = rekening_belanja_sub.id_rekening_belanja_sub')
            ->where('tahun = ' . $tahun)
            ->group_by('
                        view_anggaran_realisasi_rincian.id_bidang,
                        view_anggaran_realisasi_rincian.id_rekening_program,
                        view_anggaran_realisasi_rincian.id_rekening_kegiatan,
                        view_anggaran_realisasi_rincian.id_rekening_kegiatan_sub, 
                        view_anggaran_realisasi_rincian.id_rekening_belanja, 
                        view_anggaran_realisasi_rincian.id_rekening_belanja_sub')
            ->order_by('rekening_belanja_sub.nama_rekening_belanja_sub', 'ASC');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_belanja_sub_rincian($tahun)
    {
        $this->db->select('*')
            ->from('view_anggaran_realisasi_rincian')
            // ->join('rekening_belanja_sub_rincian', 'view_anggaran_realisasi_rincian.id_rekening_belanja_sub_rincian = rekening_belanja_sub_rincian.id_rekening_belanja_sub_rincian')
            ->join('view_anggaran_detail', 'view_anggaran_realisasi_rincian.id_anggaran = view_anggaran_detail.id_anggaran')
            ->where('view_anggaran_detail.tahun = ' . $tahun)
            ->order_by('view_anggaran_detail.nama_rekening_belanja_sub_rincian', 'ASC');
        return $this->db->get();
    }

    // function get_total_realisasi_per_bulan($tahun)
    // {
    //     $this->db->select("'Jan' AS bulan, SUM(nominal_bulan_1) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_1 = $this->db->get_compiled_select();

    //     $this->db->select("'Feb' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_2 = $this->db->get_compiled_select();

    //     $this->db->select("'Mar' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_3 = $this->db->get_compiled_select();

    //     $this->db->select("'Apr' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_4 = $this->db->get_compiled_select();

    //     $this->db->select("'Mei' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4+nominal_bulan_5) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_5 = $this->db->get_compiled_select();

    //     $this->db->select("'Jun' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4+nominal_bulan_5+nominal_bulan_6) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_6 = $this->db->get_compiled_select();

    //     $this->db->select("'Jul' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4+nominal_bulan_5+nominal_bulan_6+nominal_bulan_7) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_7 = $this->db->get_compiled_select();

    //     $this->db->select("'Agu' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4+nominal_bulan_5+nominal_bulan_6+nominal_bulan_7+nominal_bulan_8) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_8 = $this->db->get_compiled_select();

    //     $this->db->select("'Sep' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4+nominal_bulan_5+nominal_bulan_6+nominal_bulan_7+nominal_bulan_8+nominal_bulan_9) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_9 = $this->db->get_compiled_select();

    //     $this->db->select("'Okt' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4+nominal_bulan_5+nominal_bulan_6+nominal_bulan_7+nominal_bulan_8+nominal_bulan_9+nominal_bulan_10) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_10 = $this->db->get_compiled_select();

    //     $this->db->select("'Nov' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4+nominal_bulan_5+nominal_bulan_6+nominal_bulan_7+nominal_bulan_8+nominal_bulan_9+nominal_bulan_10+nominal_bulan_11) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_11 = $this->db->get_compiled_select();

    //     $this->db->select("'Des' AS bulan, SUM(nominal_bulan_1+nominal_bulan_2+nominal_bulan_3+nominal_bulan_4+nominal_bulan_5+nominal_bulan_6+nominal_bulan_7+nominal_bulan_8+nominal_bulan_9+nominal_bulan_10+nominal_bulan_11+nominal_bulan_12) AS total_realisasi_per_bulan")
    //         ->from('view_anggaran_realisasi_rincian')
    //         ->where('tahun = ' . $tahun);
    //     $query_bulan_12 = $this->db->get_compiled_select();

    //     return $this->db->query($query_bulan_1
    //         . " UNION " . $query_bulan_2
    //         . " UNION " . $query_bulan_3
    //         . " UNION " . $query_bulan_4
    //         . " UNION " . $query_bulan_5
    //         . " UNION " . $query_bulan_6
    //         . " UNION " . $query_bulan_7
    //         . " UNION " . $query_bulan_8
    //         . " UNION " . $query_bulan_9
    //         . " UNION " . $query_bulan_10
    //         . " UNION " . $query_bulan_11
    //         . " UNION " . $query_bulan_12);
    // }

    // LIST SUB KEGIATAN DI BERANDA
    // public function get_list_sub_kegiatan($tahun)
    // {
    //     $this->db->select('*')
    //         ->from('view_anggaran_detail')
    //         ->where('tahun = ' . $tahun)
    //         ->group_by('id_bidang, id_rekening_program, id_rekening_kegiatan, id_rekening_kegiatan_sub, tahun')
    //         ->order_by('id_bidang', 'ASC');
    //     return $this->db->get();
    // }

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
