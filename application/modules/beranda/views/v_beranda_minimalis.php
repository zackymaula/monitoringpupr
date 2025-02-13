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

<hr>
<hr>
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
                                                                                                                                                                                        <a href="<?= base_url('beranda/belanja_detail/') .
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