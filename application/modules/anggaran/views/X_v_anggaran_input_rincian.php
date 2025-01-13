<div class="row">
    <div class="col-lg-12">

        <?= $this->session->flashdata('pesan'); ?>

        <form id="form" action="<?= base_url('anggaran/input_rekening_belanja_sub_rincian_proses') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title"><?= $title ?></h2>
                </header>
                <div class="card-body">

                    <?php foreach ($data_pilih as $key_data_pilih) : ?>

                        <input type="text" name="input_tahun" class="form-control" value="<?= $pilih_tahun['pilih_tahun'] ?>" hidden>
                        <input type="text" name="input_bidang" class="form-control" value="<?= $key_data_pilih->id_bidang ?>" hidden>
                        <input type="text" name="input_rekening_program" class="form-control" value="<?= $key_data_pilih->id_rekening_program ?>" hidden>
                        <input type="text" name="input_rekening_kegiatan" class="form-control" value="<?= $key_data_pilih->id_rekening_kegiatan ?>" hidden>
                        <input type="text" name="input_rekening_kegiatan_sub" class="form-control" value="<?= $key_data_pilih->id_rekening_kegiatan_sub ?>" hidden>
                        <input type="text" name="input_rekening_belanja" class="form-control" value="<?= $key_data_pilih->id_rekening_belanja ?>" hidden>
                        <input type="text" name="input_rekening_belanja_sub" class="form-control" value="<?= $key_data_pilih->id_rekening_belanja_sub ?>" hidden>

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

                    <hr style="border: none; height: 1px; background-color: black;">
                    <hr>



                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-2"><b>Pilih Sub Belanja Rincian</b><span class="required">*</span></label>
                        <div class="col-lg-10">
                            <select id="pilih_rekening_belanja_sub_rincian" name="input_rekening_belanja_sub_rincian" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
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
                            <input type="text" name="input_spesifikasi" class="form-control">
                        </div>
                    </div>

                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-1"><b>Anggaran</b> <span class="required">*</span></label>
                        <div class="col-lg-10">
                            <input type="number" name="input_anggaran" class="form-control" title="Mohon isi nominal anggaran" min="0" required>
                        </div>
                    </div>

                </div>
                <footer class="card-footer text-end">
                    <a href="<?= base_url('anggaran') ?>" type="button" class="btn btn-default">Kembali</a>
                    <button type="submit" class="btn btn-primary">SIMPAN</button>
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
                                <td><a href="#"><i class="fa-solid fa-gear"></i></a> | <a href="#delete<?= $key->id_anggaran ?>" class="mb-1 mt-1 me-1 modal-basic"><i class="fa-solid fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>


<!-- DELETE DATA -->

<?php foreach ($data_pilih_belanja_sub_rincian as $key) : ?>
    <div id="delete<?= $key->id_anggaran ?>" class="modal-block modal-header-color modal-block-danger mfp-hide">
        <form action="<?= base_url('anggaran/delete_rekening_belanja_sub_rincian/' . $key->id_anggaran) ?>" class="form-horizontal" method="POST">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Hapus Data</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <div class="form-group row pb-3">
                            <label class="col-sm-4 control-label text-sm-end pt-2">Rincian</label>
                            <div class="col-sm-8">
                                <input type="text" name="nama_siswa" class="form-control" value="<?= $key->nama_rekening_belanja_sub_rincian ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-4 control-label text-sm-end pt-2">Spesifikasi</label>
                            <div class="col-sm-8">
                                <input type="text" name="kelas_siswa" class="form-control" value="<?= $key->spesifikasi ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row pb-3">
                            <label class="col-sm-4 control-label text-sm-end pt-2">Anggaran</label>
                            <div class="col-sm-8">
                                <input type="text" name="kelas_siswa" class="form-control" value="<?= $key->nominal_anggaran ?>" disabled>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Cancel</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>