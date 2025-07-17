<?php
//load session dari login / tabel pengguna
if (!$this->session->userdata('user')) {
    redirect('login');
} else {
    $user = $this->session->userdata('user');
    extract($user);
}
?>


<!-- <div class="row">
    <div class="col">

        <?php //echo $this->session->flashdata('pesan'); 
        ?>

        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title"><?= $title ?></h2>
            </header>
            <div class="card-body">

                <a href="#tambahPaket" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-sm btn-success">Tambah Paket</a>

                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>BIDANG</th>
                            <th>NAMA PAKET</th>
                            <th>METODE PEMILIHAN</th>
                            <th>NAMA KONTRAKTOR</th>
                            <th>NAMA KONSULTAN PENGAWAS</th>
                            <th>NILAI KONTRAK</th>
                            <th>WAKTU PENGERJAAN</th>
                            <th>SPMK MULAI</th>
                            <th>SPMK SELESAI</th>
                            <th>TAHUN</th>
                            <th>RENCANA PEKERJAAN (%)</th>
                            <th>REALISASI PEKERJAAN (%)</th>
                            <th>DEVIASI (%)</th>
                            <th>STATUS PROGRES</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($list_data_kontruksi_paket as $key_data_kontruksi_paket) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_data_kontruksi_paket->nama_bidang ?></td>
                                <td><?= $key_data_kontruksi_paket->nama_paket ?></td>
                                <td><?= $key_data_kontruksi_paket->metode_pemilihan ?></td>
                                <td><?= $key_data_kontruksi_paket->cv_kontraktor ?></td>
                                <td><?= $key_data_kontruksi_paket->cv_pengawas ?></td>
                                <td><?= "Rp " . number_format($key_data_kontruksi_paket->nilai_kontrak_kontruksi, 0, ",", ".") . ",-"  ?></td>
                                <td><?= $key_data_kontruksi_paket->jangka_waktu ?> Hari</td>
                                <td><?= $key_data_kontruksi_paket->tanggal_spmk_mulai ?></td>
                                <td><?= $key_data_kontruksi_paket->tanggal_spmk_selesai ?></td>
                                <td><?= $key_data_kontruksi_paket->tahun_kontruksi ?></td>
                                <td><?= $key_data_kontruksi_paket->rencana_pekerjaan_terakhir ?> %</td>
                                <td><?= $key_data_kontruksi_paket->realisasi_pekerjaan_terakhir ?> %</td>
                                <td><?= $key_data_kontruksi_paket->realisasi_pekerjaan_terakhir - $key_data_kontruksi_paket->rencana_pekerjaan_terakhir ?> %</td>
                                <td>
                                    <?php if ($key_data_kontruksi_paket->status_progres == 'Selesai') { ?>
                                        <span class="badge badge-success"><?= $key_data_kontruksi_paket->status_progres ?></span>
                                    <?php } else { ?>
                                        <span class="badge badge-danger"><?= $key_data_kontruksi_paket->status_progres ?></span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('kontruksi/kontruksi_detail/detail/') . $key_data_kontruksi_paket->id_kontruksi_paket ?>" type="button" class="mb-1 mt-1 me-1 btn btn-xs btn-primary"></i>Detail</a><br>
                                    <?php if ($key_data_kontruksi_paket->status_progres == 'Belum Selesai') { ?>
                                        <a href="#editPaket<?= $key_data_kontruksi_paket->id_kontruksi_paket ?>" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-xs btn-warning">Edit</a><br>
                                        <a href="#hapusPaket<?= $key_data_kontruksi_paket->id_kontruksi_paket ?>" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-xs btn-danger">Hapus</a>
                                    <?php } ?>

                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</div> -->


<div class="row">
    <div class="col">

        <?= $this->session->flashdata('pesan'); ?>

        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title"><?= $title ?></h2>
            </header>
            <div class="card-body">

                <?php if ($hak_akses == '1' or $hak_akses == '3') { ?>
                    <a href="#tambahPaket" type="button" class="mb-1 mt-1 me-1 modal-basic btn btn-sm btn-success">Tambah Paket</a>
                <?php } ?>

                <form>
                    <!-- <h3>FILTER</h3> -->
                    <div class="row form-group pb-3">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="col-form-label" for="FilterTahun"><b>Pilih Tahun</b></label>
                                <select data-plugin-selectTwo class="form-control input-sm" id="FilterTahun" name="FilterTahun">
                                    <option value="">Semua</option>
                                    <option value="2023">2023</option>
                                    <option value="2024">2024</option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                    <option value="2027">2027</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="col-form-label" for="FilterNamaBidang"><b>Pilih Bidang</b></label>
                                <select data-plugin-selectTwo class="form-control input-sm" name="FilterNamaBidang" id="FilterNamaBidang">
                                    <option value="">Semua</option>
                                    <?php foreach ($list_data_bidang as $key_bidang) : ?>
                                        <option value="<?= $key_bidang->nama_bidang ?>"><?= $key_bidang->nama_bidang ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="col-form-label" for="FilterMetodePemilihan"><b>Pilih Metode Pemilihan</b></label>
                                <select data-plugin-selectTwo class="form-control input-sm" id="FilterMetodePemilihan" name="FilterMetodePemilihan">
                                    <option value="">Semua</option>
                                    <option value="PL">Penunjukan Langsung (PL)</option>
                                    <option value="Tender">Tender</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </form>
                <br>

                <!-- <hr> -->
                <!-- LOAD DATA SEMUANYA PAKAI SERVERSIDE -->
                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="data_list_kontruksi">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>BIDANG</th>
                            <th>NAMA PAKET</th>
                            <th>METODE PEMILIHAN</th>
                            <th>NAMA KONTRAKTOR</th>
                            <th>NAMA KONSULTAN PENGAWAS</th>
                            <th>NILAI KONTRAK</th>
                            <th>WAKTU PENGERJAAN</th>
                            <th>SPMK MULAI</th>
                            <th>SPMK SELESAI</th>
                            <th>TAHUN</th>
                            <th>RENCANA PEKERJAAN (%)</th>
                            <th>REALISASI PEKERJAAN (%)</th>
                            <th>DEVIASI (%)</th>
                            <th>STATUS PROGRES</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- INPUT PAKET -->
<div id="tambahPaket" class="modal-block modal-header-color modal-block-success mfp-hide">
    <form action="<?= base_url('kontruksi/insert_paket_proses') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
        <section class="card">
            <header class="card-header">
                <h2 class="card-title">Tambah Paket</h2>
            </header>
            <div class="card-body">
                <div class="modal-wrapper">

                    <!-- <input type="text" name="input_id_kontruksi_paket" class="form-control" value="<?= $key_data_kontruksi_paket->id_kontruksi_paket ?>" hidden> -->

                    <?php if ($hak_akses == '1' or $hak_akses == '2') { ?>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Bidang</b></label>
                            <div class="col-sm-9">
                                <select name="input_bidang" class="form-control mb-3">
                                    <?php foreach ($list_data_bidang as $key_data_bidang) : ?>
                                        <option value="<?= $key_data_bidang->id_bidang ?>"><?= $key_data_bidang->nama_bidang ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                    <?php } else { ?>
                        <input type="text" name="input_bidang" class="form-control" value="<?= $id_bidang ?>" hidden>
                    <?php } ?>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Paket</b></label>
                        <div class="col-sm-9">
                            <input type="text" name="input_nama_paket" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Metode Pemilihan</b></label>
                        <div class="col-sm-9">
                            <select name="input_metode_pemilihan" class="form-control mb-3" required>
                                <option value="Tender">Tender</option>
                                <option value="PL">PL</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Kontraktor</b></label>
                        <div class="col-sm-9">
                            <input type="text" name="input_kontraktor" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Konsultan Pengawas</b></label>
                        <div class="col-sm-9">
                            <input type="text" name="input_pengawas" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nilai Kontrak</b></label>
                        <div class="col-sm-9">
                            <input type="number" name="input_nilai_kotrak" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Waktu Pengerjaan</b></label>
                        <div class="col-sm-9">
                            <div class="input-group mb-3">
                                <input type="number" name="input_waktu_pengerjaan" class="form-control" min="0" required>
                                <span class="input-group-text">Hari</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal SPMK Mulai</b></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input id="date" name="input_tanggal_spmk_mulai" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal SPMK Selesai</b></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input id="date" name="input_tanggal_spmk_selesai" data-plugin-masked-input data-input-mask="99/99/9999" placeholder="__/__/____" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tahun</b></label>
                        <div class="col-sm-9">
                            <input type="number" name="input_tahun" class="form-control" min="0" required>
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

<!-- HAPUS PAKET -->
<!-- <?php foreach ($list_data_kontruksi_paket as $key_data_kontruksi_paket) : ?>
    <div id="hapusPaket<?= $key_data_kontruksi_paket->id_kontruksi_paket ?>" class="modal-block modal-header-color modal-block-danger mfp-hide">
        <form action="<?= base_url('kontruksi/delete_data_paket_progres_dan_dokumentasi/') . $key_data_kontruksi_paket->id_kontruksi_paket ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menghapus?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Hapus Paket</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <div class="form-group row pb-3">

                            <label class="col-sm-5 control-label"><b>Nama Bidang</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->nama_bidang ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Nama Paket</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->nama_paket ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Metode Pemilihan</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->metode_pemilihan ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Nama Kontraktor</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->cv_kontraktor ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Nama Konsultan Pengawas</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->cv_pengawas ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Nilai Kontrak</b></label>
                            <div class="col-sm-7">
                                <?= "Rp " . number_format($key_data_kontruksi_paket->nilai_kontrak_kontruksi, 0, ",", ".") . ",-"  ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Waktu Pengerjaan</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->jangka_waktu ?> Hari
                            </div>

                            <label class="col-sm-5 control-label"><b>Tanggal SPMK Mulai</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->tanggal_spmk_mulai ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Tanggal SPMK Selesai</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->tanggal_spmk_selesai ?>
                            </div>

                            <label class="col-sm-5 control-label"><b>Tahun</b></label>
                            <div class="col-sm-7">
                                <?= $key_data_kontruksi_paket->tahun_kontruksi ?>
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
<?php endforeach ?> -->

<!-- EDIT PAKET -->
<!-- <?php foreach ($list_data_kontruksi_paket as $key_data_kontruksi_paket) : ?>
    <div id="editPaket<?= $key_data_kontruksi_paket->id_kontruksi_paket ?>" class="modal-block modal-header-color modal-block-warning mfp-hide">
        <form action="<?= base_url('kontruksi/update_paket_proses') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk mengedit data?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Edit Paket</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <input type="text" name="input_id_kontruksi_paket" class="form-control" value="<?= $key_data_kontruksi_paket->id_kontruksi_paket ?>" hidden>

                        <?php if ($hak_akses == '1' or $hak_akses == '2') { ?>
                            <div class="form-group row pb-3">
                                <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Bidang</b></label>
                                <div class="col-sm-9">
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
                            <div class="col-sm-9">
                                <input type="text" name="input_nama_paket" class="form-control" value="<?= $key_data_kontruksi_paket->nama_paket ?>" required>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Metode Pemilihan</b></label>
                            <div class="col-sm-9">
                                <select name="input_metode_pemilihan" class="form-control mb-3" required>
                                    <option value="Tender" <?= $key_data_kontruksi_paket->metode_pemilihan == 'Tender' ? 'selected="selected"' : '' ?>>Tender</option>
                                    <option value="PL" <?= $key_data_kontruksi_paket->metode_pemilihan == 'PL' ? 'selected="selected"' : '' ?>>PL</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Kontraktor</b></label>
                            <div class="col-sm-9">
                                <input type="text" name="input_kontraktor" class="form-control" value="<?= $key_data_kontruksi_paket->cv_kontraktor ?>" required>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Konsultan Pengawas</b></label>
                            <div class="col-sm-9">
                                <input type="text" name="input_pengawas" class="form-control" value="<?= $key_data_kontruksi_paket->cv_pengawas ?>" required>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nilai Kontrak</b></label>
                            <div class="col-sm-9">
                                <input type="number" name="input_nilai_kotrak" class="form-control" min="0" value="<?= $key_data_kontruksi_paket->nilai_kontrak_kontruksi ?>" required>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Waktu Pengerjaan</b></label>
                            <div class="col-sm-9">
                                <div class="input-group mb-3">
                                    <input type="number" name="input_waktu_pengerjaan" class="form-control" min="0" value="<?= $key_data_kontruksi_paket->jangka_waktu ?>" required>
                                    <span class="input-group-text">Hari</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2"><b>Tanggal SPMK Mulai</b></label>
                            <div class="col-sm-9">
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
                            <div class="col-sm-9">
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
                            <div class="col-sm-9">
                                <input type="number" name="input_tahun" class="form-control" min="0" value="<?= $key_data_kontruksi_paket->tahun_kontruksi ?>" required>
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
<?php endforeach ?> -->