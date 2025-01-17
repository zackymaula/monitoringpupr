<div class="row">
    <div class="col-lg-12 col-xl-12">
        <section class="card mt-12">
            <header class="card-header bg-primary">
                <div class="card-header-icon">
                    <i class="fas fa-list-check"></i>
                </div>
            </header>
            <div class="card-body text-center">
                <h3 class="font-weight-semibold mt-3 text-center"><strong class="amount">Sistem Informasi Monitoring Dinas PUPR Kota Kediri</strong></h3>
                <p class="text-center">Selamat Datang</p>
            </div>
        </section>
    </div>
</div>

<?php foreach ($anggaran_total as $key_anggaran_total) : ?>

    <!-- start: page -->
    <div class="row">
        <div class="col-lg-6 mb-3">
            <section class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-8">
                            <div class="chart-data-selector" id="salesSelectorWrapper">

                                <h2>
                                    Realisasi <?= $key_anggaran_total->tahun ?>
                                </h2>
                                <div id="salesSelectorItems" class="chart-data-selector-items mt-3">
                                    <!-- Flot: Sales Porto Admin -->
                                    <div class="chart chart-sm" data-sales-rel="Porto Admin" id="flotDashSales1" class="chart-active" style="height: 203px;"></div>
                                    <script>
                                        var flotDashSales1Data = [{
                                            data: <?= $statistik_total_realisasi_per_bulan; ?>,
                                            color: "#734ba9"
                                        }];

                                        // See: js/examples/examples.dashboard.js for more settings.
                                    </script>

                                </div>

                            </div>
                        </div>
                        <div class="col-xl-4 text-center">
                            <!-- <h2 class="card-title mt-3">Sales Goal</h2> -->
                            <div class="liquid-meter-wrapper liquid-meter-sm mt-3">
                                <div class="liquid-meter">
                                    <meter min="0" max="100" value="<?= number_format($key_anggaran_total->persentase_realisasi_anggaran, 2, ",", "") ?>" id="meterDark"></meter>
                                </div>
                                <div class="liquid-meter-selector mt-4 pt-1">
                                    Realisasi Total (%)
                                    <!-- <a href="#" data-val="35" class="active">Monthly Goal</a> -->
                                    <!-- <a href="#" data-val="28">Annual Goal</a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-lg-6">
            <div class="row mb-3">
                <div class="col-xl-12">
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
                                            <!-- <span class="text-primary">(14 unread)</span> -->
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
            <div class="row">
                <div class="col-xl-6">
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
                <div class="col-xl-6">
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


    <!-- <div class="row">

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
                                    <strong class="amount"><?= "Rp " . number_format($key_anggaran_total->total_anggaran, 0, ",", ".") . ",-" ?></strong>
                                    <span class="text-primary">
                                        <h3>-</h3>
                                    </span>
                                </div>
                            </div>
                            <div class="summary-footer">
                                <h3><b><a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a></b></h3>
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
                                    <strong class="amount"><?= "Rp " . number_format($key_anggaran_total->total_realisasi_anggaran, 0, ",", ".") . ",-" ?></strong>
                                    <span class="text-primary">
                                        <h3><?= number_format($key_anggaran_total->persentase_realisasi_anggaran, 2, ",", "") ?> %</h3>
                                    </span>
                                </div>
                            </div>
                            <div class="summary-footer">
                                <h3><b><a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a></b></h3>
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
                                    <strong class="amount"><?= "Rp " . number_format($key_anggaran_total->total_sisa_anggaran, 0, ",", ".") . ",-" ?></strong>
                                    <span class="text-primary">
                                        <h3><?= number_format($key_anggaran_total->persentase_sisa_anggaran, 2, ",", "") ?> %</h3>
                                    </span>
                                </div>
                            </div>
                            <div class="summary-footer">
                                <h3><b><a class="text-muted text-uppercase"><?= $key_anggaran_total->tahun ?></a></b></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div> -->

<?php endforeach ?>

<div class="row">
    <div class="col-lg-4">
        <section class="card card-primary mb-4">
            <header class="card-header">
                <h2 class="card-title">FILTER</h2>
            </header>
            <div class="card-body">

                <form id="form" action="<?= base_url('beranda/filter') ?>" class="form-horizontal" method="POST">
                    <div class="row form-group pb-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput"><b>Pilih Tahun</b></label>
                                <select class="form-control" name="filter_tahun" id="formGroupExampleInput">
                                    <option value="">-- pilih tahun --</option>
                                    <option value="2023">2023</option>
                                    <option value="2024">2024</option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                    <option value="2027">2027</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput">/</label>
                                <button type="submit" class="btn btn-primary form-control" id="formGroupExampleInput">FILTER</button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </section>
    </div>
</div>

