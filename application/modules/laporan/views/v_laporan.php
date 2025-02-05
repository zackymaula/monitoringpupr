<!-- <div class="row">
    <div class="col-lg-12 col-xl-12">
        <section class="card mt-12">
            <header class="card-header bg-primary">
                <div class="card-header-icon">
                    <i class="fas fa-list-check"></i>
                </div>
            </header>
            <div class="card-body text-center">
                <h3 class="font-weight-semibold mt-3 text-center"><strong class="amount">Sistem Informasi Monitoring Dinas PUPR Kota Kediri</strong></h3>
                <p class="text-center">LAPORAN</p>
            </div>
        </section>
    </div>
</div> -->

<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title"><?= $title ?></h2>
            </header>
            <div class="card-body">

                <a target="_blank" href="<?= base_url('laporan/export_excel') ?>">EXPORT KE EXCEL</a>

                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>BIDANG</th>
                            <th>NIP PPTK</th>
                            <th>NAMA PPTK</th>
                            <th>KODE REKENING PROGRAM</th>
                            <th>NAMA PROGRAM</th>
                            <th>KODE REKENING KEGIATAN</th>
                            <th>NAMA KEGIATAN</th>
                            <th>KODE REKENING SUB KEGIATAN</th>
                            <th>NAMA SUB KEGIATAN</th>
                            <th>KODE REKENING BELANJA</th>
                            <th>NAMA BELANJA</th>
                            <th>SUB BELANJA</th>
                            <th>RINCIAN</th>
                            <th>SPESIFIKASI</th>
                            <th>TAHUN</th>
                            <th>ANGGARAN</th>
                            <th>JANUARI</th>
                            <th>FEBRUARI</th>
                            <th>MARET</th>
                            <th>APRIL</th>
                            <th>MEI</th>
                            <th>JUNI</th>
                            <th>JULI</th>
                            <th>AGUSTUS</th>
                            <th>SEPTEMBER</th>
                            <th>OKTOBER</th>
                            <th>NOVEMBER</th>
                            <th>DESEMBER</th>
                            <th>TOTAL REALISASI</th>
                            <th>SISA ANGGARAN</th>
                            <th>NILAI KONTRAK</th>
                            <th>NOMOR SPK</th>
                            <th>TANGGAL SPK</th>
                            <th>NOMOR SPMK</th>
                            <th>TANGGAL SPMK</th>
                            <th>TANGGAL AKHIR SPMK</th>
                            <th>WAKTU PENGERJAAN</th>
                            <th>NAMA CV</th>
                            <th>ALAMAT CV</th>
                            <th>NOMOR BAST</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($list_data_laporan_seluruhnnya as $key_data_laporan_seluruhnnya) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nama_bidang ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nip ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nama ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->kode_rekening_program ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nama_rekening_program ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->kode_rekening_kegiatan ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nama_rekening_kegiatan ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->kode_rekening_kegiatan_sub ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nama_rekening_kegiatan_sub ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->kode_rekening_belanja ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nama_rekening_belanja ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nama_rekening_belanja_sub ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nama_rekening_belanja_sub_rincian ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->spesifikasi ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->tahun ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_anggaran ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_1 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_2 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_3 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_4 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_5 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_6 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_7 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_8 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_9 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_10 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_11 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nominal_bulan_12 ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->total_realisasi ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->sisa_anggaran ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->nilai_kontrak ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->spk_nomor ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->spk_tanggal ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->spmk_nomor ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->spmk_tanggal ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->spmk_tanggal_akhir ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->waktu_pengerjaan ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->cv_nama ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->cv_alamat ?></td>
                                <td><?= $key_data_laporan_seluruhnnya->bast_nomor ?></td>

                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>