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

<!-- TOTAL ANGGARAN -->
<?php foreach ($anggaran_total as $key_anggaran_total) : ?>

    <!-- start: page -->
    <div class="row">
        <div class="col-lg-12">
            <div class="row mb-3">
                <div class="col-xl-4">
                    <section class="card card-featured-left card-featured-primary mb-3">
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
                                            <strong class="amount"><?= "Rp " . number_format($key_anggaran_total->total_anggaran, 0, ",", ".") . ",-" ?></strong>
                                            <span class="text-primary">
                                                <h3>-</h3>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="summary-footer">
                                        <b><a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a></b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="col-xl-4">
                    <section class="card card-featured-left card-featured-tertiary mb-3">
                        <div class="card-body">
                            <div class="widget-summary">
                                <div class="widget-summary-col widget-summary-col-icon">
                                    <div class="summary-icon bg-tertiary">
                                        <i class="fas fa-thumbtack"></i>
                                    </div>
                                </div>
                                <div class="widget-summary-col">
                                    <div class="summary">
                                        <h4 class="title">REALISASI</h4>
                                        <div class="info">
                                            <strong class="amount"><?= "Rp " . number_format($key_anggaran_total->total_realisasi_anggaran, 0, ",", ".") . ",-" ?></strong>
                                            <span class="text-primary">
                                                <h3><?= number_format($key_anggaran_total->persentase_realisasi_anggaran, 2, ",", "") ?> %</h3>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="summary-footer">
                                        <b><a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a></b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="col-xl-4">
                    <section class="card card-featured-left card-featured-quaternary">
                        <div class="card-body">
                            <div class="widget-summary">
                                <div class="widget-summary-col widget-summary-col-icon">
                                    <div class="summary-icon bg-quaternary">
                                        <i class="fas fa-thumbtack"></i>
                                    </div>
                                </div>
                                <div class="widget-summary-col">
                                    <div class="summary">
                                        <h4 class="title">SISA</h4>
                                        <div class="info">
                                            <strong class="amount"><?= "Rp " . number_format($key_anggaran_total->total_sisa_anggaran, 0, ",", ".") . ",-" ?></strong>
                                            <span class="text-primary">
                                                <h3><?= number_format($key_anggaran_total->persentase_sisa_anggaran, 2, ",", "") ?> %</h3>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="summary-footer">
                                        <b><a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a></b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
<?php endforeach ?>

<hr width="100%" size="1" color="grey" noshade>

<h4 class="font-weight-bold text-dark">DPA <?= date("Y") ?></h4>

