<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_model extends CI_Model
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


    public function get_data_laporan_seluruhnnya()
    {
        $tahun_default = date("Y");
        // $tahun_default = '2024';

        $this->db->select('*')
            ->from('view_anggaran_full')
            ->where('tahun', $tahun_default);
        return $this->db->get();
    }

    //LEMOOOTTTTT
    public function get_data_statistik_rekap_realisasi_total_per_bulan()
    {
        $tahun_default = date("Y");
        // $tahun_default = '2024';

        return $this->db->query("SELECT 'Januari' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_1) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_1) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_1) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_1) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_1) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'Februari' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_2) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_2) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_2) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_2) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_2) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'Maret' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_3) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_3) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_3) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_3) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_3) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'April' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_4) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_4) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_4) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_4) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_4) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'Mei' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_5) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_5) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_5) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_5) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_5) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'Juni' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_6) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_6) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_6) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_6) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_6) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'Juli' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_7) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_7) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_7) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_7) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_7) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'Agustus' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_8) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_8) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_8) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_8) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_8) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'September' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_9) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_9) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_9) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_9) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_9) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'Oktober' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_10) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_10) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_10) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_10) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_10) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'November' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_11) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_11) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_11) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_11) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_11) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    )
                UNION
                SELECT 'Desember' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_12) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '" . $tahun_default . "') AS sekretariat,
                    (SELECT SUM(nominal_bulan_12) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '" . $tahun_default . "') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_12) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '" . $tahun_default . "') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_12) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '" . $tahun_default . "') AS bina_marga,
                    (SELECT SUM(nominal_bulan_12) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '" . $tahun_default . "') AS sumber_daya_air
                    );");
    }

    public function get_data_rekap_realisasi_total_per_bulan()
    {
        $tahun_default = date("Y");
        // $tahun_default = '2024';

        $this->db->select('nama_bidang, 
            SUM(IFNULL(nominal_anggaran,0)) AS nominal_anggaran,
            SUM(IFNULL(nominal_bulan_1,0)) AS januari,
            SUM(IFNULL(nominal_bulan_2,0)) AS februari,
            SUM(IFNULL(nominal_bulan_3,0)) AS maret,
            SUM(IFNULL(nominal_bulan_4,0)) AS april,
            SUM(IFNULL(nominal_bulan_5,0)) AS mei,
            SUM(IFNULL(nominal_bulan_6,0)) AS juni,
            SUM(IFNULL(nominal_bulan_7,0)) AS juli,
            SUM(IFNULL(nominal_bulan_8,0)) AS agustus,
            SUM(IFNULL(nominal_bulan_9,0)) AS september,
            SUM(IFNULL(nominal_bulan_10,0)) AS oktober,
            SUM(IFNULL(nominal_bulan_11,0)) AS november,
            SUM(IFNULL(nominal_bulan_12,0)) AS desember,
            SUM(IFNULL(total_realisasi,0)) AS total_realisasi,
            SUM(IFNULL(sisa_anggaran,0)) AS sisa_anggaran,
            tahun')
            ->from('view_anggaran_realisasi_rincian')
            ->join('bidang', 'bidang.id_bidang = view_anggaran_realisasi_rincian.id_bidang', 'right')
            ->group_by('bidang.id_bidang')
            ->where('tahun', $tahun_default);
        return $this->db->get();
    }


    public function get_data_rekap_realisasi_total_seluruhnya()
    {
        $tahun_default = date("Y");
        // $tahun_default = '2024';

        $this->db->select('
            SUM(IFNULL(nominal_anggaran,0)) AS nominal_anggaran,
            SUM(IFNULL(nominal_bulan_1,0)) AS januari,
            SUM(IFNULL(nominal_bulan_2,0)) AS februari,
            SUM(IFNULL(nominal_bulan_3,0)) AS maret,
            SUM(IFNULL(nominal_bulan_4,0)) AS april,
            SUM(IFNULL(nominal_bulan_5,0)) AS mei,
            SUM(IFNULL(nominal_bulan_6,0)) AS juni,
            SUM(IFNULL(nominal_bulan_7,0)) AS juli,
            SUM(IFNULL(nominal_bulan_8,0)) AS agustus,
            SUM(IFNULL(nominal_bulan_9,0)) AS september,
            SUM(IFNULL(nominal_bulan_10,0)) AS oktober,
            SUM(IFNULL(nominal_bulan_11,0)) AS november,
            SUM(IFNULL(nominal_bulan_12,0)) AS desember,
            SUM(IFNULL(total_realisasi,0)) AS total_realisasi,
            SUM(IFNULL(sisa_anggaran,0)) AS sisa_anggaran,
            tahun')
            ->from('view_anggaran_realisasi_rincian')
            ->where('tahun', $tahun_default);
        return $this->db->get();
    }

    public function get_data_rekap_realisasi_persentase()
    {
        $tahun_default = date("Y");
        // $tahun_default = '2024';

        $this->db->select('nama_bidang, 
            SUM(nominal_anggaran) AS total_anggaran, 
            SUM(total_realisasi) AS total_realisasi, 
            SUM(sisa_anggaran) AS total_sisa_anggaran,
            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_anggaran,
            tahun')
            ->from('view_anggaran_realisasi_rincian')
            ->join('bidang', 'bidang.id_bidang = view_anggaran_realisasi_rincian.id_bidang', 'right')
            ->group_by('bidang.id_bidang')
            ->where('tahun', $tahun_default);
        return $this->db->get();
    }

    public function get_data_rekap_realisasi_persentase_total()
    {
        $tahun_default = date("Y");
        // $tahun_default = '2024';

        $this->db->select('
            SUM(nominal_anggaran) AS total_anggaran, 
            SUM(total_realisasi) AS total_realisasi, 
            SUM(sisa_anggaran) AS total_sisa_anggaran,
            (SUM(total_realisasi) * 100 / SUM(nominal_anggaran)) AS persentase_realisasi_anggaran,
            tahun')
            ->from('view_anggaran_realisasi_rincian')
            ->where('tahun', $tahun_default);
        return $this->db->get();
    }
}

/* End of file Siswa_model.php */