<div class="row">

    <div class="col-lg-12">
        <h4 class="font-weight-bold text-dark">RENCANA KERJA DAN ANGGARAN (RKA) <?= $key_anggaran_total->tahun ?></h4>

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

                                                                                                                                                                                        <section class="card">
                                                                                                                                                                                            <div class="card-body">

                                                                                                                                                                                                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0">
                                                                                                                                                                                                    <thead>
                                                                                                                                                                                                        <tr>
                                                                                                                                                                                                            <th rowspan="2" style="text-align: center;">No</th>
                                                                                                                                                                                                            <th rowspan="2" style="text-align: center;">RINCIAN</th>
                                                                                                                                                                                                            <th rowspan="2" style="text-align: center;">NOMINAL ANGGARAN</th>
                                                                                                                                                                                                            <th rowspan="2" style="text-align: center;">NILAI KONTRAK</th>
                                                                                                                                                                                                            <th colspan="12" style="text-align: center;">REALISASI</th>
                                                                                                                                                                                                            <th rowspan="2" style="text-align: center;">TOTAL REALISASI</th>
                                                                                                                                                                                                            <th rowspan="2" style="text-align: center;">SISA ANGGARAN</th>
                                                                                                                                                                                                        </tr>
                                                                                                                                                                                                        <tr>
                                                                                                                                                                                                            <th>Januari</th>
                                                                                                                                                                                                            <th>Februari</th>
                                                                                                                                                                                                            <th>Maret</th>
                                                                                                                                                                                                            <th>April</th>
                                                                                                                                                                                                            <th>Mei</th>
                                                                                                                                                                                                            <th>Juni</th>
                                                                                                                                                                                                            <th>Juli</th>
                                                                                                                                                                                                            <th>Agustus</th>
                                                                                                                                                                                                            <th>September</th>
                                                                                                                                                                                                            <th>Oktober</th>
                                                                                                                                                                                                            <th>November</th>
                                                                                                                                                                                                            <th>Desember</th>
                                                                                                                                                                                                        </tr>
                                                                                                                                                                                                    </thead>
                                                                                                                                                                                                    <tbody>
                                                                                                                                                                                                        <?php
                                                                                                                                                                                                        $no = 0;
                                                                                                                                                                                                        foreach ($rekening_belanja_sub_rincian as $key_rekening_belanja_sub_rincian) :

                                                                                                                                                                                                            if (
                                                                                                                                                                                                                $key_bidang->id_bidang == $key_rekening_belanja_sub_rincian->id_bidang
                                                                                                                                                                                                                && $key_rekening_program->id_rekening_program == $key_rekening_belanja_sub_rincian->id_rekening_program
                                                                                                                                                                                                                && $key_rekening_kegiatan->id_rekening_kegiatan == $key_rekening_belanja_sub_rincian->id_rekening_kegiatan
                                                                                                                                                                                                                && $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja_sub_rincian->id_rekening_kegiatan_sub
                                                                                                                                                                                                                && $key_rekening_belanja->id_rekening_belanja == $key_rekening_belanja_sub_rincian->id_rekening_belanja
                                                                                                                                                                                                                && $key_rekening_belanja_sub->id_rekening_belanja_sub == $key_rekening_belanja_sub_rincian->id_rekening_belanja_sub
                                                                                                                                                                                                            ) {
                                                                                                                                                                                                                $no++; ?>
                                                                                                                                                                                                                <tr>
                                                                                                                                                                                                                    <td><?= $no ?></td>
                                                                                                                                                                                                                    <td><b><?= $key_rekening_belanja_sub_rincian->nama_rekening_belanja_sub_rincian ?></b><br>
                                                                                                                                                                                                                        <i>Spesifikasi : <?= $key_rekening_belanja_sub_rincian->spesifikasi ?> </i>
                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                    <td><?= "Rp " . number_format($key_rekening_belanja_sub_rincian->nominal_anggaran, 0, ",", ".") . ",-"  ?></td>

                                                                                                                                                                                                                    <!-- VIEW DATA KONTRAK -->
                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                        <?php
                                                                                                                                                                                                                        if ($key_rekening_belanja_sub_rincian->kontrak == '1' && $key_rekening_belanja_sub_rincian->nilai_kontrak != 0) { ?>
                                                                                                                                                                                                                            <?= "Rp " . number_format($key_rekening_belanja_sub_rincian->nilai_kontrak, 0, ",", ".") . ",-"  ?>
                                                                                                                                                                                                                            <br>
                                                                                                                                                                                                                            <a href="#edit<?= $key_rekening_belanja_sub_rincian->id_anggaran ?>" type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-primary modal-basic">Detail</a>
                                                                                                                                                                                                                        <?php } else if ($key_rekening_belanja_sub_rincian->kontrak == '1' && $key_rekening_belanja_sub_rincian->nilai_kontrak == 0) { ?>
                                                                                                                                                                                                                            <?= "Rp " . number_format($key_rekening_belanja_sub_rincian->nilai_kontrak, 0, ",", ".") . ",-"  ?>
                                                                                                                                                                                                                            <br>
                                                                                                                                                                                                                            <a href="#edit<?= $key_rekening_belanja_sub_rincian->id_anggaran ?>" type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-danger modal-basic">Data Kontrak belum di isi</a>
                                                                                                                                                                                                                        <?php } else if ($key_rekening_belanja_sub_rincian->kontrak == '0') {  ?>
                                                                                                                                                                                                                            -
                                                                                                                                                                                                                        <?php } ?>
                                                                                                                                                                                                                    </td>

                                                                                                                                                                                                                    <!-- VIEW NOMINAL REALISASI BULAN 1-12 -->
                                                                                                                                                                                                                    <?php for ($i = 1; $i <= 12; $i++) {
                                                                                                                                                                                                                        $bulan = 'bulan_' . $i;
                                                                                                                                                                                                                        $nominal_bulan = 'nominal_bulan_' . $i; ?>

                                                                                                                                                                                                                        <td><a href="#edit<?= $key_rekening_belanja_sub_rincian->$bulan ?>" class="mb-1 mt-1 me-1 modal-basic"><?= "Rp " . number_format($key_rekening_belanja_sub_rincian->$nominal_bulan, 0, ",", ".") . ",-"  ?></a></td>
                                                                                                                                                                                                                    <?php }; ?>

                                                                                                                                                                                                                    <td><?= "Rp " . number_format($key_rekening_belanja_sub_rincian->total_realisasi, 0, ",", ".") . ",-"  ?></td>
                                                                                                                                                                                                                    <td><?= "Rp " . number_format($key_rekening_belanja_sub_rincian->sisa_anggaran, 0, ",", ".") . ",-"  ?></td>

                                                                                                                                                                                                                </tr>
                                                                                                                                                                                                        <?php };
                                                                                                                                                                                                        endforeach ?>
                                                                                                                                                                                                    </tbody>
                                                                                                                                                                                                </table>



                                                                                                                                                                                            </div>
                                                                                                                                                                                        </section>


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

