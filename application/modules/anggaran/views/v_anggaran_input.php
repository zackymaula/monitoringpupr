<div class="row">

    <div class="col-lg-12">
        <form id="form" action="<?= base_url('anggaran/input_rincian') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk melanjutkan?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">Tambah <?= $title ?></h2>
                </header>
                <div class="card-body">

                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Tahun</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_tahun" name="pilih_tahun" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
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
                            <select id="pilih_bidang" name="pilih_bidang" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih bidang --</option>
                                <?php foreach ($bidang as $key_bidang) : ?>
                                    <option value="<?= $key_bidang->id_bidang ?>"><?= $key_bidang->nama_bidang ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rekening Program</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_program" name="pilih_rekening_program" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rekening program --</option>
                                <?php foreach ($rekening_program as $key_rekening_program) : ?>
                                    <option value="<?= $key_rekening_program->id_rekening_program ?>">
                                        <?= $key_rekening_program->kode_rekening_program ?> -
                                        <?= $key_rekening_program->nama_rekening_program ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rekening Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_kegiatan" name="pilih_rekening_kegiatan" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rekening kegiatan --</option>
                                <?php foreach ($rekening_kegiatan as $key_rekening_kegiatan) : ?>
                                    <option value="<?= $key_rekening_kegiatan->id_rekening_kegiatan ?>">
                                        <?= $key_rekening_kegiatan->kode_rekening_kegiatan ?> -
                                        <?= $key_rekening_kegiatan->nama_rekening_kegiatan ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rekening Sub Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_kegiatan_sub" name="pilih_rekening_kegiatan_sub" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rekening sub kegiatan --</option>
                                <?php foreach ($rekening_kegiatan_sub as $key_rekening_kegiatan_sub) : ?>
                                    <option value="<?= $key_rekening_kegiatan_sub->id_rekening_kegiatan_sub ?>">
                                        <?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?> -
                                        <?= $key_rekening_kegiatan_sub->nama_rekening_kegiatan_sub ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Rekening Belanja</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja" name="pilih_rekening_belanja" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih rekening belanja --</option>
                                <?php foreach ($rekening_belanja as $key_rekening_belanja) : ?>
                                    <option value="<?= $key_rekening_belanja->id_rekening_belanja ?>">
                                        <?= $key_rekening_belanja->kode_rekening_belanja ?> -
                                        <?= $key_rekening_belanja->nama_rekening_belanja ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Sub Belanja</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja_sub" name="pilih_rekening_belanja_sub" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih sub belanja --</option>
                                <?php foreach ($rekening_belanja_sub as $key_rekening_belanja_sub) : ?>
                                    <option value="<?= $key_rekening_belanja_sub->id_rekening_belanja_sub ?>">
                                        <?= $key_rekening_belanja_sub->nama_rekening_belanja_sub ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>

                    <!-- <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Sub Belanja Rincian</b><span class="required">*</span></label>
                        <div class="col-lg-6">
                            <select id="6" name="6" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">Pilih Sub Belanja Rincian</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                    </div> -->

                    <!-- <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Anggaran</b> <span class="required">*</span></label>
                        <div class="col-lg-6">
                            <input type="number" name="anggaran" class="form-control" title="Mohon isi nominal anggaran" required>
                        </div>
                    </div> -->



                </div>
                <footer class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Lanjutkan</button>
                    <!-- <button type="reset" class="btn btn-default">Reset</button> -->
                </footer>
            </section>
        </form>
    </div>

</div>