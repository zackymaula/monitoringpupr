<?php
$user = $this->session->userdata('user');
extract($user);
?>

<div class="row">

    <div class="col-lg-12">
        <form id="form" action="<?= base_url('anggaran/proses_sebelum_view') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk melanjutkan?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">Tambah <?= $title ?></h2>
                </header>
                <div class="card-body">

                    <?php if ($hak_akses == '3') { ?>
                        <input type="text" name="input_pengguna" class="form-control" value="<?= $id_pengguna ?>" hidden>
                    <?php } ?>

                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Tahun</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_tahun" name="input_tahun" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih tahun --</option>
                                <option value="2023">2023</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                                <option value="2027">2027</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Bidang</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_bidang" name="input_bidang" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih bidang --</option>
                                <?php foreach ($bidang as $key_bidang) : ?>
                                    <option value="<?= $key_bidang->id_bidang ?>"><?= $key_bidang->nama_bidang ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>


                    <?php if ($hak_akses == '1') { ?>
                        <div class="form-group row pb-3">
                            <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih PPTK</b> <span class="required">*</span></label>
                            <div class="col-lg-10">
                                <select id="pilih_pengguna" name="input_pengguna" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                    <option value="">-- pilih pptk --</option>
                                    <?php foreach ($pengguna as $key_pengguna) : ?>
                                        <option value="<?= $key_pengguna->id_pengguna ?>"><?= $key_pengguna->nip ?> - <?= $key_pengguna->nama ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rekening Program</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_program" name="input_rekening_program" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rekening program --</option>
                                <?php foreach ($rekening_program as $key_rekening_program) : ?>
                                    <option value="<?= $key_rekening_program->id_rekening_program ?>">
                                        <?= $key_rekening_program->kode_rekening_program ?> -
                                        <?= $key_rekening_program->nama_rekening_program ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rekening Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_kegiatan" name="input_rekening_kegiatan" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rekening kegiatan --</option>
                                <?php foreach ($rekening_kegiatan as $key_rekening_kegiatan) : ?>
                                    <option value="<?= $key_rekening_kegiatan->id_rekening_kegiatan ?>">
                                        <?= $key_rekening_kegiatan->kode_rekening_kegiatan ?> -
                                        <?= $key_rekening_kegiatan->nama_rekening_kegiatan ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rekening Sub Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_kegiatan_sub" name="input_rekening_kegiatan_sub" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rekening sub kegiatan --</option>
                                <?php foreach ($rekening_kegiatan_sub as $key_rekening_kegiatan_sub) : ?>
                                    <option value="<?= $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub ?>">
                                        <?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?> -
                                        <?= $key_rekening_kegiatan_sub->nama_rekening_kegiatan_sub ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                    </div>
                    <!-- <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rekening Belanja</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja" name="input_rekening_belanja" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rekening belanja --</option>
                                <?php foreach ($rekening_belanja as $key_rekening_belanja) : ?>
                                    <option value="<?= $key_rekening_belanja->id_rekening_belanja ?>">
                                        <?= $key_rekening_belanja->kode_rekening_belanja ?> -
                                        <?= $key_rekening_belanja->nama_rekening_belanja ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Sub Belanja</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja_sub" name="input_rekening_belanja_sub" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih sub belanja --</option>
                                <?php foreach ($rekening_belanja_sub as $key_rekening_belanja_sub) : ?>
                                    <option value="<?= $key_rekening_belanja_sub->id_rekening_belanja_sub ?>">
                                        <?= $key_rekening_belanja_sub->nama_rekening_belanja_sub ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <span class="help-block"><code>Catatan : Jika belum tersedia silahkan ditambahkan pada menu Input Rekening & Kegiatan</code></span>
                        </div>
                    </div> -->

                </div>
                <footer class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">LANJUTKAN</button>
                    <!-- <button type="reset" class="btn btn-default">Reset</button> -->
                </footer>
            </section>
        </form>
    </div>

</div>

<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title"><?= $title ?></h2>
            </header>
            <div class="card-body">

                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>BIDANG</th>
                            <th>PROGRAM</th>
                            <th>KEGIATAN</th>
                            <th>SUB KEGIATAN</th>
                            <th>TAHUN</th>
                            <th>Edit</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($list_kegiatan_sub as $key_kegiatan_sub) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_kegiatan_sub->nama_bidang ?></td>
                                <td>
                                    <b><i><?= $key_kegiatan_sub->kode_rekening_program ?></i></b>
                                    <br>
                                    <?= $key_kegiatan_sub->nama_rekening_program ?>
                                </td>
                                <td>
                                    <b><i><?= $key_kegiatan_sub->kode_rekening_kegiatan ?></i></b>
                                    <br><?= $key_kegiatan_sub->nama_rekening_kegiatan ?>
                                </td>
                                <td>
                                    <b><i><?= $key_kegiatan_sub->kode_rekening_kegiatan_sub ?></i></b>
                                    <br><?= $key_kegiatan_sub->nama_rekening_kegiatan_sub ?>
                                </td>
                                <td><?= $key_kegiatan_sub->tahun ?></td>
                                <td><a href="<?= base_url('anggaran/input/') .
                                                    $key_kegiatan_sub->id_pengguna . '-' .
                                                    $key_kegiatan_sub->id_bidang . '-' .
                                                    $key_kegiatan_sub->id_rekening_program . '-' .
                                                    $key_kegiatan_sub->id_rekening_kegiatan . '-' .
                                                    $key_kegiatan_sub->id_rekening_kegiatan_sub . '-' .
                                                    $key_kegiatan_sub->tahun ?>"><i class="fa-solid fa-gear"></i></a></td> <!-- | <a href="#"><i class="fa-solid fa-trash"></i></a> -->
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>