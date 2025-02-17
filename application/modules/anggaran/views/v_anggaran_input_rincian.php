<div class="row">
    <div class="col-lg-12">

        <?php
        echo $this->session->flashdata('pesan');
        $last_id_rekening_belanja = $this->session->flashdata('last_id_rekening_belanja');
        $last_id_rekening_belanja_sub = $this->session->flashdata('last_id_rekening_belanja_sub');
        ?>

        <form id="form" action="<?= base_url('anggaran/input_proses') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">DETAIL</h2>
                </header>
                <div class="card-body">

                    <?php foreach ($list_data_form as $key_data_form) : ?>

                        <input type="text" name="input_tahun" class="form-control" value="<?= $list_data_form_tahun['tahun'] ?>" hidden>
                        <input type="text" name="input_pengguna" class="form-control" value="<?= $key_data_form->id_pengguna ?>" hidden>
                        <input type="text" name="input_bidang" class="form-control" value="<?= $key_data_form->id_bidang ?>" hidden>
                        <input type="text" name="input_rekening_program" class="form-control" value="<?= $key_data_form->id_rekening_program ?>" hidden>
                        <input type="text" name="input_rekening_kegiatan" class="form-control" value="<?= $key_data_form->id_rekening_kegiatan ?>" hidden>
                        <input type="text" name="input_rekening_kegiatan_sub" class="form-control" value="<?= $key_data_form->id_rekening_kegiatan_sub ?>" hidden>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Tahun</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $list_data_form_tahun['tahun'] ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Bidang</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_form->nama_bidang ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>PPTK</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_form->nip . '<br>' . $key_data_form->nama ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Program</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_form->kode_rekening_program . '<br>' . $key_data_form->nama_rekening_program ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Kegiatan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_form->kode_rekening_kegiatan . '<br>' . $key_data_form->nama_rekening_kegiatan ?></p>
                            </div>
                            <!-- </div>

                        <div class="form-group row pb-4"> -->
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Sub Kegiatan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_form->kode_rekening_kegiatan_sub . '<br>' . $key_data_form->nama_rekening_kegiatan_sub ?></p>
                            </div>
                        </div>

                    <?php
                        break;
                    endforeach;
                    ?>

                    <hr style="border: none; height: 1px; background-color: black;">
                    <hr>


                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Belanja</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja" name="input_rekening_belanja" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih belanja --</option>
                                <?php foreach ($list_rekening_belanja as $key_rekening_belanja) : ?>
                                    <option value="<?= $key_rekening_belanja->id_rekening_belanja ?>"
                                        <?= $key_rekening_belanja->id_rekening_belanja == $last_id_rekening_belanja ? 'selected="selected"' : '' ?>>
                                        <?= $key_rekening_belanja->kode_rekening_belanja ?> - <?= $key_rekening_belanja->nama_rekening_belanja ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                        <!-- </div>

                    <div class="form-group row pb-4"> -->
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Sub Belanja</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja_sub" name="input_rekening_belanja_sub" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih sub belanja --</option>
                                <?php foreach ($list_rekening_belanja_sub as $key_rekening_belanja_sub) : ?>
                                    <option value="<?= $key_rekening_belanja_sub->id_rekening_belanja_sub ?>"
                                        <?= $key_rekening_belanja_sub->id_rekening_belanja_sub == $last_id_rekening_belanja_sub ? 'selected="selected"' : '' ?>>
                                        <?= $key_rekening_belanja_sub->nama_rekening_belanja_sub ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                        <!-- </div>

                    <div class="form-group row pb-4"> -->
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rincian</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja_sub_rincian" name="input_rekening_belanja_sub_rincian" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rincian --</option>
                                <?php foreach ($list_rekening_belanja_sub_rincian as $key_rekening_belanja_sub_rincian) : ?>
                                    <option value="<?= $key_rekening_belanja_sub_rincian->id_rekening_belanja_sub_rincian ?>">
                                        <?= $key_rekening_belanja_sub_rincian->nama_rekening_belanja_sub_rincian ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                        <!-- </div>

                    <div class="form-group row pb-4"> -->
                        <label class="col-lg-2 control-label text-lg-end pt-1"><b>Spesifikasi</b></label>
                        <div class="col-lg-10">
                            <input type="text" name="input_spesifikasi" class="form-control">
                        </div>
                    </div>

                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nominal Anggaran</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <input type="number" name="input_anggaran" class="form-control" title="Mohon isi nominal anggaran" min="0" required>
                        </div>
                    </div>

                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-1"><b>Data Kontrak</b></label>
                        <div class="col-lg-10">
                            <div class="checkbox-custom checkbox-default">
                                <input type="checkbox" name="input_kontrak" id="checkboxExample1" value="1"> <!-- checked="" -->
                                <label for="checkboxExample1">Harus tersedia</label>
                            </div>
                            <span class="help-block"><code>Catatan : Centang jika membutuhkan Data Kontrak</code></span>
                        </div>
                    </div>

                </div>
                <footer class="card-footer text-end">
                    <a href="<?= base_url('anggaran') ?>" type="button" class="btn btn-default">Kembali</a>
                    <button type="submit" class="btn btn-primary" name="proses_submit">SIMPAN</button>
                </footer>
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
                                        <p><i>Total Anggaran</i></p>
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
                                                <p><i>Total Anggaran</i></p>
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
                                                                                <p><i>Total Anggaran</i></p>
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
                                                                                    <th style="text-align: center;">No</th>
                                                                                    <th style="text-align: center;">RINCIAN</th>
                                                                                    <th style="text-align: center;">SPESIFIKASI</th>
                                                                                    <th style="text-align: center;">NOMINAL ANGGARAN</th>
                                                                                    <th style="text-align: center;">DATA KONTRAK</th>
                                                                                    <th style="text-align: center;">EDIT | HAPUS</th>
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
                                                                                            <td style="text-align: center;"><?= $no ?></td>
                                                                                            <td><?= $key_belanja_rincian->nama_rekening_belanja_sub_rincian ?></td>
                                                                                            <td><?= $key_belanja_rincian->spesifikasi ?> </td>
                                                                                            <td><?= "Rp " . number_format($key_belanja_rincian->nominal_anggaran, 0, ",", ".") . ",-"  ?></td>
                                                                                            <td><?php
                                                                                                if ($key_belanja_rincian->kontrak == '1') {
                                                                                                    echo 'Ada';
                                                                                                } else {
                                                                                                    echo '-';
                                                                                                } ?>
                                                                                            </td>
                                                                                            <td style="text-align: center;">
                                                                                                <a href="#edit<?= $key_belanja_rincian->id_anggaran ?>" class="mb-1 mt-1 me-1 modal-basic"><i class="fa-solid fa-gear"></i></a>|
                                                                                                <a href="#delete<?= $key_belanja_rincian->id_anggaran ?>" class="mb-1 mt-1 me-1 modal-basic"><i class="fa-solid fa-trash"></i></a>
                                                                                            </td>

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


