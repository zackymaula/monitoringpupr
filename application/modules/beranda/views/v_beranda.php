<div class="row">
    <div class="col-lg-12">
        <section class="card card-featured-left card-featured-primary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-primary">
                            <i class="fas fa-list-check"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">Selamat Datang</h4>
                            <div class="info">
                                <strong class="amount">Sistem Informasi Monitoring Dinas PUPR Kota Kediri</strong>
                            </div>
                        </div>
                        <div class="summary-footer">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php
$anggaran_realisasi = 3123123123;
$anggaran_realisasi_persentase = 0;
$anggaran_sisa = 0;
$anggaran_sisa_persentase = 0;
foreach ($anggaran_total as $key_anggaran_total) :

    //NILAI SISA ANGGARAN
    $anggaran_sisa = $key_anggaran_total->anggaran_total - $anggaran_realisasi;

    //FORMAT PENULISAN RUPIAH
    $anggaran_total_format =  "Rp " . number_format($key_anggaran_total->anggaran_total, 0, ",", ".") . ",-";
    $anggaran_realisasi_format =  "Rp " . number_format($anggaran_realisasi, 0, ",", ".") . ",-";
    $anggaran_sisa_format =  "Rp " . number_format($anggaran_sisa, 0, ",", ".") . ",-";

    //CONVERT KE PERSENTASE
    $anggaran_realisasi_persentase = ($anggaran_realisasi / $key_anggaran_total->anggaran_total) * 100;
    $anggaran_realisasi_persentase_format = number_format((float)$anggaran_realisasi_persentase, 2, ',', '');

    $anggaran_sisa_persentase = ($anggaran_sisa / $key_anggaran_total->anggaran_total) * 100;
    $anggaran_sisa_persentase_format = number_format((float)$anggaran_sisa_persentase, 2, ',', '');
?>
    <div class="row">
        <div class="col-lg-4">
            <section class="card card-featured-left card-featured-primary mb-4">
                <div class="card-body">
                    <div class="widget-summary">
                        <div class="widget-summary-col widget-summary-col-icon">
                            <div class="summary-icon bg-primary">
                                <i class="fas fa-thumbtack"></i>
                            </div>
                        </div>
                        <div class="widget-summary-col">
                            <div class="summary">
                                <h4 class="title">ANGGARAN</h4>
                                <div class="info">
                                    <strong class="amount"><?= $anggaran_total_format ?></strong>
                                    <span class="text-primary">
                                        <h3>-</h3>
                                    </span>
                                </div>
                            </div>
                            <div class="summary-footer">
                                <a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-4">
            <section class="card card-featured-left card-featured-primary mb-4">
                <div class="card-body">
                    <div class="widget-summary">
                        <div class="widget-summary-col widget-summary-col-icon">
                            <div class="summary-icon bg-primary">
                                <i class="fas fa-thumbtack"></i>
                            </div>
                        </div>
                        <div class="widget-summary-col">
                            <div class="summary">
                                <h4 class="title">REALISASI</h4>
                                <div class="info">
                                    <strong class="amount"><?= $anggaran_realisasi_format ?></strong>
                                    <span class="text-primary">
                                        <h3><?= $anggaran_realisasi_persentase_format ?> %</h3>
                                    </span>
                                </div>
                            </div>
                            <div class="summary-footer">
                                <a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-lg-4">
            <section class="card card-featured-left card-featured-primary mb-4">
                <div class="card-body">
                    <div class="widget-summary">
                        <div class="widget-summary-col widget-summary-col-icon">
                            <div class="summary-icon bg-primary">
                                <i class="fas fa-thumbtack"></i>
                            </div>
                        </div>
                        <div class="widget-summary-col">
                            <div class="summary">
                                <h4 class="title">SISA</h4>
                                <div class="info">
                                    <strong class="amount"><?= $anggaran_sisa_format ?></strong>
                                    <span class="text-primary">
                                        <h3><?= $anggaran_sisa_persentase_format ?> %</h3>
                                    </span>
                                </div>
                            </div>
                            <div class="summary-footer">
                                <a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
<?php endforeach ?>

