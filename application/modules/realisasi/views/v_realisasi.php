<!-- <div class="row">
    <div class="col-lg-12">
        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title"></h2>
                </header>
                <div class="card-body">

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Pilih Rekening Program</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <select class="form-control mb-3">
                                <option>-</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Pilih Rekening Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <select class="form-control mb-3">
                                <option>-</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Pilih Rekening Sub Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <select class="form-control mb-3">
                                <option>-</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Pilih Rekening Belanja</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <select class="form-control mb-3">
                                <option>-</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Pilih Sub Belanja</b></label>
                        <div class="col-sm-6">
                            <select class="form-control mb-3">
                                <option>-</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Pilih Sub Sub Belanja</b></label>
                        <div class="col-sm-6">
                            <select class="form-control mb-3">
                                <option>-</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Bulan</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <select class="form-control mb-3">
                                <option>Januari</option>
                                <option>Februari</option>
                                <option>Maret</option>
                                <option>April</option>
                                <option>Mei</option>
                                <option>Juni</option>
                                <option>Juli</option>
                                <option>Agustus</option>
                                <option>September</option>
                                <option>Oktober</option>
                                <option>November</option>
                                <option>Desember</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Realisasi</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <input type="number" name="realisasi" class="form-control" required>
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
</div> -->

<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title"><?= $title ?></h2>
            </header>
            <div class="card-body">

                <table class="table table-bordered table-striped mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Rekening</th>
                            <th>Nama Kegiatan dan Rincian</th>
                            <th>Anggaran</th>
                            <th>Realisasi</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>1.03.02</td>
                            <td>PROGRAM PENGELOLAAN SUMBER DAYA AIR (SDA)</td>
                            <td>6.000.000.000</td>
                            <td>6.000.000.000</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>1.03.02.2.01</td>
                            <td>Pengelolaan SDA dan Bangunan Pengaman Pantai pada Wilayah Sungai (WS) dalam 1 (Satu) Daerah Kabupaten/Kota</td>
                            <td>6.000.000.000</td>
                            <td>6.000.000.000</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>1.03.02.2.01.0115</td>
                            <td>Pembangunan Tanggul Sungai</td>
                            <td>6.000.000.000</td>
                            <td>6.000.000.000</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>5.1.02.05.01.0005</td>
                            <td>Belanja Modal Alat Kantor Lainnya</td>
                            <td>6.000.000.000</td>
                            <td>6.000.000.000</td>
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_operasional') ?>"><i class="fa-solid fa-gear"></i></a></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>5.2.04.02.04.0005</td>
                            <td>Belanja Modal Bangunan Pengaman Pengamanan Sungai/Pantai</td>
                            <td>6.000.000.000</td>
                            <td>6.000.000.000</td>
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_modal') ?>"><i class="fa-solid fa-gear"></i></a></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>