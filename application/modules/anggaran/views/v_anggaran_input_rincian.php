<div class="row">

    <div class="col-lg-12">
        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title"><?= $title ?></h2>
                </header>
                <div class="card-body">

                    <?php foreach ($data_pilih as $key_data_pilih) : ?>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Tahun</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $pilih_tahun['pilih_tahun'] ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Bidang</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_pilih->nama_bidang ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Program</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_pilih->kode_rekening_program . '<br>' . $key_data_pilih->nama_rekening_program ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Kegiatan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_pilih->kode_rekening_kegiatan . '<br>' . $key_data_pilih->nama_rekening_kegiatan ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Sub Kegiatan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_pilih->kode_rekening_kegiatan_sub . '<br>' . $key_data_pilih->nama_rekening_kegiatan_sub ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Belanja</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_pilih->kode_rekening_belanja . '<br>' . $key_data_pilih->nama_rekening_belanja ?></p>
                            </div>
                        </div>

                        <div class="form-group row pb-4">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Sub Belanja</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_pilih->nama_rekening_belanja_sub ?></p>
                            </div>
                        </div>

                    <?php endforeach; ?>

                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Sub Belanja Rincian</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja_sub_rincian" name="pilih_rekening_belanja_sub_rincian" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih sub belanja rincian --</option>
                                <?php foreach ($rekening_belanja_sub_rincian as $key_rekening_belanja_sub_rincian) : ?>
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
                            <input type="text" name="spesifikasi" class="form-control">
                        </div>
                    </div>

                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-1"><b>Anggaran</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <input type="number" name="anggaran" class="form-control" title="Mohon isi nominal anggaran" required>
                        </div>
                    </div>

                </div>
                <footer class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Simpan</button>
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
                <h2 class="card-title">Edit Rincian</h2>
            </header>
            <div class="card-body">

                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>RINCIAN</th>
                            <th>SPESIFIKASI</th>
                            <th>ANGGARAN</th>
                            <th>EDIT</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($data_pilih_belanja_sub_rincian as $key) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key->nama_rekening_belanja_sub_rincian ?></td>
                                <td><?= $key->spesifikasi ?></td>
                                <td><?= "Rp " . number_format($key->nominal_anggaran, 0, ",", ".") . ",-" ?></td>
                                <td><a href="#"><i class="fa-solid fa-gear"></i></a> | <a href="#"><i class="fa-solid fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>