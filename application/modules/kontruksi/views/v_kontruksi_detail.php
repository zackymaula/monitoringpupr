<div class="row">
    <div class="col-lg-12">

        <?= $this->session->flashdata('pesan'); ?>

        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">DETAIL PROGRES KONTRUKSI</h2>
                </header>
                <div class="card-body">

                    <?php foreach ($list_data_kontruksi_paket_detail as $key_data_kontruksi_paket_detail) : ?>

                        <div class="form-group row pb-12">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nama Paket</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->nama_paket ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Bidang</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->nama_bidang ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Metode Pemilihan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->metode_pemilihan ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nama Kontraktor</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->cv_kontraktor ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nama Konsultan Pengawas</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->cv_pengawas ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nilai Kontran</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= "Rp " . number_format($key_data_kontruksi_paket_detail->nilai_kontrak_kontruksi, 0, ",", ".") . ",-"  ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Waktu Pengerjaan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->jangka_waktu ?> Hari</p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Tanggal SPMK</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->tanggal_spmk_mulai ?> - <?= $key_data_kontruksi_paket_detail->tanggal_spmk_selesai ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Tahun</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->tahun_kontruksi ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Status Progres</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?php if ($key_data_kontruksi_paket_detail->status_progres == 'Selesai') { ?>
                                        <span class="badge badge-success"><?= $key_data_kontruksi_paket_detail->status_progres ?></span>
                                    <?php } else { ?>
                                        <span class="badge badge-danger"><?= $key_data_kontruksi_paket_detail->status_progres ?></span>
                                    <?php } ?>
                                </p>
                            </div>
                        </div>

                    <?php
                        break;
                    endforeach;
                    ?>
                </div>
            </section>
        </form>
    </div>
</div>


<div class="row">
    <div class="col-lg-12">
        <section class="card card-primary mb-12">
            <header class="card-header">
                <h2 class="card-title">PROGRES MINGGUAN</h2>
            </header>
            <div class="card-body">
                <div class="toggle toggle-primary" data-plugin-toggle>

                    <!-- ISIAN -->

                    <?php foreach ($list_data_kontruksi_progres_per_kontruksi as $key_data_kontruksi_progres_per_kontruksi) : ?>

                        <section class="toggle">
                            <label>MINGGU KE <?= $key_data_kontruksi_progres_per_kontruksi->minggu_ke ?></label>
                            <div class="toggle-content">

                                <div class="row">
                                    <div class="col-lg-6">
                                        <section class="card">
                                            <div class="card-body">
                                                <table class="table table-responsive-md table-sm mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width:40%"><b>Periode</b></td>
                                                            <td style="width:60%"><?= $key_data_kontruksi_progres_per_kontruksi->periode_start ?> - <?= $key_data_kontruksi_progres_per_kontruksi->periode_stop ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Rencana Pekerjaan</b></td>
                                                            <td><?= $key_data_kontruksi_progres_per_kontruksi->rencana_pekerjaan ?> %</td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Realisasi Pekerjaan</b></td>
                                                            <td><?= $key_data_kontruksi_progres_per_kontruksi->realisasi_pekerjaan ?> %</td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Deviasi</b></td>
                                                            <td><?= $key_data_kontruksi_progres_per_kontruksi->rencana_pekerjaan - $key_data_kontruksi_progres_per_kontruksi->realisasi_pekerjaan ?> %</td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Kendala dan tindakan yang dilakukan</b></td>
                                                            <td><?= $key_data_kontruksi_progres_per_kontruksi->kendala_dan_tindakan ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Laporan</b></td>
                                                            <td><a href="<?= base_url('assets/kontruksi_laporan/') . $key_data_kontruksi_progres_per_kontruksi->file_laporan ?>" target="_blank">
                                                                    <img src="<?= base_url('assets/img/') ?>icon-pdf.png" height="35" />
                                                                    <?= $key_data_kontruksi_progres_per_kontruksi->file_laporan ?>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </section>
                                    </div>

                                    <div class="col-lg-6">
                                        <section class="card">
                                            <div class="card-body">

                                                <b>DOKUMENTASI</b>
                                                <div class="popup-gallery row">

                                                    <?php
                                                    $no = 0;
                                                    foreach ($list_data_kontruksi_dokumentasi as $key_data_kontruksi_dokumentasi) :
                                                        if ($key_data_kontruksi_dokumentasi->id_kontruksi_progres == $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres) {

                                                            $no++; ?>

                                                            <a class="col-xs-4 col-auto mb-1 me-1" href="<?= base_url('assets/kontruksi_foto/') . $key_data_kontruksi_dokumentasi->nama_file ?>" title="Gambar <?= $no ?>">
                                                                <div class="img-fluid">
                                                                    <img src="<?= base_url('assets/kontruksi_foto/') . $key_data_kontruksi_dokumentasi->nama_file ?>" width="105">
                                                                </div>
                                                            </a>

                                                    <?php };
                                                    endforeach; ?>

                                                    <button type="button" class="mb-1 mt-1 me-1 btn btn-sm btn-default">+ Tambah Dokumentasi</button>

                                                </div>

                                            </div>
                                        </section>
                                    </div>
                                </div>

                            </div>
                        </section>

                    <?php endforeach; ?>

                    <hr>

                    <?php if ($key_data_kontruksi_paket_detail->status_progres == 'Selesai') { ?>
                        <button type="button" class="mb-1 mt-1 me-1 btn btn-sm btn-success">Rubah status pekerjaan ke BELUM SELESAI</button>
                    <?php } else { ?>
                        <button type="button" class="mb-1 mt-1 me-1 btn btn-sm btn-warning">Tambah Progres Mingguan</button>
                        <br>
                        <button type="button" class="mb-1 mt-1 me-1 btn btn-sm btn-success">Rubah status pekerjaan ke SELESAI</button>
                    <?php } ?>

                </div>
        </section>
    </div>
</div>