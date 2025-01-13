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
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Bidang</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->nama_bidang ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>PPTK</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->nip . '<br>' . $key_belanja->nama ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Program</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->kode_rekening_program . '<br>' . $key_belanja->nama_rekening_program ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Kegiatan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->kode_rekening_kegiatan . '<br>' . $key_belanja->nama_rekening_kegiatan ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Sub Kegiatan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_belanja->kode_rekening_kegiatan_sub . '<br>' . $key_belanja->nama_rekening_kegiatan_sub ?></p>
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
                                    <option value="<?= $key_rekening_belanja->id_rekening_belanja ?>">
                                        <?= $key_rekening_belanja->kode_rekening_belanja ?> - <?= $key_rekening_belanja->nama_rekening_belanja ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                    </div>

                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rincian</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja_sub" name="input_rekening_belanja_sub" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih sub belanja --</option>
                                <?php foreach ($list_rekening_belanja_sub as $key_rekening_belanja_sub) : ?>
                                    <option value="<?= $key_rekening_belanja_sub->id_rekening_belanja_sub ?>">
                                        <?= $key_rekening_belanja_sub->nama_rekening_belanja_sub ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                    </div>

                    <div class="form-group row pb-4">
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
                    </div>


                    <div class="form-group row pb-4">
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

                </div>
                <footer class="card-footer text-end">
                    <a href="<?= base_url('anggaran') ?>" type="button" class="btn btn-default">Kembali</a>
                    <button type="submit" class="btn btn-primary">SIMPAN</button>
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
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php
                                                                                $no = 0;
                                                                                foreach ($list_belanja_sub_rincian as $key_belanja_rincian) :
                                                                                    if ($key_belanja_sub->id_rekening_belanja_sub == $key_belanja_rincian->id_rekening_belanja_sub) {
                                                                                        $no++; ?>
                                                                                        <tr>
                                                                                            <td style="text-align: center;"><?= $no ?></td>
                                                                                            <td><?= $key_belanja_rincian->nama_rekening_belanja_sub_rincian ?></td>
                                                                                            <td><?= $key_belanja_rincian->spesifikasi ?> </td>
                                                                                            </td>
                                                                                            <td><?= "Rp " . number_format($key_belanja_rincian->nominal_anggaran, 0, ",", ".") . ",-"  ?></td>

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