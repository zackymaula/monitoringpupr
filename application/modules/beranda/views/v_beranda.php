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
<?php
$array_total_realisasi_per_bulan = [];

foreach ($total_realisasi_per_bulan as $key_realisasi_per_bulan) :
    $array_total_realisasi_per_bulan[] = [$key_realisasi_per_bulan->bulan, (int)$key_realisasi_per_bulan->total_realisasi_per_bulan];
endforeach;

echo json_encode($array_total_realisasi_per_bulan, JSON_PRETTY_PRINT);
$json_array_total_realisasi_per_bulan = json_encode($array_total_realisasi_per_bulan, JSON_PRETTY_PRINT);
?>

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
                                    <!-- <strong>
                                        <select class="form-control" id="salesSelector">
                                            <option value="Porto Admin" selected>Porto Admin</option>
                                            <option value="Porto Drupal">Porto Drupal</option>
                                            <option value="Porto Wordpress">Porto Wordpress</option>
                                        </select>
                                    </strong> -->
                                </h2>
                                <div id="salesSelectorItems" class="chart-data-selector-items mt-3">
                                    <!-- Flot: Sales Porto Admin -->
                                    <div class="chart chart-sm" data-sales-rel="Porto Admin" id="flotDashSales1" class="chart-active" style="height: 203px;"></div>
                                    <script>
                                        var flotDashSales1Data = [{
                                            data: <?php echo $json_array_total_realisasi_per_bulan; ?>,
                                            // [
                                            //     ["Jan", 140],
                                            //     ["Feb", 240],
                                            //     ["Mar", 190],
                                            //     ["Apr", 140],
                                            //     ["May", 180],
                                            //     ["Jun", 320],
                                            //     ["Jul", 270],
                                            //     ["Aug", 180]
                                            // ],
                                            color: "#734ba9"
                                        }];

                                        // See: js/examples/examples.dashboard.js for more settings.
                                    </script>

                                    <!-- Flot: Sales Porto Drupal -->
                                    <!-- <div class="chart chart-sm" data-sales-rel="Porto Drupal" id="flotDashSales2" class="chart-hidden"></div> -->
                                    <script>
                                        // var flotDashSales2Data = [{
                                        //     data: [
                                        //         ["Jan", 240],
                                        //         ["Feb", 240],
                                        //         ["Mar", 290],
                                        //         ["Apr", 540],
                                        //         ["May", 480],
                                        //         ["Jun", 220],
                                        //         ["Jul", 170],
                                        //         ["Aug", 190]
                                        //     ],
                                        //     color: "#2baab1"
                                        // }];

                                        // See: js/examples/examples.dashboard.js for more settings.
                                    </script>

                                    <!-- Flot: Sales Porto Wordpress -->
                                    <!-- <div class="chart chart-sm" data-sales-rel="Porto Wordpress" id="flotDashSales3" class="chart-hidden"></div> -->
                                    <script>
                                        // var flotDashSales3Data = [{
                                        //     data: [
                                        //         ["Jan", 840],
                                        //         ["Feb", 740],
                                        //         ["Mar", 690],
                                        //         ["Apr", 940],
                                        //         ["May", 1180],
                                        //         ["Jun", 820],
                                        //         ["Jul", 570],
                                        //         ["Aug", 780]
                                        //     ],
                                        //     color: "#734ba9"
                                        // }];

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
        <h4 class="font-weight-bold text-dark">BELANJA</h4>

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
                                    <td style="width:40%">
                                        <b><?= $key_bidang->nama_bidang ?></b>
                                        <p><span class="badge badge-success">BIDANG</span><i></i></p>
                                    </td>
                                    <td style="width:20%">
                                        <b><?= "Rp " . number_format($key_bidang->total_anggaran_bidang, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Anggaran</i></p>
                                    </td>
                                    <td style="width:20%">
                                        <b><?= "Rp " . number_format($key_bidang->total_realisasi_anggaran_bidang, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Realisasi</i></p>
                                    </td>
                                    <td style="width:20%">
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
                                                                    <td style="width:40%">
                                                                        <b><?= $key_rekening_program->nama_rekening_program ?></b>
                                                                        <p><span class="badge badge-success">PROGRAM</span><i> Kode : <?= $key_rekening_program->kode_rekening_program ?></i></p>
                                                                    </td>
                                                                    <td style="width:20%">
                                                                        <b><?= "Rp " . number_format($key_rekening_program->total_rekening_program, 0, ",", ".") . ",-"  ?></b>
                                                                        <p><i>Anggaran</i></p>
                                                                    </td>
                                                                    <td style="width:20%">
                                                                        <b><?= "Rp " . number_format($key_rekening_program->total_realisasi_rekening_program, 0, ",", ".") . ",-"  ?></b>
                                                                        <p><i>Realisasi</i></p>
                                                                    </td>
                                                                    <td style="width:20%">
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
                                                                            if ($key_rekening_program->id_rekening_program == $key_rekening_kegiatan->id_rekening_program) { ?>

                                                                                <section class="toggle">
                                                                                    <label><?= $key_rekening_kegiatan->kode_rekening_kegiatan ?> - <?= $key_rekening_kegiatan->nama_rekening_kegiatan ?></label>
                                                                                    <div class="toggle-content">

                                                                                        <!-- CONTENT -->

                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td style="width:40%">
                                                                                                        <b><?= $key_rekening_kegiatan->nama_rekening_kegiatan ?></b>
                                                                                                        <p><span class="badge badge-success">KEGIATAN</span><i> Kode : <?= $key_rekening_kegiatan->kode_rekening_kegiatan ?></i></p>
                                                                                                    </td>
                                                                                                    <td style="width:20%">
                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan->total_rekening_kegiatan, 0, ",", ".") . ",-"  ?></b>
                                                                                                        <p><i>Anggaran</i></p>
                                                                                                    </td>
                                                                                                    <td style="width:20%">
                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan->total_realisasi_rekening_kegiatan, 0, ",", ".") . ",-"  ?></b>
                                                                                                        <p><i>Realisasi</i></p>
                                                                                                    </td>
                                                                                                    <td style="width:20%">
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
                                                                                                            if ($key_rekening_kegiatan->id_rekening_kegiatan == $key_rekening_kegiatan_sub->id_rekening_kegiatan) { ?>

                                                                                                                <section class="toggle">
                                                                                                                    <label><?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?> - <?= $key_rekening_kegiatan_sub->nama_rekening_kegiatan_sub ?></label>
                                                                                                                    <div class="toggle-content">

                                                                                                                        <!-- CONTENT -->

                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                            <tbody>
                                                                                                                                <tr>
                                                                                                                                    <td style="width:40%">
                                                                                                                                        <b><?= $key_rekening_kegiatan_sub->nama_rekening_kegiatan_sub ?></b>
                                                                                                                                        <p><span class="badge badge-success">SUB KEGIATAN</span><i> Kode : <?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?></i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:20%">
                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan_sub->total_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:20%">
                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_kegiatan_sub->total_realisasi_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                    </td>
                                                                                                                                    <td style="width:20%">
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
                                                                                                                                            if ($key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja->id_rekening_kegiatan_sub) {
                                                                                                                                        ?>

                                                                                                                                                <section class="toggle">
                                                                                                                                                    <label><?= $key_rekening_belanja->kode_rekening_belanja ?> - <?= $key_rekening_belanja->nama_rekening_belanja ?></label>
                                                                                                                                                    <div class="toggle-content">

                                                                                                                                                        <!-- CONTENT -->

                                                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                                                            <tbody>
                                                                                                                                                                <tr>
                                                                                                                                                                    <td style="width:40%">
                                                                                                                                                                        <b><?= $key_rekening_belanja->nama_rekening_belanja ?></b>
                                                                                                                                                                        <p><span class="badge badge-success">BELANJA</span><i> Kode : <?= $key_rekening_belanja->kode_rekening_belanja ?></i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja->total_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja->total_realisasi_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                                                    </td>
                                                                                                                                                                    <td style="width:20%">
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
                                                                                                                                                                                $key_rekening_belanja->id_rekening_belanja == $key_rekening_belanja_sub->id_rekening_belanja
                                                                                                                                                                                && $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub == $key_rekening_belanja_sub->id_rekening_kegiatan_sub
                                                                                                                                                                            ) { ?>

                                                                                                                                                                                <section class="toggle">
                                                                                                                                                                                    <label><?= $key_rekening_belanja_sub->nama_rekening_belanja_sub ?></label>
                                                                                                                                                                                    <div class="toggle-content">

                                                                                                                                                                                        <!-- CONTENT -->

                                                                                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                                                                                            <tbody>
                                                                                                                                                                                                <tr>
                                                                                                                                                                                                    <td style="width:40%">
                                                                                                                                                                                                        <b><?= $key_rekening_belanja_sub->nama_rekening_belanja_sub ?></b>
                                                                                                                                                                                                        <p><span class="badge badge-success">SUB BELANJA</span></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub->total_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub->total_realisasi_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td style="width:20%">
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
                                                                                                                                                                                                                    <label><?= $key_rekening_belanja_sub_rincian->nama_rekening_belanja_sub_rincian ?></label>
                                                                                                                                                                                                                    <div class="toggle-content">

                                                                                                                                                                                                                        <!-- CONTENT -->

                                                                                                                                                                                                                        <table class="table table-responsive-md table-striped mb-0">
                                                                                                                                                                                                                            <tbody>
                                                                                                                                                                                                                                <tr>
                                                                                                                                                                                                                                    <td style="width:40%">
                                                                                                                                                                                                                                        <b><?= $key_rekening_belanja_sub_rincian->nama_rekening_belanja_sub_rincian ?></b>
                                                                                                                                                                                                                                        <p><span class="badge badge-success">SUB BELANJA RINCIAN</span><i> Spesifikasi : <?= $key_rekening_belanja_sub_rincian->spesifikasi ?></i></p>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub_rincian->nominal_anggaran, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                                                        <p><i>Anggaran</i></p>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                                                        <b><?= "Rp " . number_format($key_rekening_belanja_sub_rincian->total_realisasi, 0, ",", ".") . ",-"  ?></b>
                                                                                                                                                                                                                                        <p><i>Realisasi</i></p>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td style="width:20%">
                                                                                                                                                                                                                                        <div class="progress progress-xl m-2">
                                                                                                                                                                                                                                            <?php
                                                                                                                                                                                                                                            $persentase_realisasi_belanja_sub_rincian = $key_rekening_belanja_sub_rincian->total_realisasi * 100 / $key_rekening_belanja_sub_rincian->nominal_anggaran;
                                                                                                                                                                                                                                            ?>
                                                                                                                                                                                                                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                                                                                                                                                                                                                style="width: <?= number_format($persentase_realisasi_belanja_sub_rincian, 0, ',', '')  ?>%;">
                                                                                                                                                                                                                                                <?= number_format($persentase_realisasi_belanja_sub_rincian, 2, ",", "") . "%"  ?>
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