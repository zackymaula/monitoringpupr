<div class="row">

    <div class="col-lg-12">
        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">Tambah <?= $title ?></h2>
                </header>
                <div class="card-body">


                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Bidang</b> <span class="required">*</span></label>
                        <div class="col-lg-6">
                            <select id="0" name="0" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">Pilih Bidang</option>
                                <option value="1">Sekretariat</option>
                                <option value="1">Tata Ruang</option>
                                <option value="1">Cipta Karya</option>
                                <option value="1">Bina Marga</option>
                                <option value="1">Sumber Daya Air</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Rekening Program</b> <span class="required">*</span></label>
                        <div class="col-lg-6">
                            <select id="1" name="1" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">Pilih Rekening Program</option>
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
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Rekening Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-lg-6">
                            <select id="2" name="2" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">Pilih Rekening Kegiatan</option>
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
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Rekening Sub Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-lg-6">
                            <select id="3" name="3" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">Pilih Rekening Sub Kegiatan</option>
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
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Rekening Belanja</b> <span class="required">*</span></label>
                        <div class="col-lg-6">
                            <select id="4" name="4" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">Pilih Rekening Belanja</option>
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
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Sub Belanja</b><span class="required">*</span></label>
                        <div class="col-lg-6">
                            <select id="5" name="5" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">Pilih Sub Belanja</option>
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
                    </div>

                    <div class="form-group row pb-3">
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
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Anggaran</b> <span class="required">*</span></label>
                        <div class="col-lg-6">
                            <input type="number" name="anggaran" class="form-control" title="Mohon isi nominal anggaran" required> <!-- autofocus -->
                        </div>
                    </div>


                    <div class="form-group row pb-3">
                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Tahun</b><span class="required">*</span></label>
                        <div class="col-lg-6">
                            <select id="7" name="7" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                <option value="">-- pilih tahun --</option>
                                <option value="2023">2023</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                                <option value="2027">2027</option>
                            </select>
                        </div>
                    </div>

                </div>
                <footer class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-default">Reset</button>
                </footer>
            </section>
        </form>
    </div>

</div>

<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Edit <?= $title ?></h2>
            </header>
            <div class="card-body">

                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>BIDANG</th>
                            <th>SUB KEGIATAN</th>
                            <th>BELANJA</th>
                            <th>ANGGARAN BELANJA</th>
                            <th>TAHUN</th>
                            <th>EDIT</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($anggaran as $key_anggaran) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_anggaran->nama_bidang ?></td>
                                <td><i><?= $key_anggaran->kode_rekening_kegiatan_sub ?></i> <br> <?= $key_anggaran->nama_rekening_kegiatan_sub ?></td>
                                <td><i><?= $key_anggaran->kode_rekening_belanja ?></i> <br> <?= $key_anggaran->nama_rekening_belanja ?></td>
                                <td><?= "Rp " . number_format($key_anggaran->total_rekening_belanja, 0, ",", ".") . ",-" ?></td>
                                <td><?= $key_anggaran->tahun ?></td>
                                <td><a href="#"><i class="fa-solid fa-gear"></i></a></td> <!-- | <a href="#"><i class="fa-solid fa-trash"></i></a> -->
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>