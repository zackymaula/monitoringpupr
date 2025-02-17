<div class="row">
    <div class="col-lg-12">

        <?= $this->session->flashdata('pesan'); ?>

        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">DETAIL</h2>
                </header>
                <div class="card-body">

                    <?php foreach ($list_belanja as $key_belanja) : ?>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Tahun</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->tahun ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Bidang</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->nama_bidang ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>PPTK</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->nip . '<br>' . $key_belanja->nama ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Program</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->kode_rekening_program . '<br>' . $key_belanja->nama_rekening_program ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Kegiatan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->kode_rekening_kegiatan . '<br>' . $key_belanja->nama_rekening_kegiatan ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Sub Kegiatan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->kode_rekening_kegiatan_sub . '<br>' . $key_belanja->nama_rekening_kegiatan_sub ?></p>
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
                <h2 class="card-title">BELANJA</h2>
            </header>
            <div class="card-body">
                <div class="toggle toggle-primary" data-plugin-toggle>

                    <!-- VIEW TOTAL ANGGARAN -->
                    <?php foreach ($total_anggaran_sub_kegiatan as $key_total_anggaran_sub_kegiatan) : ?>
                        <table class="table table-responsive-md table-striped mb-0">
                            <tbody>
                                <tr>
                                    <td style="width:25%">
                                        <b><?= "Rp " . number_format($key_total_anggaran_sub_kegiatan->total_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Anggaran</i></p>
                                    </td>
                                    <td style="width:25%">
                                        <b><?= "Rp " . number_format($key_total_anggaran_sub_kegiatan->total_realisasi_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Realisasi</i></p>
                                    </td>
                                    <td style="width:25%">
                                        <b><?= "Rp " . number_format($key_total_anggaran_sub_kegiatan->total_sisa_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></b>
                                        <p><i>Sisa</i></p>
                                    </td>
                                    <td style="width:25%">
                                        <div class="progress progress-xl m-2">
                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                style="width: <?= number_format($key_total_anggaran_sub_kegiatan->persentase_realisasi_rekening_kegiatan_sub, 0, ',', '')  ?>%;">
                                                <?= number_format($key_total_anggaran_sub_kegiatan->persentase_realisasi_rekening_kegiatan_sub, 2, ",", "") . "%"  ?>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    <?php endforeach; ?>

                    <!-- VIEW LIST BELANJA -->
                    <?php foreach ($list_belanja as $key_belanja) : ?>

                        <section class="toggle">
                            <label><?= $key_belanja->kode_rekening_belanja . ' - ' . $key_belanja->nama_rekening_belanja ?></label>
                            <div class="toggle-content">

                                <!-- CONTENT -->
                                <table class="table table-responsive-md table-striped mb-0">
                                    <tbody>
                                        <tr>
                                            <td style="width:25%">
                                                <b><?= "Rp " . number_format($key_belanja->total_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                <p><i>Anggaran</i></p>
                                            </td>
                                            <td style="width:25%">
                                                <b><?= "Rp " . number_format($key_belanja->total_realisasi_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                <p><i>Realisasi</i></p>
                                            </td>
                                            <td style="width:25%">
                                                <b><?= "Rp " . number_format($key_belanja->total_sisa_rekening_belanja, 0, ",", ".") . ",-"  ?></b>
                                                <p><i>Sisa</i></p>
                                            </td>
                                            <td style="width:25%">
                                                <div class="progress progress-xl m-2">
                                                    <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: <?= number_format($key_belanja->persentase_realisasi_rekening_belanja, 0, ',', '')  ?>%;">
                                                        <?= number_format($key_belanja->persentase_realisasi_rekening_belanja, 2, ",", "") . "%"  ?>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- BELANJA SUB -->
                                <section class="card">
                                    <div class="card-body">

                                        <div class="col-lg-12">
                                            <div class="toggle toggle-quaternary">

                                                <?php foreach ($list_belanja_sub as $key_belanja_sub) :
                                                    if ($key_belanja->id_rekening_belanja == $key_belanja_sub->id_rekening_belanja) {
                                                ?>

                                                        <section class="toggle">
                                                            <label><?= $key_belanja_sub->nama_rekening_belanja_sub ?></label>
                                                            <div class="toggle-content">

                                                                <!-- CONTENT -->
                                                                <table class="table table-responsive-md table-striped mb-0">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width:25%">
                                                                                <b><?= "Rp " . number_format($key_belanja_sub->total_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                <p><i>Anggaran</i></p>
                                                                            </td>
                                                                            <td style="width:25%">
                                                                                <b><?= "Rp " . number_format($key_belanja_sub->total_realisasi_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                <p><i>Realisasi</i></p>
                                                                            </td>
                                                                            <td style="width:25%">
                                                                                <b><?= "Rp " . number_format($key_belanja_sub->total_sisa_rekening_belanja_sub, 0, ",", ".") . ",-"  ?></b>
                                                                                <p><i>Sisa</i></p>
                                                                            </td>
                                                                            <td style="width:25%">
                                                                                <div class="progress progress-xl m-2">
                                                                                    <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"
                                                                                        style="width: <?= number_format($key_belanja_sub->persentase_realisasi_rekening_belanja_sub, 0, ',', '')  ?>%;">
                                                                                        <?= number_format($key_belanja_sub->persentase_realisasi_rekening_belanja_sub, 2, ",", "") . "%"  ?>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>

                                                                <!-- TABLE -->
                                                                <section class="card">
                                                                    <div class="card-body">

                                                                        <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th rowspan="2" style="text-align: center;">No</th>
                                                                                    <!-- <th rowspan="2" style="text-align: center;">NAMA</th> -->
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
                                                                                foreach ($list_belanja_sub_rincian as $key_belanja_rincian) :
                                                                                    if (
                                                                                        $key_belanja->id_rekening_belanja == $key_belanja_rincian->id_rekening_belanja
                                                                                        && $key_belanja_sub->id_rekening_belanja_sub == $key_belanja_rincian->id_rekening_belanja_sub
                                                                                    ) {
                                                                                        $no++; ?>
                                                                                        <tr>
                                                                                            <td><?= $no ?></td>
                                                                                            <td><b><?= $key_belanja_rincian->nama_rekening_belanja_sub_rincian ?></b><br>
                                                                                                <i>Spesifikasi : <?= $key_belanja_rincian->spesifikasi ?> </i>
                                                                                            </td>
                                                                                            <td><?= "Rp " . number_format($key_belanja_rincian->nominal_anggaran, 0, ",", ".") . ",-"  ?></td>

                                                                                            <!-- VIEW DATA KONTRAK -->
                                                                                            <td>
                                                                                                <?php
                                                                                                if ($key_belanja_rincian->kontrak == '1' && $key_belanja_rincian->nilai_kontrak != 0) { ?>
                                                                                                    <?= "Rp " . number_format($key_belanja_rincian->nilai_kontrak, 0, ",", ".") . ",-"  ?>
                                                                                                    <br>
                                                                                                    <a href="#edit<?= $key_belanja_rincian->id_anggaran ?>" type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-primary modal-basic">Detail</a>
                                                                                                <?php } else if ($key_belanja_rincian->kontrak == '1' && $key_belanja_rincian->nilai_kontrak == 0) { ?>
                                                                                                    <?= "Rp " . number_format($key_belanja_rincian->nilai_kontrak, 0, ",", ".") . ",-"  ?>
                                                                                                    <br>
                                                                                                    <a href="#edit<?= $key_belanja_rincian->id_anggaran ?>" type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-danger modal-basic">Data Kontrak belum di isi</a>
                                                                                                <?php } else if ($key_belanja_rincian->kontrak == '0') {  ?>
                                                                                                    -
                                                                                                <?php } ?>
                                                                                            </td>

                                                                                            <!-- VIEW NOMINAL REALISASI BULAN 1-12 -->
                                                                                            <?php for ($i = 1; $i <= 12; $i++) {
                                                                                                $bulan = 'bulan_' . $i;
                                                                                                $nominal_bulan = 'nominal_bulan_' . $i; ?>

                                                                                                <td>
                                                                                                    <?php if ($key_belanja_rincian->kontrak == '1' && $key_belanja_rincian->nilai_kontrak == 0) { ?>
                                                                                                        <?= "Rp " . number_format($key_belanja_rincian->$nominal_bulan, 0, ",", ".") . ",-"  ?>
                                                                                                    <?php } else if ($key_belanja_rincian->kontrak == '1' && $key_belanja_rincian->nilai_kontrak != 0) { ?>
                                                                                                        <a href="#edit<?= $key_belanja_rincian->$bulan ?>" class="mb-1 mt-1 me-1 modal-basic">
                                                                                                            <?= "Rp " . number_format($key_belanja_rincian->$nominal_bulan, 0, ",", ".") . ",-"  ?>
                                                                                                        </a>
                                                                                                    <?php } else if ($key_belanja_rincian->kontrak == '0') { ?>
                                                                                                        <a href="#edit<?= $key_belanja_rincian->$bulan ?>" class="mb-1 mt-1 me-1 modal-basic">
                                                                                                            <?= "Rp " . number_format($key_belanja_rincian->$nominal_bulan, 0, ",", ".") . ",-"  ?>
                                                                                                        </a>
                                                                                                    <?php } ?>
                                                                                                </td>

                                                                                            <?php }; ?>

                                                                                            <td><?= "Rp " . number_format($key_belanja_rincian->total_realisasi, 0, ",", ".") . ",-"  ?></td>
                                                                                            <td><?= "Rp " . number_format($key_belanja_rincian->sisa_anggaran, 0, ",", ".") . ",-"  ?></td>

                                                                                        </tr>
                                                                                <?php };
                                                                                endforeach ?>
                                                                            </tbody>
                                                                        </table>

                                                                    </div>
                                                                </section>

                                                            </div>
                                                        </section>

                                                <?php };
                                                endforeach; ?>

                                            </div>
                                        </div>
                                    </div>
                                </section>

                            </div>

                        </section>

                    <?php endforeach; ?>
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

    <?php foreach ($list_belanja_sub_rincian as $key_belanja) : ?>
        <div id="edit<?= $key_belanja->$bulan ?>" class="modal-block modal-header-color modal-block-primary mfp-hide">
            <form action="<?= base_url('realisasi/edit_realisasi_belanja_rincian/' .
                                $key_belanja->$bulan . '/' .
                                $key_belanja->id_bidang . '-' .
                                $key_belanja->id_rekening_program . '-' .
                                $key_belanja->id_rekening_kegiatan . '-' .
                                $key_belanja->id_rekening_kegiatan_sub . '-' .
                                $key_belanja->tahun) ?>"
                class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
                <section class="card">
                    <header class="card-header">
                        <h2 class="card-title">Realisasi</h2>
                    </header>
                    <div class="card-body">
                        <div class="modal-wrapper">
                            <div class="form-group row pb-3">

                                <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nominal</b></label>
                                <div class="col-lg-10">
                                    <input type="number" name="nominal_realisasi" class="form-control" min="0" value="<?= $key_belanja->$nominal_bulan ?>" required>
                                </div>

                            </div>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary">Simpan</button>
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
<?php foreach ($list_belanja_sub_rincian as $key) : ?>
    <div id="edit<?= $key->id_anggaran ?>" class="modal-block modal-header-color modal-block-primary mfp-hide">
        <form id="form" action="<?= base_url('realisasi/edit_data_kontrak/' .
                                    $key->id_kontrak . '/' .
                                    $key->id_bidang . '-' .
                                    $key->id_rekening_program . '-' .
                                    $key->id_rekening_kegiatan . '-' .
                                    $key->id_rekening_kegiatan_sub . '-' .
                                    $key->tahun) ?>"
            class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Data Kontrak</h2>
                </header>
                <div class="card-body">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="input_nilai_kontrak"><b>Nilai Kontrak</b></label>
                            <input type="number" name="input_nilai_kontrak" class="form-control" id="input_nilai_kontrak" min="0" max="<?= $key->nominal_anggaran ?>" title="Mohon isi nominal anggaran" value="<?= $key->nilai_kontrak ?>" placeholder="0" required>
                        </div>
                        <div class="form-group">
                            <label for="input_spk_nomor"><b>Nomor SPK</b></label>
                            <input type="text" name="input_spk_nomor" class="form-control" id="input_spk_nomor" value="<?= $key->spk_nomor ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="input_spk_tanggal"><b>Tanggal SPK</b></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input name="input_spk_tanggal" class="form-control" id="input_spk_tanggal" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" value="<?= $key->spk_tanggal ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="input_spmk_nomor"><b>Nomor SPMK</b></label>
                            <input type="text" name="input_spmk_nomor" class="form-control" id="input_spmk_nomor" value="<?= $key->spmk_nomor ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="input_spmk_tanggal"><b>Tanggal SPMK</b></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input name="input_spmk_tanggal" class="form-control" id="input_spmk_tanggal" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" value="<?= $key->spmk_tanggal ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="input_spmk_tanggal_akhir"><b>Tanggal Akhir SPMK</b></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input name="input_spmk_tanggal_akhir" class="form-control" id="input_spmk_tanggal_akhir" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" value="<?= $key->spmk_tanggal_akhir ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="input_waktu_pengerjaan"><b>Waktu Pengerjaan</b></label>
                            <div class="input-group">
                                <input type="number" name="input_waktu_pengerjaan" class="form-control" id="input_waktu_pengerjaan" min="0" value="<?= $key->waktu_pengerjaan ?>" placeholder="0" required>
                                <span class="input-group-text">Hari</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="input_cv_nama"><b>Nama CV</b></label>
                            <input type="text" name="input_cv_nama" class="form-control" id="input_cv_nama" value="<?= $key->cv_nama ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="input_cv_alamat"><b>Alamat CV</b></label>
                            <textarea name="input_cv_alamat" class="form-control" rows="3" id="input_cv_alamat" data-plugin-textarea-autosize required><?= $key->cv_alamat ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="input_bast_nomor"><b>Nomor BAST</b></label>
                            <input type="text" name="input_bast_nomor" class="form-control" id="input_bast_nomor" value="<?= $key->bast_nomor ?>">
                            <span class="help-block"><code>CATATAN : Khusus untuk <b>FISIK</b> masukkan <b>BAST/P1</b></code></span>
                        </div>

                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-primary" name="proses_submit">SIMPAN</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Tutup</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>