<!-- LIST KEGIATAN -->
<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <!-- <h2 class="card-title"></h2> -->
            </header>
            <div class="card-body">

                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>BIDANG</th>
                            <th>PROGRAM</th>
                            <th>KEGIATAN</th>
                            <th>SUB KEGIATAN</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($list_sub_kegiatan as $key_anggaran_detail) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_anggaran_detail->nama_bidang ?></td>
                                <td>
                                    <b><i><?= $key_anggaran_detail->kode_rekening_program ?></i></b>
                                    <br>
                                    <?= $key_anggaran_detail->nama_rekening_program ?>
                                </td>
                                <td>
                                    <b><i><?= $key_anggaran_detail->kode_rekening_kegiatan ?></i></b>
                                    <br><?= $key_anggaran_detail->nama_rekening_kegiatan ?>
                                </td>
                                <td>
                                    <b><i><?= $key_anggaran_detail->kode_rekening_kegiatan_sub ?></i></b>
                                    <br><?= $key_anggaran_detail->nama_rekening_kegiatan_sub ?>
                                </td>
                                <td><a href="<?= base_url('beranda/belanja_detail/') .
                                                    $key_anggaran_detail->id_bidang . '-' .
                                                    $key_anggaran_detail->id_rekening_program . '-' .
                                                    $key_anggaran_detail->id_rekening_kegiatan . '-' .
                                                    $key_anggaran_detail->id_rekening_kegiatan_sub . '-' .
                                                    //$key_anggaran_detail->id_rekening_belanja . '-' .
                                                    $key_anggaran_detail->tahun ?>"><i class="fa-solid fa-magnifying-glass"></i></a></td> <!-- | <a href="#"><i class="fa-solid fa-trash"></i></a> -->
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>



<!-- VIEW DATA REALISASI- BULAN 1-12 -->
<?php for ($i = 1; $i <= 12; $i++) {
    $bulan = 'bulan_' . $i;
    $nominal_bulan = 'nominal_bulan_' . $i;
    // $rincian_bulan = 'rincian_bulan_' . $i; 
?>

    <?php foreach ($rekening_belanja_sub_rincian as $key_belanja) : ?>
        <div id="edit<?= $key_belanja->$bulan ?>" class="modal-block modal-header-color modal-block-primary mfp-hide">
            <form action="#" class="form-horizontal" method="POST">
                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Realisasi</h2>
                    </header>
                    <div class="card-body">
                        <div class="modal-wrapper">
                            <div class="form-group row pb-3">

                                <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nominal</b></label>
                                <div class="col-lg-10">
                                    <p class="form-control-static mb-0"><?= "Rp " . number_format($key_belanja->$nominal_bulan, 0, ",", ".") . ",-"  ?></p>
                                </div>

                                <!-- <label class="col-lg-2 control-label text-lg-end pt-1"><b>Rincian</b></label>
                                <div class="col-lg-10">
                                    <p class="form-control-static mb-0"><?= $key_belanja->$rincian_bulan ?></p>
                                </div> -->

                            </div>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <!-- <button type="submit" class="btn btn-primary">Simpan</button> -->
                                <button type="reset" class="btn btn-default modal-dismiss">Tutup</button>
                            </div>
                        </div>
                    </footer>
                </section>
            </form>
        </div>
    <?php endforeach ?>
<?php }; ?>



