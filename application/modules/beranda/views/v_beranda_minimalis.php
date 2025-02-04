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


<?php endforeach ?>