<!-- DPA -->
<div class="row">

    <div class="col-lg-12">

        <!-- BIDANG -->
        <div class="toggle toggle-primary" data-plugin-toggle>

            <?php foreach ($anggaran_bidang as $key_bidang) : ?>

                <section class="toggle">
                    <label><?= $key_bidang->nama_bidang ?></label>
                    <div class="toggle-content">

                        <!-- CONTENT -->

                        <table class="table table-responsive-md table-striped mb-0">
                            <tbody>
                                <tr>
                                    <td style="width:30%">
                                        <b><?= $key_bidang->nama_bidang ?></b>
                                        <p><span class="badge badge-success">BIDANG</span><i></i></p>
                                    </td>
                                    <td style="width:15%">
                                        <b><?= "Rp " . number_format($key_bidang->total_anggaran_bidang, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Anggaran</i></p>
                                    </td>
                                    <td style="width:15%">
                                        <b><?= "Rp " . number_format($key_bidang->total_realisasi_anggaran_bidang, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Realisasi</i></p>
                                    </td>
                                    <td style="width:15%">
                                        <b><?= "Rp " . number_format($key_bidang->total_sisa_anggaran_bidang, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Sisa</i></p>
                                    </td>
                                    <td style="width:15%">
                                        <div class="progress progress-xl m-2">
                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                style="width: <?= number_format($key_bidang->persentase_realisasi_anggaran_bidang, 0, ',', '')  ?>%;">
                                                <?= number_format($key_bidang->persentase_realisasi_anggaran_bidang, 2, ",", "") . "%"  ?>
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
                                                    <label><?= $key_rekening_program->kode_rekening_program ?> - <?= $key_rekening_program->nama_rekening_program ?></label>
                                                    <div class="toggle-content">

                                                        <!-- CONTENT -->

                                                        <table class="table table-responsive-md table-striped mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width:30%">
                                                                        <b><?= $key_rekening_program->nama_rekening_program ?></b>
                                                                        <p><span class="badge badge-success">PROGRAM</span><i> Kode : <?= $key_rekening_program->kode_rekening_program ?></i></p>
                                                                    </td>
                                                                    <td style="width:15%">
                                                                        <b><?= "Rp " . number_format($key_rekening_program->total_rekening_program, 0, ",", ".") . ",-"  ?></b>
                                                                        <p><i>Anggaran</i></p>
                                                                    </td>
                                                                    <td style="width:15%">
                                                                        <b><?= "Rp " . number_format($key_rekening_program->total_realisasi_rekening_program, 0, ",", ".") . ",-"  ?></b>
                                                                        <p><i>Realisasi</i></p>
                                                                    </td>
                                                                    <td style="width:15%">
                                                                        <b><?= "Rp " . number_format($key_rekening_program->total_sisa_rekening_program, 0, ",", ".") . ",-"  ?></b>
                                                                        <p><i>Sisa</i></p>
                                                                    </td>
                                                                    <td style="width:15%">
                                                                        <div class="progress progress-xl m-2">
                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                                                style="width: <?= number_format($key_rekening_program->persentase_realisasi_rekening_program, 0, ',', '')  ?>%;">
                                                                                <?= number_format($key_rekening_program->persentase_realisasi_rekening_program, 2, ",", "") . "%"  ?>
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
                                                                            if (
                                                                                $key_bidang->id_bidang == $key_rekening_kegiatan->id_bidang
                                                                                && $key_rekening_program->id_rekening_program == $key_rekening_kegiatan->id_rekening_program
                                                                            ) { ?>

                                                                                <section class="toggle">
                                                                                    <label><?= $key_rekening_kegiatan->kode_rekening_kegiatan ?> - <?= $key_rekening_kegiatan->nama_rekening_kegiatan ?></label>
                                                                                    <div class="toggle-content">

                                                                                        <!-- CONTENT -->

                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td style="width:30%">
                                                                                                        <b><?= $key_rekening_kegiatan->nama_rekening_kegiatan ?></b>
                                                                                                        <p><span class="badge badge-success">KEGIATAN</span><i> Kode : <?= $key_rekening_kegiatan->kode_rekening_kegiatan ?></i></p>
                                                                                                    </td>
                                                                                                    <td style="width:15%">
                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan->total_rekening_kegiatan, 0, ",", ".") . ",-"  ?></b>
                                                                                                        <p><i>Anggaran</i></p>
                                                                                                    </td>
                                                                                                    <td style="width:15%">
                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan->total_realisasi_rekening_kegiatan, 0, ",", ".") . ",-"  ?></b>
                                                                                                        <p><i>Realisasi</i></p>
                                                                                                    </td>
                                                                                                    <td style="width:15%">
                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan->total_sisa_rekening_kegiatan, 0, ",", ".") . ",-"  ?></b>
                                                                                                        <p><i>Sisa</i></p>
                                                                                                    </td>
                                                                                                    <td style="width:15%">
                                                                                                        <div class="progress progress-xl m-2">
                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                                                                                style="width: <?= number_format($key_rekening_kegiatan->persentase_realisasi_rekening_kegiatan, 0, ',', '')  ?>%;">
                                                                                                                <?= number_format($key_rekening_kegiatan->persentase_realisasi_rekening_kegiatan, 2, ",", "") . "%"  ?>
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
                                                                                                            if (
                                                                                                                $key_bidang->id_bidang == $key_rekening_kegiatan_sub->id_bidang
                                                                                                                && $key_rekening_program->id_rekening_program == $key_rekening_kegiatan_sub->id_rekening_program
                                                                                                                && $key_rekening_kegiatan->id_rekening_kegiatan == $key_rekening_kegiatan_sub->id_rekening_kegiatan
                                                                                                            ) { ?>

                                                                                                                <section class="toggle">
                                                                                                                    <label><?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?> - <?= $key_rekening_kegiatan_sub->nama_rekening_kegiatan_sub ?></label>
                                                                                                                    <div class="toggle-content">

                                                                                                                        <!-- CONTENT -->

                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                            <tbody>
                                                                                                                                <tr>
                                                                                                                                    <td style="width:30%">
                                                                                                                                        <b><?= $key_rekening_kegiatan_sub->nama_rekening_kegiatan_sub ?></b>
                                                                                                                                        <p><span class="badge badge-success">SUB KEGIATAN</span><i> Kode : <?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?></i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:15%">
                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan_sub->total_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:15%">
                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan_sub->total_realisasi_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:15%">
                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan_sub->total_sisa_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                        <p><i>Sisa</i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:15%">
                                                                                                                                        <div class="progress progress-xl m-2">
                                                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                                                                                                                style="width: <?= number_format($key_rekening_kegiatan_sub->persentase_realisasi_rekening_kegiatan_sub, 0, ',', '')  ?>%;">
                                                                                                                                                <?= number_format($key_rekening_kegiatan_sub->persentase_realisasi_rekening_kegiatan_sub, 2, ",", "") . "%"  ?>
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
                                                                                                                                        foreach ($rekening_belanja as $key_rekening_belanja) :
                                                                                                                                            if (
                                                                                                                                                $key_bidang->id_bidang == $key_rekening_belanja->id_bidang
                                                                                                                                                && $key_rekening_program->id_rekening_program == $key_rekening_belanja->id_rekening_program
                                                                                                                                                && $key_rekening_kegiatan->id_rekening_kegiatan == $key_rekening_belanja->id_rekening_kegiatan
                                                                                                                                                && $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja->id_rekening_kegiatan_sub
                                                                                                                                            ) {
                                                                                                                                        ?>

                                                                                                                                                <section class="toggle">
                                                                                                                                                    <label><?= $key_rekening_belanja->kode_rekening_belanja ?> - <?= $key_rekening_belanja->nama_rekening_belanja ?></label>
                                                                                                                                                    <div class="toggle-content">

                                                                                                                                                        <!-- CONTENT -->

                                                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                                                            <tbody>
                                                                                                                                                                <tr>
                                                                                                                                                                    <td style="width:30%">
                                                                                                                                                                        <b><?= $key_rekening_belanja->nama_rekening_belanja ?></b>
                                                                                                                                                                        <p><span class="badge badge-success">BELANJA</span><i> Kode : <?= $key_rekening_belanja->kode_rekening_belanja ?></i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:15%">
                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja->total_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:15%">
                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja->total_realisasi_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:15%">
                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja->total_sisa_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                        <p><i>Sisa</i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:15%">
                                                                                                                                                                        <div class="progress progress-xl m-2">
                                                                                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                                                                                                                                                style="width: <?= number_format($key_rekening_belanja->persentase_realisasi_rekening_belanja, 0, ',', '')  ?>%;">
                                                                                                                                                                                <?= number_format($key_rekening_belanja->persentase_realisasi_rekening_belanja, 2, ",", "") . "%"  ?>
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
                                                                                                                                                                        foreach ($rekening_belanja_sub as $key_rekening_belanja_sub) :
                                                                                                                                                                            if (
                                                                                                                                                                                $key_bidang->id_bidang == $key_rekening_belanja_sub->id_bidang
                                                                                                                                                                                && $key_rekening_program->id_rekening_program == $key_rekening_belanja_sub->id_rekening_program
                                                                                                                                                                                && $key_rekening_kegiatan->id_rekening_kegiatan == $key_rekening_belanja_sub->id_rekening_kegiatan
                                                                                                                                                                                && $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja_sub->id_rekening_kegiatan_sub
                                                                                                                                                                                && $key_rekening_belanja->id_rekening_belanja == $key_rekening_belanja_sub->id_rekening_belanja
                                                                                                                                                                            ) { ?>

                                                                                                                                                                                <section class="toggle">
                                                                                                                                                                                    <label><?= $key_rekening_belanja_sub->nama_rekening_belanja_sub ?></label>
                                                                                                                                                                                    <div class="toggle-content">

                                                                                                                                                                                        <!-- CONTENT -->

                                                                                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                                                                                            <tbody>
                                                                                                                                                                                                <tr>
                                                                                                                                                                                                    <!-- <td style="width:40%">
                                                                                                                                                                                                        <b><?= $key_rekening_belanja_sub->nama_rekening_belanja_sub ?></b>
                                                                                                                                                                                                        <p><span class="badge badge-success">-</span></p>
                                                                                                                                                                                                    </td> -->
                                                                                                                                                                                                    <td style="width:25%">
                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub->total_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:25%">
                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub->total_realisasi_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:25%">
                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub->total_sisa_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                        <p><i>Sisa</i></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:25%">
                                                                                                                                                                                                        <div class="progress progress-xl m-2">
                                                                                                                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                                                                                                                                                                                style="width: <?= number_format($key_rekening_belanja_sub->persentase_realisasi_rekening_belanja_sub, 0, ',', '')  ?>%;">
                                                                                                                                                                                                                <?= number_format($key_rekening_belanja_sub->persentase_realisasi_rekening_belanja_sub, 2, ",", "") . "%"  ?>
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                </tr>
                                                                                                                                                                                            </tbody>
                                                                                                                                                                                        </table>

                                                                                                                                                                                        <!-- REKENING SUB BELANJA RINCIAN -->
                                                                                                                                                                                        <a href="<?= base_url('laporan/belanja_detail/') .
                                                                                                                                                                                                        $key_rekening_belanja_sub->id_bidang . '-' .
                                                                                                                                                                                                        $key_rekening_belanja_sub->id_rekening_program . '-' .
                                                                                                                                                                                                        $key_rekening_belanja_sub->id_rekening_kegiatan . '-' .
                                                                                                                                                                                                        $key_rekening_belanja_sub->id_rekening_kegiatan_sub . '-' .
                                                                                                                                                                                                        $key_rekening_belanja_sub->tahun ?>" type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-primary" target="_blank">Klik untuk DATA lebih detail</a>


                                                                                                                                                                                    </div>
                                                                                                                                                                                </section>
                                                                                                                                                                            <?php } ?>

                                                                                                                                                                        <?php endforeach; ?>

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


<hr width="100%" size="1" color="grey" noshade>

<!-- STATISTIK -->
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

<hr width="100%" size="1" color="grey" noshade>

<!-- TABEL -->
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

<hr width="100%" size="1" color="grey" noshade>

<!-- STATISTIK -->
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

<hr width="100%" size="1" color="grey" noshade>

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

<!-- DOWNLOAD EXCEL -->
<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">REKAP SEMUA DATA <?= date("Y") ?></h2>
            </header>
            <div class="card-body">
                <a href="<?= base_url('laporan/ExportExcel') ?>" class="btn btn-success">
                    <img src="<?= base_url('assets/img/icon-excel.png') ?>" alt="Excel Icon" width="20" height="20" class="me-2">
                    Export ke Excel
                </a>

                <!-- <hr> -->
                <!-- <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools"> -->
                <!-- <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="data_laporan_seluruhnya">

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
                </table> -->
            </div>
        </section>
    </div>
</div>