<!-- VIEW DATA KONTRAK -->
<?php foreach ($rekening_belanja_sub_rincian as $key) : ?>
    <div id="edit<?= $key->id_anggaran ?>" class="modal-block modal-header-color modal-block-primary mfp-hide">
        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Data Kontrak</h2>
                </header>
                <div class="card-body">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="input_nilai_kontrak"><b>Nilai Kontrak</b></label>
                            <input type="text" name="input_nilai_kontrak" class="form-control" id="input_nilai_kontrak" title="Mohon isi nominal anggaran" value="<?= "Rp " . number_format($key->nilai_kontrak, 0, ",", ".") . ",-"  ?>" placeholder="0" readonly="readonly">
                        </div>
                        <div class="form-group">
                            <label for="input_spk_nomor"><b>Nomor SPK</b></label>
                            <input type="text" name="input_spk_nomor" class="form-control" id="input_spk_nomor" value="<?= $key->spk_nomor ?>" readonly="readonly">
                        </div>
                        <div class="form-group">
                            <label for="input_spk_tanggal"><b>Tanggal SPK</b></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input type="text" name="input_spk_tanggal" class="form-control" id="input_spk_tanggal" placeholder="__/__/____"
                                    value="<?php $var = $key->spk_tanggal;
                                            $date = str_replace('/', '-', $var);
                                            echo date('d F Y', strtotime($date));
                                            ?>"
                                    readonly="readonly">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="input_spmk_nomor"><b>Nomor SPMK</b></label>
                            <input type="text" name="input_spmk_nomor" class="form-control" id="input_spmk_nomor" value="<?= $key->spmk_nomor ?>" readonly="readonly">
                        </div>
                        <div class="form-group">
                            <label for="input_spmk_tanggal"><b>Tanggal SPMK</b></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input type="text" name="input_spmk_tanggal" class="form-control" id="input_spmk_tanggal" placeholder="__/__/____"
                                    value="<?php $var = $key->spmk_tanggal;
                                            $date = str_replace('/', '-', $var);
                                            echo date('d F Y', strtotime($date));
                                            ?>"
                                    readonly="readonly">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="input_spmk_tanggal_akhir"><b>Tanggal Akhir SPMK</b></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input type="text" name="input_spmk_tanggal_akhir" class="form-control" id="input_spmk_tanggal_akhir" placeholder="__/__/____"
                                    value="<?php $var = $key->spmk_tanggal_akhir;
                                            $date = str_replace('/', '-', $var);
                                            echo date('d F Y', strtotime($date));
                                            ?>"
                                    readonly="readonly">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="input_waktu_pengerjaan"><b>Waktu Pengerjaan</b></label>
                            <div class="input-group">
                                <input type="number" type="number" name="input_waktu_pengerjaan" class="form-control" id="input_waktu_pengerjaan" min="0" value="<?= $key->waktu_pengerjaan ?>" placeholder="0" readonly="readonly">
                                <span class="input-group-text">Hari</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="input_cv_nama"><b>Nama CV</b></label>
                            <input type="text" name="input_cv_nama" class="form-control" id="input_cv_nama" value="<?= $key->cv_nama ?>" readonly="readonly">
                        </div>
                        <div class="form-group">
                            <label for="input_cv_alamat"><b>Alamat CV</b></label>
                            <textarea name="input_cv_alamat" class="form-control" rows="3" id="input_cv_alamat" data-plugin-textarea-autosize readonly="readonly"><?= $key->cv_alamat ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="input_bast_nomor"><b>Nomor BAST</b></label>
                            <input type="text" name="input_bast_nomor" class="form-control" id="input_bast_nomor" value="<?= $key->bast_nomor ?>" readonly="readonly">
                            <span class="help-block"><code>CATATAN : Khusus untuk <b>FISIK</b> memakai data <b>BAST/P1</b></code></span>
                        </div>

                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <!-- <button type="submit" class="btn btn-primary" name="proses_submit">SIMPAN</button> -->
                            <button type="reset" class="btn btn-default modal-dismiss">Tutup</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>