<div class="row">


    <div class="col-lg-12">
        <h4 class="font-weight-bold text-dark">BELANJA</h4>

        <!-- BIDANG -->
        <div class="toggle toggle-primary" data-plugin-toggle>

            <?php foreach ($bidang as $key_bidang) : ?>

                <section class="toggle">
                    <label><?= $key_bidang->nama_bidang ?></label>
                    <div class="toggle-content">

                        <!-- CONTENT -->

                        <table class="table table-responsive-md table-striped mb-0">
                            <tbody>
                                <tr>
                                    <td style="width:40%">
                                        <b><?= $key_bidang->nama_bidang ?></b>
                                        <p><span class="badge badge-success">BIDANG</span><i></i></p>
                                    </td>
                                    <td style="width:20%">
                                        <b><?= "Rp " . number_format($key_bidang->total_anggaran_bidang, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Anggaran</i></p>
                                    </td>
                                    <td style="width:20%">
                                        <b>0</b>
                                        <p><i>Realisasi</i></p>
                                    </td>
                                    <td style="width:20%">
                                        <div class="progress progress-xl m-2">
                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                                70%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>


                        <!-- REKENING PROGRAM -->
                        <section class="card card-featured card-featured-primary mb-12">
                            <div class="card-body">

                                <div class="col-lg-12">
                                    <div class="toggle toggle-quaternary">

                                        <?php foreach ($rekening_program as $key_rekening_program) :
                                            if ($key_bidang->id_bidang == $key_rekening_program->id_bidang) { ?>

                                                <section class="toggle">
                                                    <label><?= $key_rekening_program->kode_rekening ?> - <?= $key_rekening_program->nama_rekening ?></label>
                                                    <div class="toggle-content">

                                                        <!-- CONTENT -->

                                                        <table class="table table-responsive-md table-striped mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width:40%">
                                                                        <b><?= $key_rekening_program->nama_rekening ?></b>
                                                                        <p><span class="badge badge-success">PROGRAM</span><i> Kode : <?= $key_rekening_program->kode_rekening ?></i></p>
                                                                    </td>
                                                                    <td style="width:20%">
                                                                        <b><?= "Rp " . number_format($key_rekening_program->total_rekening_program, 0, ",", ".") . ",-"  ?></b>
                                                                        <p><i>Anggaran</i></p>
                                                                    </td>
                                                                    <td style="width:20%">
                                                                        <b>0</b>
                                                                        <p><i>Realisasi</i></p>
                                                                    </td>
                                                                    <td style="width:20%">
                                                                        <div class="progress progress-xl m-2">
                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                                                                70%
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>


                                                        <!-- REKENING KEGIATAN -->

                                                        <section class="card card-featured card-featured-success mb-12">
                                                            <div class="card-body">

                                                                <div class="col-lg-12">
                                                                    <div class="toggle toggle-quaternary">

                                                                        <?php foreach ($rekening_kegiatan as $key_rekening_kegiatan) :
                                                                            if ($key_rekening_program->id_rekening_program == $key_rekening_kegiatan->id_rekening_program) { ?>

                                                                                <section class="toggle">
                                                                                    <label><?= $key_rekening_kegiatan->kode_rekening ?> - <?= $key_rekening_kegiatan->nama_rekening ?></label>
                                                                                    <div class="toggle-content">

                                                                                        <!-- CONTENT -->

                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td style="width:40%">
                                                                                                        <b><?= $key_rekening_kegiatan->nama_rekening ?></b>
                                                                                                        <p><span class="badge badge-success">KEGIATAN</span><i> Kode : <?= $key_rekening_kegiatan->kode_rekening ?></i></p>
                                                                                                    </td>
                                                                                                    <td style="width:20%">
                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan->total_rekening_kegiatan, 0, ",", ".") . ",-"  ?></b>
                                                                                                        <p><i>Anggaran</i></p>
                                                                                                    </td>
                                                                                                    <td style="width:20%">
                                                                                                        <b>0</b>
                                                                                                        <p><i>Realisasi</i></p>
                                                                                                    </td>
                                                                                                    <td style="width:20%">
                                                                                                        <div class="progress progress-xl m-2">
                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                                                                                                70%
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>

                                                                                        <!-- REKENING KEGIATAN SUB -->

                                                                                        <section class="card card-featured card-featured-warning mb-12">
                                                                                            <div class="card-body">

                                                                                                <div class="col-lg-12">
                                                                                                    <div class="toggle toggle-quaternary">

                                                                                                        <?php foreach ($rekening_kegiatan_sub as $key_rekening_kegiatan_sub) :
                                                                                                            if ($key_rekening_kegiatan->id_rekening_kegiatan == $key_rekening_kegiatan_sub->id_rekening_kegiatan) { ?>

                                                                                                                <section class="toggle">
                                                                                                                    <label><?= $key_rekening_kegiatan_sub->kode_rekening ?> - <?= $key_rekening_kegiatan_sub->nama_rekening ?></label>
                                                                                                                    <div class="toggle-content">

                                                                                                                        <!-- CONTENT -->

                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                            <tbody>
                                                                                                                                <tr>
                                                                                                                                    <td style="width:40%">
                                                                                                                                        <b><?= $key_rekening_kegiatan_sub->nama_rekening ?></b>
                                                                                                                                        <p><span class="badge badge-success">SUB KEGIATAN</span><i> Kode : <?= $key_rekening_kegiatan_sub->kode_rekening ?></i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:20%">
                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan_sub->total_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:20%">
                                                                                                                                        <b>0</b>
                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:20%">
                                                                                                                                        <div class="progress progress-xl m-2">
                                                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                                                                                                                                70%
                                                                                                                                            </div>
                                                                                                                                        </div>
                                                                                                                                    </td>
                                                                                                                                </tr>
                                                                                                                            </tbody>
                                                                                                                        </table>


                                                                                                                        <!-- REKENING BELANJA -->

                                                                                                                        <section class="card card-featured card-featured-danger mb-12">
                                                                                                                            <div class="card-body">

                                                                                                                                <div class="col-lg-12">
                                                                                                                                    <div class="toggle toggle-primary toggle-sm">

                                                                                                                                        <?php
                                                                                                                                        // $key_rekening_belanja_index = 0;
                                                                                                                                        // foreach ($rekening_belanja as $key_rekening_belanja) :
                                                                                                                                        //     if ($key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja->id_rekening_kegiatan_sub && $key_rekening_belanja_index != $key_rekening_belanja->id_rekening_belanja) {
                                                                                                                                        //         $key_rekening_belanja_index = $key_rekening_belanja->id_rekening_belanja;

                                                                                                                                        foreach ($rekening_belanja as $key_rekening_belanja) :
                                                                                                                                            if ($key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja->id_rekening_kegiatan_sub) {
                                                                                                                                        ?>

                                                                                                                                                <section class="toggle">
                                                                                                                                                    <label><?= $key_rekening_belanja->kode_rekening ?> - <?= $key_rekening_belanja->nama_rekening ?></label>
                                                                                                                                                    <div class="toggle-content">

                                                                                                                                                        <!-- CONTENT -->

                                                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                                                            <tbody>
                                                                                                                                                                <tr>
                                                                                                                                                                    <td style="width:40%">
                                                                                                                                                                        <b><?= $key_rekening_belanja->nama_rekening ?></b>
                                                                                                                                                                        <p><span class="badge badge-success">BELANJA</span><i> Kode : <?= $key_rekening_belanja->kode_rekening ?></i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja->total_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                        <b>0</b>
                                                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                        <div class="progress progress-xl m-2">
                                                                                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                                                                                                                                                                70%
                                                                                                                                                                            </div>
                                                                                                                                                                        </div>
                                                                                                                                                                    </td>
                                                                                                                                                                </tr>
                                                                                                                                                            </tbody>
                                                                                                                                                        </table>

                                                                                                                                                        <!-- REKENING SUB BELANJA -->

                                                                                                                                                        <section class="card card-featured card-featured-info mb-12">
                                                                                                                                                            <div class="card-body">

                                                                                                                                                                <div class="col-lg-12">
                                                                                                                                                                    <div class="toggle toggle-primary toggle-sm">

                                                                                                                                                                        <?php

                                                                                                                                                                        // $total_anggaran_rekening_belanja_sub_rincian_X = 0;
                                                                                                                                                                        // $total_anggaran_rekening_belanja_sub_rincian_Y;

                                                                                                                                                                        // $key_rekening_belanja_sub_index = 0;
                                                                                                                                                                        // foreach ($rekening_belanja_sub as $key_rekening_belanja_sub) :

                                                                                                                                                                        //     if (
                                                                                                                                                                        //         $key_rekening_belanja->id_rekening_belanja == $key_rekening_belanja_sub->id_rekening_belanja
                                                                                                                                                                        //         && $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja_sub->id_rekening_kegiatan_sub
                                                                                                                                                                        //         && $key_rekening_belanja_sub_index != $key_rekening_belanja_sub->id_rekening_belanja_sub
                                                                                                                                                                        //     ) {
                                                                                                                                                                        //         $key_rekening_belanja_sub_index = $key_rekening_belanja_sub->id_rekening_belanja_sub;


                                                                                                                                                                        //         // TOTAL PENJUMLAHAN REKENING SUB BELANJA RINCIAN
                                                                                                                                                                        //         foreach ($rekening_belanja_sub_rincian as $key_rekening_belanja_sub_rincian) :
                                                                                                                                                                        //             if (
                                                                                                                                                                        //                 $key_rekening_belanja_sub->id_rekening_belanja_sub == $key_rekening_belanja_sub_rincian->id_rekening_belanja_sub
                                                                                                                                                                        //                 && $key_rekening_belanja->id_rekening_belanja == $key_rekening_belanja_sub_rincian->id_rekening_belanja
                                                                                                                                                                        //                 && $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja_sub_rincian->id_rekening_kegiatan_sub
                                                                                                                                                                        //             ) {
                                                                                                                                                                        //                 $total_anggaran_rekening_belanja_sub_rincian_X += $key_rekening_belanja_sub_rincian->nominal_anggaran;
                                                                                                                                                                        //             }
                                                                                                                                                                        //         endforeach;
                                                                                                                                                                        //         $total_anggaran_rekening_belanja_sub_rincian_Y = $total_anggaran_rekening_belanja_sub_rincian_X;
                                                                                                                                                                        ?>

                                                                                                                                                                        <?php
                                                                                                                                                                        foreach ($rekening_belanja_sub as $key_rekening_belanja_sub) :
                                                                                                                                                                            if (
                                                                                                                                                                                $key_rekening_belanja->id_rekening_belanja == $key_rekening_belanja_sub->id_rekening_belanja
                                                                                                                                                                                && $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja_sub->id_rekening_kegiatan_sub
                                                                                                                                                                            ) { ?>

                                                                                                                                                                                <section class="toggle">
                                                                                                                                                                                    <label><?= $key_rekening_belanja_sub->nama_rekening ?></label>
                                                                                                                                                                                    <div class="toggle-content">

                                                                                                                                                                                        <!-- CONTENT -->

                                                                                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                                                                                            <tbody>
                                                                                                                                                                                                <tr>
                                                                                                                                                                                                    <td style="width:40%">
                                                                                                                                                                                                        <b><?= $key_rekening_belanja_sub->nama_rekening ?></b>
                                                                                                                                                                                                        <p><span class="badge badge-success">SUB BELANJA</span></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub->total_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                        <b>0</b>
                                                                                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                        <div class="progress progress-xl m-2">
                                                                                                                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                                                                                                                                                                                                70%
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                </tr>
                                                                                                                                                                                            </tbody>
                                                                                                                                                                                        </table>

                                                                                                                                                                                        <!-- REKENING SUB BELANJA RINCIAN -->

                                                                                                                                                                                        <section class="card card-featured card-featured-dark mb-12">
                                                                                                                                                                                            <div class="card-body">

                                                                                                                                                                                                <div class="col-lg-12">
                                                                                                                                                                                                    <div class="toggle toggle-primary toggle-sm">

                                                                                                                                                                                                        <?php

                                                                                                                                                                                                        foreach ($rekening_belanja_sub_rincian as $key_rekening_belanja_sub_rincian) :

                                                                                                                                                                                                            if (
                                                                                                                                                                                                                $key_rekening_belanja_sub->id_rekening_belanja_sub == $key_rekening_belanja_sub_rincian->id_rekening_belanja_sub
                                                                                                                                                                                                                && $key_rekening_belanja->id_rekening_belanja == $key_rekening_belanja_sub_rincian->id_rekening_belanja
                                                                                                                                                                                                                && $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja_sub_rincian->id_rekening_kegiatan_sub
                                                                                                                                                                                                            ) {
                                                                                                                                                                                                        ?>

                                                                                                                                                                                                                <section class="toggle">
                                                                                                                                                                                                                    <label><?= $key_rekening_belanja_sub_rincian->nama_rekening ?></label>
                                                                                                                                                                                                                    <div class="toggle-content">

                                                                                                                                                                                                                        <!-- CONTENT -->

                                                                                                                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                                                                                                                            <tbody>
                                                                                                                                                                                                                                <tr>
                                                                                                                                                                                                                                    <td style="width:40%">
                                                                                                                                                                                                                                        <b><?= $key_rekening_belanja_sub_rincian->nama_rekening ?></b>
                                                                                                                                                                                                                                        <p><span class="badge badge-success">SUB BELANJA RINCIAN</span><i> Spesifikasi : <?= $key_rekening_belanja_sub_rincian->spesifikasi ?></i></p>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub_rincian->nominal_anggaran, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                                                        <b>0</b>
                                                                                                                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                                                        <div class="progress progress-xl m-2">
                                                                                                                                                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 10%;">
                                                                                                                                                                                                                                                10%
                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                </tr>
                                                                                                                                                                                                                            </tbody>
                                                                                                                                                                                                                        </table>

                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                </section>
                                                                                                                                                                                                            <?php } ?>

                                                                                                                                                                                                        <?php endforeach;
                                                                                                                                                                                                        ?>

                                                                                                                                                                                                    </div>
                                                                                                                                                                                                </div>

                                                                                                                                                                                            </div>
                                                                                                                                                                                        </section>


                                                                                                                                                                                    </div>
                                                                                                                                                                                </section>
                                                                                                                                                                            <?php } ?>

                                                                                                                                                                        <?php endforeach;
                                                                                                                                                                        //$total_anggaran_rekening_belanja_sub_rincian_X = 0; 
                                                                                                                                                                        ?>

                                                                                                                                                                    </div>
                                                                                                                                                                </div>

                                                                                                                                                            </div>
                                                                                                                                                        </section>


                                                                                                                                                    </div>
                                                                                                                                                </section>
                                                                                                                                            <?php } ?>

                                                                                                                                        <?php endforeach ?>

                                                                                                                                    </div>
                                                                                                                                </div>

                                                                                                                            </div>
                                                                                                                        </section>

                                                                                                                    </div>
                                                                                                                </section>
                                                                                                            <?php } ?>

                                                                                                        <?php endforeach ?>

                                                                                                    </div>
                                                                                                </div>

                                                                                            </div>
                                                                                        </section>


                                                                                    </div>
                                                                                </section>
                                                                            <?php } ?>

                                                                        <?php endforeach ?>

                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </section>

                                                    </div>
                                                </section>
                                            <?php } ?>

                                        <?php endforeach ?>

                                    </div>
                                </div>

                            </div>
                        </section>

                    </div>
                </section>

            <?php endforeach ?>

        </div>
    </div>
