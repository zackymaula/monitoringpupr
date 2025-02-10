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
    <div class="col-md-12">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">REKAP REALISASI <?= date("Y") ?></h2>
            </header>
            <div class="card-body">

                <!-- Morris: Bar -->
                <div class="chart chart-md" id="morrisBarRekap"></div>
                <script type="text/javascript">
                    var morrisBarDataRekap = <?= $statistik_data_rekap_realisasi_total_per_bulan ?>
                    // var morrisBarDataRekap = [{
                    //     y: 'Januari',
                    //     a: 10,
                    //     b: 30,
                    //     c: 10
                    // }, {
                    //     y: 'Februari',
                    //     a: 100,
                    //     b: 25,
                    //     c: 100
                    // }, {
                    //     y: 'Maret',
                    //     a: 60,
                    //     b: 25,
                    //     c: 60
                    // }, {
                    //     y: 'April',
                    //     a: 75,
                    //     b: 35,
                    //     c: 75
                    // }, {
                    //     y: 'Mei',
                    //     a: 90,
                    //     b: 20,
                    //     c: 90
                    // }, {
                    //     y: 'Juni',
                    //     a: 75,
                    //     b: 15,
                    //     c: 75
                    // }, {
                    //     y: 'Juli',
                    //     a: 50,
                    //     b: 10,
                    //     c: 50
                    // }, {
                    //     y: 'Agustus',
                    //     a: 75,
                    //     b: 25,
                    //     c: 75
                    // }, {
                    //     y: 'September',
                    //     a: 30,
                    //     b: 10,
                    //     c: 30
                    // }, {
                    //     y: 'Oktober',
                    //     a: 75,
                    //     b: 5,
                    //     c: 75
                    // }, {
                    //     y: 'November',
                    //     a: 60,
                    //     b: 8,
                    //     c: 60
                    // }, {
                    //     y: 'Desember',
                    //     a: 75,
                    //     b: 5,
                    //     c: 75
                    // }];

                    // See: js/examples/examples.charts.js for more settings.
                </script>

            </div>
        </section>
    </div>
</div>

