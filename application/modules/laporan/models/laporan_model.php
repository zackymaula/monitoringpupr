<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_model extends CI_Model
{
    public function get_data($table)
    {
        return $this->db->get($table); //sama aja dengan SELECT * FROM table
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

    public function get_data_statistik_rekap_realisasi_total_per_bulan()
    {
        $tahun_default = date("Y");
        // $tahun_default = '2024';

        return $this->db->query("SELECT 'Januari' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_1) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_1) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_1) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_1) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_1) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'Februari' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_2) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_2) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_2) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_2) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_2) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'Maret' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_3) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_3) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_3) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_3) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_3) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'April' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_4) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_4) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_4) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_4) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_4) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'Mei' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_5) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_5) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_5) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_5) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_5) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'Juni' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_6) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_6) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_6) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_6) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_6) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'Juli' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_7) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_7) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_7) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_7) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_7) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'Agustus' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_8) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_8) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_8) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_8) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_8) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'September' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_9) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_9) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_9) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_9) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_9) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'Oktober' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_10) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_10) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_10) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_10) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_10) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'November' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_11) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_11) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_11) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_11) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_11) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
                    )
                UNION
                SELECT 'Desember' AS bulan, sekretariat.total_realisasi_sekretariat, tata_ruang.total_realisasi_tata_ruang, bina_marga.total_realisasi_bina_marga, cipta_karya.total_realisasi_cipta_karya, sumber_daya_air.total_realisasi_sumber_daya_air
                FROM ((SELECT SUM(nominal_bulan_12) AS total_realisasi_sekretariat
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '1'
                    AND tahun = '".$tahun_default."') AS sekretariat,
                    (SELECT SUM(nominal_bulan_12) AS total_realisasi_tata_ruang
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '2'
                    AND tahun = '".$tahun_default."') AS tata_ruang,
                    (SELECT SUM(nominal_bulan_12) AS total_realisasi_cipta_karya
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '3'
                    AND tahun = '".$tahun_default."') AS cipta_karya,
                    (SELECT SUM(nominal_bulan_12) AS total_realisasi_bina_marga
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '4'
                    AND tahun = '".$tahun_default."') AS bina_marga,
                    (SELECT SUM(nominal_bulan_12) AS total_realisasi_sumber_daya_air
                    FROM view_anggaran_realisasi_rincian
                    WHERE id_bidang = '5'
                    AND tahun = '".$tahun_default."') AS sumber_daya_air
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