</div>

<!-- 
<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">

                <h2 class="card-title"></h2>
            </header>
            <div class="card-body">

                <form id="form" action="#" class="form-horizontal" method="POST">
                    <div class="row form-group pb-3">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput"><b>Pilih Tahun</b></label>
                                <select class="form-control" id="formGroupExampleInput">
                                    <option value="1">2024</option>
                                    <option value="1">2025</option>
                                    <option value="1">2026</option>
                                    <option value="1">2027</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput"><b>Pilih Bidang</b></label>
                                <select class="form-control" id="formGroupExampleInput">
                                    <option value="1">Semua Bidang</option>
                                    <option value="1">Sekretariat</option>
                                    <option value="1">Tata Ruang</option>
                                    <option value="1">Cipta Karya</option>
                                    <option value="1">Bina Marga</option>
                                    <option value="1">Sumber Daya Air</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput"><b>Pilih Rekening</b></label>
                                <select class="form-control" id="formGroupExampleInput">
                                    <option value="1">Semua Rekening</option>
                                    <option value="1">Rekening Program</option>
                                    <option value="1">R. Program + R. Kegiatan</option>
                                    <option value="1">R. Program + R. Kegiatan + R. Sub Kegiatan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput">/</label>
                                <button type="submit" class="btn btn-primary form-control" id="formGroupExampleInput">FILTER</button>
                            </div>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered table-striped mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE REKENING</th>
                            <th>NAMA KEGIATAN DAN RINCIAN</th>
                            <th>ANGGARAN</th>
                            <th>REALISASI</th>
                            <th>REALISASI (%)</th>
                            <th>SISA</th>
                            <th>SISA (%)</th>
                            <th>RINCIAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>1.03.02</td>
                            <td>PROGRAM PENGELOLAAN SUMBER DAYA AIR (SDA)</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>1.03.02.2.01</td>
                            <td>Pengelolaan SDA dan Bangunan Pengaman Pantai pada Wilayah Sungai (WS) dalam 1 (Satu) Daerah Kabupaten/Kota</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>1.03.02.2.01.0115</td>
                            <td>Pembangunan Tanggul Sungai</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>5.1.02.05.01.0005</td>
                            <td>Belanja Modal Alat Kantor Lainnya</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>1.03.02.2.01.0115</td>
                            <td>Pembangunan Tanggul Sungai</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>5.2.04.02.04.0005</td>
                            <td>Belanja Modal Bangunan Pengaman Pengamanan Sungai/Pantai</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan_belanja_modal') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div> 
-->