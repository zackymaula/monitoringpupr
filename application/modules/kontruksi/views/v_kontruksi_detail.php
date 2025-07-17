<?php
//load session dari login / tabel pengguna
if (!$this->session->userdata('user')) {
    redirect('login');
} else {
    $user = $this->session->userdata('user');
    extract($user);
}
?>

<style>
    /* body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
        } */
    .gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        max-width: 800px;
    }

    .gallery-item {
        position: relative;
    }

    .gallery-item img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
    }

    .delete-btn {
        position: absolute;
        top: 5px;
        right: 5px;
        background-color: red;
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .lightbox {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
    }

    .lightbox img {
        max-width: 90%;
        max-height: 90%;
        border-radius: 8px;
    }

    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 30px;
        color: white;
        cursor: pointer;
    }
</style>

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

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nilai Kontrak</b></label>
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
                                                            <td><?= $key_data_kontruksi_progres_per_kontruksi->realisasi_pekerjaan - $key_data_kontruksi_progres_per_kontruksi->rencana_pekerjaan ?> %</td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Kendala</b></td>
                                                            <td><?= $key_data_kontruksi_progres_per_kontruksi->kendala ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Tindak Lanjut</b></td>
                                                            <td><?= $key_data_kontruksi_progres_per_kontruksi->tindak_lanjut ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Laporan</b></td>
                                                            <td>
                                                                <?php if ($key_data_kontruksi_progres_per_kontruksi->file_laporan != '') { ?>
                                                                    <a href="<?= base_url('assets/kontruksi_laporan/') . $key_data_kontruksi_progres_per_kontruksi->file_laporan ?>" target="_blank">
                                                                        <img src="<?= base_url('assets/img/') ?>icon-pdf.png" height="35" />
                                                                        <?= $key_data_kontruksi_progres_per_kontruksi->file_laporan ?>
                                                                    </a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>

                                                        <?php if ($hak_akses == '1' or $hak_akses == '3') { ?>
                                                            <tr>
                                                                <td>
                                                                    <a href="#editProgres<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-sm btn-default">Edit</a>
                                                                    <a href="#hapusProgres<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-sm btn-default">Hapus</a>
                                                                </td>
                                                                <td></td>
                                                            </tr>
                                                        <?php } ?>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </section>
                                    </div>

                                    <div class="col-lg-6">
                                        <section class="card">
                                            <div class="card-body">

                                                <b>DOKUMENTASI</b>

                                                <div class="gallery" id="gallery">
                                                    <?php
                                                    $no = 0;
                                                    foreach ($list_data_kontruksi_dokumentasi as $key_data_kontruksi_dokumentasi) :
                                                        if ($key_data_kontruksi_dokumentasi->id_kontruksi_progres == $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres) {

                                                            $no++; ?>

                                                            <div class="gallery-item">
                                                                <img src="<?= base_url('assets/kontruksi_foto/') . $key_data_kontruksi_dokumentasi->nama_file ?>" alt="Gambar <?= $no ?>" onclick="openLightbox(this.src)">

                                                                <?php if ($hak_akses == '1' or $hak_akses == '3') { ?>
                                                                    <a href="<?= base_url('kontruksi/kontruksi_detail/delete_gambar_progres_mingguan/') .
                                                                                    $key_data_kontruksi_paket_detail->id_kontruksi_paket . '-' .
                                                                                    $key_data_kontruksi_dokumentasi->id_kontruksi_dokumentasi . '-' .
                                                                                    $key_data_kontruksi_dokumentasi->nama_file ?>" class="delete-btn" onclick="return confirm('Yakin untuk menghapus gambar?');">×</a>
                                                                <?php } ?>
                                                            </div>

                                                    <?php };
                                                    endforeach; ?>

                                                </div>

                                                <?php if ($hak_akses == '1' or $hak_akses == '3') { ?>
                                                    <a href="#uploadGambar<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-sm btn-default">+ Upload Gambar</a>
                                                <?php } ?>


                                            </div>
                                        </section>
                                    </div>
                                </div>

                            </div>
                        </section>

                    <?php endforeach; ?>

                    <hr>

                    <?php if ($key_data_kontruksi_paket_detail->status_progres == 'Belum Selesai' and ($hak_akses == '1' or $hak_akses == '3')) { ?>
                        <a href="#tambahProgres" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-sm btn-warning">Tambah Progres Mingguan</a>
                        <br>
                        <a href="#editStatusPaket" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-sm btn-success">Rubah status pekerjaan ke SELESAI</a>
                    <?php } else if ($key_data_kontruksi_paket_detail->status_progres == 'Selesai' and ($hak_akses == '1' or $hak_akses == '3')) { ?>
                        <a href="#editStatusPaket" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-sm btn-success">Rubah status pekerjaan ke BELUM SELESAI</a>
                    <?php } ?>

                </div>
        </section>
    </div>
</div>


<!-- INPUT PROGRES MINGGUAN -->
<div id="tambahProgres" class="modal-block modal-header-color modal-block-success mfp-hide">
    <form action="<?= base_url('kontruksi/kontruksi_detail/insert_progres_mingguan') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');" enctype="multipart/form-data">
        <section class="card">
            <header class="card-header">
                <h2 class="card-title">Tambah Progres Mingguan</h2>
            </header>
            <div class="card-body">
                <div class="modal-wrapper">

                    <input type="text" name="input_id_kontruksi_paket" class="form-control" value="<?= $key_data_kontruksi_paket_detail->id_kontruksi_paket ?>" hidden>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Minggu ke -</b></label>
                        <div class="col-sm-9">
                            <input type="number" name="input_minggu_ke" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal Periode Mulai</b></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input id="date" name="input_tanggal_periode_mulai" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal Periode Selesai</b></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input id="date" name="input_tanggal_periode_selesai" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Rencana Pengerjaan</b></label>
                        <div class="col-sm-9">
                            <div class="input-group mb-3">
                                <input type="number" name="input_rencana_pekerjaan" class="form-control" min="0" step="0.0001" placeholder="0.000" required>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Realisasi Pengerjaan</b></label>
                        <div class="col-sm-9">
                            <div class="input-group mb-3">
                                <input type="number" name="input_realisasi_pekerjaan" class="form-control" min="0" step="0.0001" placeholder="0.000" required>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Kendala</b></label>
                        <div class="col-sm-9">
                            <textarea name="input_kendala" class="form-control" rows="3" id="input" data-plugin-textarea-autosize></textarea>
                        </div>
                    </div>


                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tindak Lanjut</b></label>
                        <div class="col-sm-9">
                            <textarea name="input_tindak_lanjut" class="form-control" rows="3" id="input" data-plugin-textarea-autosize></textarea>
                        </div>
                    </div>


                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>File laporan (.pdf)</b></label>
                        <div class="col-sm-9">
                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="input-append">
                                    <div class="uneditable-input">
                                        <i class="fas fa-file fileupload-exists"></i>
                                        <span class="fileupload-preview"></span>
                                    </div>
                                    <span class="btn btn-default btn-file">
                                        <span class="fileupload-exists">Ganti</span>
                                        <span class="fileupload-new">Pilih file</span>
                                        <input type="file" name="input_file_laporan" accept=".pdf" />
                                    </span>
                                    <a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Hapus</a>
                                </div>
                            </div>

                            <span class="help-block">Max 10 MB. Format PDF</span>
                        </div>
                    </div>

                </div>
            </div>
            <footer class="card-footer">
                <div class="row">
                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-success">SIMPAN</button>
                        <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                    </div>
                </div>
            </footer>
        </section>
    </form>
</div>

<!-- HAPUS PROGRES MINGGUAN -->
<?php foreach ($list_data_kontruksi_progres_per_kontruksi as $key_data_kontruksi_progres_per_kontruksi) : ?>
    <div id="hapusProgres<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" class="modal-block modal-header-color modal-block-danger mfp-hide">
        <form action="<?= base_url('kontruksi/kontruksi_detail/delete_progres_mingguan') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menghapus?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Hapus Progres Mingguan</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <input type="text" name="input_id_kontruksi_paket" class="form-control" value="<?= $key_data_kontruksi_paket_detail->id_kontruksi_paket ?>" hidden>
                        <input type="text" name="input_id_kontruksi_progres" class="form-control" value="<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" hidden>
                        <input type="text" name="input_file_laporan" class="form-control" value="<?= $key_data_kontruksi_progres_per_kontruksi->file_laporan ?>" hidden>

                        <div class="form-group row pb-3">

                            <label class="col-sm-5 control-label"><b>Minggu ke -</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_progres_per_kontruksi->minggu_ke ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Tanggal Periode</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_progres_per_kontruksi->periode_start ?> -
                                <?= $key_data_kontruksi_progres_per_kontruksi->periode_stop ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Rencana Pengerjaan</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_progres_per_kontruksi->rencana_pekerjaan ?> %
                            </div>

                            <label class="col-sm-5 control-label"><b>Realisasi Pengerjaan</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_progres_per_kontruksi->realisasi_pekerjaan ?> %
                            </div>

                            <label class="col-sm-5 control-label"><b>Deviasi</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_progres_per_kontruksi->realisasi_pekerjaan - $key_data_kontruksi_progres_per_kontruksi->rencana_pekerjaan ?> %
                            </div>

                        </div>
                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-danger">HAPUS</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>


<!-- EDIT PROGRES MINGGUAN -->
<?php foreach ($list_data_kontruksi_progres_per_kontruksi as $key_data_kontruksi_progres_per_kontruksi) : ?>
    <div id="editProgres<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" class="modal-block modal-header-color modal-block-warning mfp-hide">
        <form action="<?= base_url('kontruksi/kontruksi_detail/update_progres_mingguan') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk mengedit data?');" enctype="multipart/form-data">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Edit Progres Mingguan</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <input type="text" name="input_id_kontruksi_paket" class="form-control" value="<?= $key_data_kontruksi_paket_detail->id_kontruksi_paket ?>" hidden>
                        <input type="text" name="input_id_kontruksi_progres" class="form-control" value="<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" hidden>
                        <input type="text" name="input_file_laporan_lama" class="form-control" value="<?= $key_data_kontruksi_progres_per_kontruksi->file_laporan ?>" hidden>

                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Minggu ke -</b></label>
                            <div class="col-sm-9">
                                <input type="number" name="input_minggu_ke" class="form-control" min="0" value="<?= $key_data_kontruksi_progres_per_kontruksi->minggu_ke ?>" required>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal Periode Mulai</b></label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input id="date" name="input_tanggal_periode_mulai" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" class="form-control" value="<?= $key_data_kontruksi_progres_per_kontruksi->periode_start ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal Periode Selesai</b></label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input id="date" name="input_tanggal_periode_selesai" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" class="form-control" value="<?= $key_data_kontruksi_progres_per_kontruksi->periode_stop ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Rencana Pengerjaan</b></label>
                            <div class="col-sm-9">
                                <div class="input-group mb-3">
                                    <input type="number" name="input_rencana_pekerjaan" class="form-control" min="0" step="0.0001" placeholder="0.000" value="<?= $key_data_kontruksi_progres_per_kontruksi->rencana_pekerjaan ?>" required>
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Realisasi Pengerjaan</b></label>
                            <div class="col-sm-9">
                                <div class="input-group mb-3">
                                    <input type="number" name="input_realisasi_pekerjaan" class="form-control" min="0" step="0.0001" placeholder="0.000" value="<?= $key_data_kontruksi_progres_per_kontruksi->realisasi_pekerjaan ?>" required>
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Kendala</b></label>
                            <div class="col-sm-9">
                                <textarea name="input_kendala" class="form-control" rows="3" id="input" data-plugin-textarea-autosize><?= $key_data_kontruksi_progres_per_kontruksi->kendala ?></textarea>
                            </div>
                        </div>

                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tindak Lanjur</b></label>
                            <div class="col-sm-9">
                                <textarea name="input_tindak_lanjut" class="form-control" rows="3" id="input" data-plugin-textarea-autosize><?= $key_data_kontruksi_progres_per_kontruksi->tindak_lanjut ?></textarea>
                            </div>
                        </div>

                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>File laporan (.pdf)</b></label>
                            <div class="col-sm-9">
                                <?php if ($key_data_kontruksi_progres_per_kontruksi->file_laporan != '') {
                                    echo 'Nama file lama : <b>' . $key_data_kontruksi_progres_per_kontruksi->file_laporan . '</b>';
                                }; ?>
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <div class="input-append">
                                        <div class="uneditable-input">
                                            <i class="fas fa-file fileupload-exists"></i>
                                            <span class="fileupload-preview"></span>
                                        </div>
                                        <span class="btn btn-default btn-file">
                                            <span class="fileupload-exists">Ganti</span>
                                            <span class="fileupload-new">Pilih file</span>
                                            <input type="file" name="input_file_laporan_baru" accept=".pdf" />
                                        </span>
                                        <a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Hapus</a>
                                    </div>
                                </div>
                                <span class="help-block">Max 10 MB</span>
                            </div>
                        </div>


                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-warning">EDIT</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>

<!-- GANTI STATUS PAKET -->
<div id="editStatusPaket" class="modal-block modal-header-color modal-block-success mfp-hide">
    <form action="<?= base_url('kontruksi/kontruksi_detail/update_status_paket') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk update status?');" enctype="multipart/form-data">
        <section class="card">
            <header class="card-header">
                <h2 class="card-title">Rubah Status Pekerjaan</h2>
            </header>
            <div class="card-body">
                <div class="modal-wrapper">

                    <input type="text" name="input_id_kontruksi_paket" class="form-control" value="<?= $key_data_kontruksi_paket_detail->id_kontruksi_paket ?>" hidden>
                    <input type="text" name="input_status_progres_sekarang" class="form-control" value="<?= $key_data_kontruksi_paket_detail->status_progres ?>" hidden>

                    <div class="modal-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div class="modal-text">
                        <p class="mb-0">
                            <?php if ($key_data_kontruksi_paket_detail->status_progres == 'Selesai') { ?>
                                Rubah status pekerjaan ke <b>BELUM SELESAI</b>
                            <?php } else { ?>
                                Rubah status pekerjaan ke <b>SELESAI</b>
                            <?php } ?>
                        </p>
                    </div>

                </div>
            </div>
            <footer class="card-footer">
                <div class="row">
                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-success">MENGUBAH</button>
                        <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                    </div>
                </div>
            </footer>
        </section>
    </form>
</div>

<!-- UPLOAD GAMBAR PROGRES MINGGUAN -->
<?php foreach ($list_data_kontruksi_progres_per_kontruksi as $key_data_kontruksi_progres_per_kontruksi) : ?>
    <div id="uploadGambar<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" class="modal-block modal-header-color modal-block-success mfp-hide">
        <form action="<?= base_url('kontruksi/kontruksi_detail/upload_gambar_progres_mingguan') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');" enctype="multipart/form-data">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Tambah Progres Mingguan</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <input type="text" name="input_id_kontruksi_paket" class="form-control" value="<?= $key_data_kontruksi_paket_detail->id_kontruksi_paket ?>" hidden>
                        <input type="text" name="input_id_kontruksi_progres" class="form-control" value="<?= $key_data_kontruksi_progres_per_kontruksi->id_kontruksi_progres ?>" hidden>

                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>File gambar</b></label>
                            <div class="col-sm-9">
                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                    <div class="input-append">
                                        <div class="uneditable-input">
                                            <i class="fas fa-file fileupload-exists"></i>
                                            <span class="fileupload-preview"></span>
                                        </div>
                                        <span class="btn btn-default btn-file">
                                            <span class="fileupload-exists">Ganti</span>
                                            <span class="fileupload-new">Pilih gambar</span>
                                            <input type="file" name="input_file_gambar" accept=".jpg,.jpeg" required />
                                        </span>
                                        <a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Hapus</a>
                                    </div>
                                </div>

                                <span class="help-block">Max 5 MB. Format jpg, jpeg, png</span>
                            </div>
                        </div>

                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-success">UPLOAD</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>

<!-- UNTUK TAMPILAN MENGAMBANG GALERY -->
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <span class="lightbox-close">&times;</span>
    <img id="lightbox-img" src="">
</div>

<script>
    function openLightbox(src) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox').style.display = 'flex';
    }

    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
    }
</script>