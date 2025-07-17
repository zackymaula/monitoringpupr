<?php
$user = $this->session->userdata('user');
extract($user);
?>

<div class="row">
    <div class="col">

        <?php foreach ($list_data_kontruksi_paket as $key_data_kontruksi_paket) : ?>
            <form action="<?= base_url('kontruksi/update_paket_proses') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk mengedit data?');">
                <section class="card card-warning">
                    <header class="card-header">
                        <h2 class="card-title"><?= $title ?></h2>
                    </header>
                    <div class="card-body">
                        <div class="modal-wrapper">

                            <input type="text" name="input_id_kontruksi_paket" class="form-control" value="<?= $key_data_kontruksi_paket->id_kontruksi_paket ?>" hidden>

                            <?php if ($hak_akses == '1' or $hak_akses == '2') { ?>
                                <div class="form-group row pb-3">
                                    <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Bidang</b></label>
                                    <div class="col-sm-6">
                                        <select name="input_bidang" class="form-control mb-3">
                                            <?php foreach ($list_data_bidang as $key_data_bidang) : ?>
                                                <option value="<?= $key_data_bidang->id_bidang ?>"
                                                    <?= $key_data_kontruksi_paket->id_bidang == $key_data_bidang->id_bidang ? 'selected="selected"' : '' ?>><?= $key_data_bidang->nama_bidang ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <input type="text" name="input_bidang" class="form-control" value="<?= $id_bidang ?>" hidden>
                            <?php } ?>

                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Paket</b></label>
                                <div class="col-sm-6">
                                    <input type="text" name="input_nama_paket" class="form-control" value="<?= $key_data_kontruksi_paket->nama_paket ?>" required>
                                </div>
                            </div>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Metode Pemilihan</b></label>
                                <div class="col-sm-6">
                                    <select name="input_metode_pemilihan" class="form-control mb-3" required>
                                        <option value="Tender" <?= $key_data_kontruksi_paket->metode_pemilihan == 'Tender' ? 'selected="selected"' : '' ?>>Tender</option>
                                        <option value="PL" <?= $key_data_kontruksi_paket->metode_pemilihan == 'PL' ? 'selected="selected"' : '' ?>>PL</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Kontraktor</b></label>
                                <div class="col-sm-6">
                                    <input type="text" name="input_kontraktor" class="form-control" value="<?= $key_data_kontruksi_paket->cv_kontraktor ?>" required>
                                </div>
                            </div>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Konsultan Pengawas</b></label>
                                <div class="col-sm-6">
                                    <input type="text" name="input_pengawas" class="form-control" value="<?= $key_data_kontruksi_paket->cv_pengawas ?>" required>
                                </div>
                            </div>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nilai Kontrak</b></label>
                                <div class="col-sm-6">
                                    <input type="number" name="input_nilai_kotrak" class="form-control" min="0" value="<?= $key_data_kontruksi_paket->nilai_kontrak_kontruksi ?>" required>
                                </div>
                            </div>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Waktu Pengerjaan</b></label>
                                <div class="col-sm-6">
                                    <div class="input-group mb-3">
                                        <input type="number" name="input_waktu_pengerjaan" class="form-control" min="0" value="<?= $key_data_kontruksi_paket->jangka_waktu ?>" required>
                                        <span class="input-group-text">Hari</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal SPMK Mulai</b></label>
                                <div class="col-sm-6">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                        <input id="date" name="input_tanggal_spmk_mulai" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" class="form-control" value="<?= $key_data_kontruksi_paket->tanggal_spmk_mulai ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal SPMK Selesai</b></label>
                                <div class="col-sm-6">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                        <input id="date" name="input_tanggal_spmk_selesai" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" class="form-control" value="<?= $key_data_kontruksi_paket->tanggal_spmk_selesai ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tahun</b></label>
                                <div class="col-sm-6">
                                    <input type="number" name="input_tahun" class="form-control" min="0" value="<?= $key_data_kontruksi_paket->tahun_kontruksi ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-warning">EDIT</button>
                                <!-- <button type="reset" class="btn btn-default modal-dismiss">Batal</button> -->
                                <a type="button" href="<?= base_url('kontruksi') ?>" class="btn btn-default">Batal</a>
                            </div>
                        </div>
                    </footer>
                </section>
            </form>
        <?php endforeach ?>


    </div>
</div>