<!-- DELETE DATA -->
<?php foreach ($list_belanja_sub_rincian as $key) : ?>
    <div id="delete<?= $key->id_anggaran ?>" class="modal-block modal-header-color modal-block-danger mfp-hide">
        <form action="<?= base_url('anggaran/delete_proses/' . $key->id_anggaran) ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menghapus?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Hapus Data</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2">Rincian</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama_siswa" class="form-control" value="<?= $key->nama_rekening_belanja_sub_rincian ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2">Spesifikasi</label>
                            <div class="col-sm-9">
                                <input type="text" name="kelas_siswa" class="form-control" value="<?= $key->spesifikasi ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2">Nominal Anggaran</label>
                            <div class="col-sm-9">
                                <input type="text" name="kelas_siswa" class="form-control" value="<?= $key->nominal_anggaran ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2">Data Kontrak</label>
                            <div class="col-sm-9">
                                <input type="text" name="kelas_siswa" class="form-control"
                                    value="<?php
                                            if ($key->kontrak == '1') {
                                                echo 'Ada';
                                            } else {
                                                echo '-';
                                            } ?>"
                                    disabled>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>


<!-- EDIT DATA -->
<?php foreach ($list_belanja_sub_rincian as $key) : ?>
    <div id="edit<?= $key->id_anggaran ?>" class="modal-block modal-header-color modal-block-warning mfp-hide">
        <form action="<?= base_url('anggaran/update_proses/' . $key->id_anggaran) ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk mengubah data?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Edit Data</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2">Spesifikasi</label>
                            <div class="col-sm-9">
                                <input type="text" name="input_spesifikasi" class="form-control" value="<?= $key->spesifikasi ?>">
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2">Nominal Anggaran</label>
                            <div class="col-sm-9">
                                <input type="number" name="input_anggaran" class="form-control" title="Mohon isi nominal anggaran" min="0" value="<?= $key->nominal_anggaran ?>" required>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-3 control-label text-sm-end pt-2">Data Kontrak</label>
                            <div class="col-sm-9">
                                <div class="checkbox-custom checkbox-default">
                                    <input type="checkbox" name="input_kontrak" id="checkboxExample1" value="1"
                                        <?php
                                        if ($key->kontrak == '1') {
                                            echo 'checked=""';
                                        } ?>>
                                    <label for="checkboxExample1">Harus tersedia</label>
                                </div>
                                <span class="help-block"><code>Catatan : Centang jika membutuhkan Data Kontrak</code></span>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-warning">Edit</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>