<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">REKAP REALISASI <?= date("Y") ?></h2>
            </header>
            <div class="card-body">
                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0">

                    <thead>
                        <tr style="text-align: center;">
                            <th rowspan="2" style="background:#9acdfc;">BIDANG</th>
                            <th rowspan="2" style="background:#9acdfc;">ANGGARAN</th>
                            <th colspan="12" style="background:#9acdfc;">REALISASI</th>
                            <th rowspan="2" style="background:#9acdfc;">TOTAL REALISASI</th>
                            <th rowspan="2" style="background:#9acdfc;">SISA ANGGARAN</th>
                        </tr>
                        <tr style="text-align: center;">
                            <th style="background:#9acdfc;">JANUARI</th>
                            <th style="background:#9acdfc;">FEBRUARI</th>
                            <th style="background:#9acdfc;">MARET</th>
                            <th style="background:#9acdfc;">APRIL</th>
                            <th style="background:#9acdfc;">MEI</th>
                            <th style="background:#9acdfc;">JUNI</th>
                            <th style="background:#9acdfc;">JULI</th>
                            <th style="background:#9acdfc;">AGUSTUS</th>
                            <th style="background:#9acdfc;">SEPTEMBER</th>
                            <th style="background:#9acdfc;">OKTOBER</th>
                            <th style="background:#9acdfc;">NOVEMBER</th>
                            <th style="background:#9acdfc;">DESEMBER</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($list_data_rekap_realisasi_total_per_bulan as $key_data_rekap_realisasi_total_per_bulan) : ?>
                            <tr>
                                <td><?= $key_data_rekap_realisasi_total_per_bulan->nama_bidang ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->nominal_anggaran, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->januari, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->februari, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->maret, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->april, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->mei, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->juni, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->juli, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->agustus, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->september, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->oktober, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->november, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->desember, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->total_realisasi, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_total_per_bulan->sisa_anggaran, 0, ",", ".") . ",-" ?></td>
                            </tr>
                        <?php endforeach ?>
                        <?php foreach ($list_data_rekap_realisasi_total_seluruhnya as $key_data_rekap_realisasi_total) : ?>
                            <tr style="font-weight: bold;">
                                <td style="text-align: center; background:#fcfc9a;">JUMLAH</td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->nominal_anggaran, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->januari, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->februari, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->maret, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->april, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->mei, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->juni, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->juli, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->agustus, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->september, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->oktober, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->november, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->desember, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->total_realisasi, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_total->sisa_anggaran, 0, ",", ".") . ",-" ?></td>
                            </tr>
                        <?php endforeach ?>

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<hr>
<hr>
<hr>
<hr>
<hr>
<div class="row">
    <div class="col-md-4">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">RANGKUMAN PERSENTASE REALISASI <?= date("Y") ?></h2>
            </header>
            <div class="card-body">

                <!-- Morris: Bar -->
                <!-- <div class="chart chart-md" id="morrisBarRangkuman"></div> -->
                <div class="chart chart-md" id="flotBarsRekapPersentase"></div>
                <script type="text/javascript">
                    var flotBarsRekapPersentaseData = <?= $statistik_data_rekap_realisasi_persentase ?>;

                    // var morrisBarDataRangkuman = <?php // $statistik_data_rekap_realisasi_persentase 
                                                    ?>;
                    // [{
                    //     y: 'Sekretariat',
                    //     a: 10
                    // }, {
                    //     y: 'Tata Ruang',
                    //     a: 100
                    // }, {
                    //     y: 'Cipta Karya',
                    //     a: 60
                    // }, {
                    //     y: 'Bina Marga',
                    //     a: 75
                    // }, {
                    //     y: 'Sumber Daya Air',
                    //     a: 90
                    // }];
                </script>

            </div>
        </section>
    </div>

    <div class="col-md-8">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">RANGKUMAN PERSENTASE REALISASI <?= date("Y") ?></h2>
            </header>
            <div class="card-body">
                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0">

                    <thead>
                        <tr style="text-align: center;">
                            <th style="background:#9acdfc;">BIDANG</th>
                            <th style="background:#9acdfc;">ANGGARAN</th>
                            <th style="background:#9acdfc;">REALISASI</th>
                            <th style="background:#9acdfc;">SISA ANGGARAN</th>
                            <th style="background:#9acdfc;">PERSENTASE REALISASI</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($list_data_rekap_realisasi_persentase as $key_data_rekap_realisasi_persentase) : ?>
                            <tr>
                                <td><?= $key_data_rekap_realisasi_persentase->nama_bidang ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_persentase->total_anggaran, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_persentase->total_realisasi, 0, ",", ".") . ",-" ?></td>
                                <td><?= "Rp " . number_format($key_data_rekap_realisasi_persentase->total_sisa_anggaran, 0, ",", ".") . ",-" ?></td>
                                <td><?= number_format($key_data_rekap_realisasi_persentase->persentase_realisasi_anggaran, 2, ",", "") . "%"  ?></td>
                            </tr>
                        <?php endforeach ?>
                        <?php foreach ($list_data_rekap_realisasi_persentase_total as $key_data_rekap_realisasi_persentase_total) : ?>
                            <tr style="font-weight: bold;">
                                <td style="text-align: center; background:#fcfc9a; font-weight: bold;">JUMLAH</td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_persentase_total->total_anggaran, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_persentase_total->total_realisasi, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= "Rp " . number_format($key_data_rekap_realisasi_persentase_total->total_sisa_anggaran, 0, ",", ".") . ",-" ?></td>
                                <td style="background:#fcfc9a;"><?= number_format($key_data_rekap_realisasi_persentase_total->persentase_realisasi_anggaran, 2, ",", "") . "%"  ?></td>
                            </tr>
                        <?php endforeach ?>

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<div class="row">

</div>

<hr>
<hr>
<hr>
<hr>
<hr>

<!-- <div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">REKAP SEMUA DATA</h2>
            </header>
            <div class="card-body">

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
</div> -->


<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">REKAP SEMUA DATA <?= date("Y") ?></h2>
            </header>
            <div class="card-body">
                <a href="<?= base_url('laporan/ExportExcel') ?>" class="mt-3 mb-3 btn btn-success" id="default-success-downloadExportExcel">
                    <img src="<?= base_url('assets/img/icon-excel.png') ?>" alt="Excel Icon" width="20" height="20" class="me-2">
                    <!-- <i class="fas fa-file-excel"></i>  -->
                    Export ke Excel
                </a>

                <hr>
                <!-- <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools"> -->
                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="data_laporan_seluruhnya">
                    <!-- <table id="data_laporan_seluruhnya"> -->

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

                    <!-- <tbody>
                        <?php
                        // $no = 0;
                        // foreach ($list_data_laporan_seluruhnnya as $key_data_laporan_seluruhnnya) :
                        //     $no++;
                        ?>
                            <tr>
                                <td><?php //echo $no
                                    ?></td>
                                <td><?php //echo $key_data_laporan_seluruhnnya->nama_bidang
                                    ?></td>
                                <td><?php // echo $key_data_laporan_seluruhnnya->nip
                                    ?></td>
                                <td><?php //echo $key_data_laporan_seluruhnnya->nama
                                    ?></td>
                                <td><?php //echo $key_data_laporan_seluruhnnya->kode_rekening_program
                                    ?></td>

                            </tr>
                        <?php // endforeach
                        ?>

                    </tbody> -->
                </table>
            </div>
        </section>
    </div>
</div>