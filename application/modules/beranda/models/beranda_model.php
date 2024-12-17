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
            ->group_by('bidang.id_bidang');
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
            ->group_by('view_anggaran_realisasi_rincian.id_rekening_program');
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
            ->group_by('view_anggaran_realisasi_rincian.id_rekening_kegiatan');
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
            ->group_by('view_anggaran_realisasi_rincian.id_rekening_kegiatan_sub');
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
            ->group_by('view_anggaran_realisasi_rincian.id_rekening_kegiatan_sub, view_anggaran_realisasi_rincian.id_rekening_belanja');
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
            ->group_by('view_anggaran_realisasi_rincian.id_rekening_kegiatan_sub, view_anggaran_realisasi_rincian.id_rekening_belanja, view_anggaran_realisasi_rincian.id_rekening_belanja_sub');
        return $this->db->get();
    }

    public function get_anggaran_join_rekening_belanja_sub_rincian($tahun)
    {
        $this->db->select('*')
            ->from('view_anggaran_realisasi_rincian')
            ->join('rekening_belanja_sub_rincian', 'view_anggaran_realisasi_rincian.id_rekening_belanja_sub_rincian = rekening_belanja_sub_rincian.id_rekening_belanja_sub_rincian')
            ->where('tahun = ' . $tahun);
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

    /*

CREATE VIEW view_anggaran_realisasi_rincian AS 
SELECT anggaran.id_anggaran, 
id_bidang, 
id_rekening_program, 
id_rekening_kegiatan, 
id_rekening_kegiatan_sub, 
id_rekening_belanja,
id_rekening_belanja_sub,
id_rekening_belanja_sub_rincian,
spesifikasi,
tahun,
nominal_anggaran,
realisasi.bulan_1, IFNULL(rr1.nominal_realisasi, 0) AS nominal_bulan_1, 
realisasi.bulan_2, IFNULL(rr2.nominal_realisasi, 0) AS nominal_bulan_2,
realisasi.bulan_3, IFNULL(rr3.nominal_realisasi, 0) AS nominal_bulan_3,
realisasi.bulan_4, IFNULL(rr4.nominal_realisasi, 0) AS nominal_bulan_4, 
realisasi.bulan_5, IFNULL(rr5.nominal_realisasi, 0) AS nominal_bulan_5, 
realisasi.bulan_6, IFNULL(rr6.nominal_realisasi, 0) AS nominal_bulan_6, 
realisasi.bulan_7, IFNULL(rr7.nominal_realisasi, 0) AS nominal_bulan_7, 
realisasi.bulan_8, IFNULL(rr8.nominal_realisasi, 0) AS nominal_bulan_8, 
realisasi.bulan_9, IFNULL(rr9.nominal_realisasi, 0) AS nominal_bulan_9, 
realisasi.bulan_10, IFNULL(rr10.nominal_realisasi, 0) AS nominal_bulan_10, 
realisasi.bulan_11, IFNULL(rr11.nominal_realisasi, 0) AS nominal_bulan_11, 
realisasi.bulan_12, IFNULL(rr12.nominal_realisasi, 0) AS nominal_bulan_12,
SUM(
IFNULL(rr1.nominal_realisasi, 0)
+IFNULL(rr2.nominal_realisasi, 0)
+IFNULL(rr3.nominal_realisasi, 0)
+IFNULL(rr4.nominal_realisasi, 0)
+IFNULL(rr5.nominal_realisasi, 0)
+IFNULL(rr6.nominal_realisasi, 0)
+IFNULL(rr7.nominal_realisasi, 0)
+IFNULL(rr8.nominal_realisasi, 0)
+IFNULL(rr9.nominal_realisasi, 0)
+IFNULL(rr10.nominal_realisasi, 0)
+IFNULL(rr11.nominal_realisasi, 0)
+IFNULL(rr12.nominal_realisasi, 0)
) AS total_realisasi
FROM anggaran
JOIN realisasi
ON anggaran.id_anggaran = realisasi.id_anggaran
LEFT JOIN realisasi_rincian AS rr1
ON realisasi.bulan_1 = rr1.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr2
ON realisasi.bulan_2 = rr2.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr3
ON realisasi.bulan_3 = rr3.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr4
ON realisasi.bulan_4 = rr4.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr5
ON realisasi.bulan_5 = rr5.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr6
ON realisasi.bulan_6 = rr6.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr7
ON realisasi.bulan_7 = rr7.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr8
ON realisasi.bulan_8 = rr8.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr9
ON realisasi.bulan_9 = rr9.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr10
ON realisasi.bulan_10 = rr10.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr11
ON realisasi.bulan_11 = rr11.id_realisasi_rincian
LEFT JOIN realisasi_rincian AS rr12
ON realisasi.bulan_12 = rr12.id_realisasi_rincian
GROUP BY realisasi.id_anggaran


    */
}

/* End of file Siswa_model.php */
