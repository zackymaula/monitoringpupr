<div class="row">
    <div class="col-lg-12">
        <div class="tabs">
            <ul class="nav nav-tabs nav-justified">
                <li class="nav-item active">
                    <a class="nav-link active" data-bs-target="#popular10" href="#popular10" data-bs-toggle="tab" class="text-center">
                        <h3>Belanja Operasional</h3>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#recent10" href="#recent10" data-bs-toggle="tab" class="text-center">
                        <h3>Belanja Modal</h3>
                    </a>
                </li>
            </ul>
            <div class="tab-content">

                <!-- BELANJA OPERASIONAL -->
                <div id="popular10" class="tab-pane active">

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
                                                <optgroup label="Sekretariat">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                </optgroup>
                                                <optgroup label="Cipta Karya">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                </optgroup>
                                                <optgroup label="Bina Marga">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row pb-3">
                                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Rekening Kegiatan</b> <span class="required">*</span></label>
                                        <div class="col-lg-6">
                                            <select id="2" name="2" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                                <option value="">Pilih Rekening Kegiatan</option>
                                                <optgroup label="Sekretariat">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                </optgroup>
                                                <optgroup label="Cipta Karya">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                </optgroup>
                                                <optgroup label="Bina Marga">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row pb-3">
                                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Rekening Sub Kegiatan</b> <span class="required">*</span></label>
                                        <div class="col-lg-6">
                                            <select id="3" name="3" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                                <option value="">Pilih Rekening Sub Kegiatan</option>
                                                <optgroup label="Sekretariat">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                </optgroup>
                                                <optgroup label="Cipta Karya">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                </optgroup>
                                                <optgroup label="Bina Marga">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row pb-3">
                                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Rekening Belanja</b> <span class="required">*</span></label>
                                        <div class="col-lg-6">
                                            <select id="4" name="4" data-plugin-selectTwo class="form-control populate" title="Mohon pilih salah satu dulu" required>
                                                <option value="">Pilih Rekening Belanja</option>
                                                <optgroup label="Sekretariat">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                </optgroup>
                                                <optgroup label="Cipta Karya">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                </optgroup>
                                                <optgroup label="Bina Marga">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row pb-3">
                                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Sub Belanja</b></label>
                                        <div class="col-lg-6">
                                            <select id="5" name="5" data-plugin-selectTwo class="form-control populate">
                                                <option value="">Pilih Sub Belanja</option>
                                                <optgroup label="Sekretariat">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                </optgroup>
                                                <optgroup label="Cipta Karya">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                </optgroup>
                                                <optgroup label="Bina Marga">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row pb-3">
                                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Pilih Sub Sub Belanja</b></label>
                                        <div class="col-lg-6">
                                            <select id="6" name="6" data-plugin-selectTwo class="form-control populate">
                                                <option value="">Pilih Sub Sub Belanja</option>
                                                <optgroup label="Sekretariat">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                </optgroup>
                                                <optgroup label="Cipta Karya">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                </optgroup>
                                                <optgroup label="Bina Marga">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </optgroup>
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
                                        <label class="col-lg-3 control-label text-lg-end pt-2"><b>Tahun</b> <span class="required">*</span></label>
                                        <div class="col-lg-6">
                                            <select class="form-control mb-3">
                                                <option>2024</option>
                                                <option>2025</option>
                                                <option>2026</option>
                                                <option>2027</option>
                                                <option>2028</option>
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

                <!-- BELANJA MODAL -->
                <div id="recent10" class="tab-pane">
                    <p>Recent</p>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitat.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Edit <?= $title ?></h2>
            </header>
            <div class="card-body">

                <table class="table table-bordered table-striped mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Rekening</th>
                            <th>Nama Kegiatan dan Rincian</th>
                            <th>Anggaran</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>1.03.02</td>
                            <td>PROGRAM PENGELOLAAN SUMBER DAYA AIR (SDA)</td>
                            <td>6.000.000.000</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>1.03.02.2.01</td>
                            <td>Pengelolaan SDA dan Bangunan Pengaman Pantai pada Wilayah Sungai (WS) dalam 1 (Satu) Daerah Kabupaten/Kota</td>
                            <td>6.000.000.000</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>1.03.02.2.01.0115</td>
                            <td>Pembangunan Tanggul Sungai</td>
                            <td>6.000.000.000</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>5.2.04.02.04.0005</td>
                            <td>Belanja Modal Bangunan Pengaman Pengamanan Sungai/Pantai</td>
                            <td>6.000.000.000</td>
                            <td><a href="#"><i class="fa-solid fa-gear"></i></a></td>
                        </tr>
                        <!-- <tr>
                            <td>5</td>
                            <td></td>
                            <td>[ - ] Pembangunan Parapet dan Dinding Penahan Kel. Tamanan</td>
                            <td>6.000.000.000</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td></td>
                            <td>Fisik</td>
                            <td>6.000.000.000</td>
                            <td><a href="#"><i class="fa-solid fa-gear"></i></a></td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td></td>
                            <td>Perencanaan</td>
                            <td>6.000.000.000</td>
                            <td><a href="#"><i class="fa-solid fa-gear"></i></a></td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td></td>
                            <td>Pengawasan</td>
                            <td>6.000.000.000</td>
                            <td><a href="#"><i class="fa-solid fa-gear"></i></a></td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <td></td>
                            <td>Biaya Umum</td>
                            <td>6.000.000.000</td>
                            <td><a href="#"><i class="fa-solid fa-gear"></i></a></td>
                        </tr> -->

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>