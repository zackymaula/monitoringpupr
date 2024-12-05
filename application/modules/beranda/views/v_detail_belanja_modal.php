<div class="row">
    <div class="col-lg-12">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title"><?= $title ?></h2>
            </header>
            <div class="card-body">

                <div class="form-group row pb-3">
                    <label class="col-sm-3 control-label text-sm-end pt-2"><b>Kode Rekening</b></label>
                    <div class="col-sm-6">
                        <input type="text" name="-" class="form-control" readonly="readonly" value="5.1.02.01.01.0001">
                    </div>
                </div>

                <div class="form-group row pb-3">
                    <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Kegiatan</b></label>
                    <div class="col-sm-6">
                        <input type="text" name="-" class="form-control" readonly="readonly" value="Belanja Bahan-Bahan Bangunan dan Konstruksi">
                    </div>
                </div>
                <div class="form-group row pb-3">
                    <label class="col-sm-3 control-label text-sm-end pt-2"><b>Anggaran</b></label>
                    <div class="col-sm-6">
                        <input type="text" name="-" class="form-control" readonly="readonly" value="500.000.000">
                    </div>
                </div>
                <div class="form-group row pb-3">
                    <label class="col-sm-3 control-label text-sm-end pt-2"><b>Realisasi</b></label>
                    <div class="col-sm-6">
                        <input type="text" name="-" class="form-control" readonly="readonly" value="200.000.000">
                    </div>
                </div>
                <div class="form-group row pb-3">
                    <label class="col-sm-3 control-label text-sm-end pt-2"><b>Realisasi (%)</b></label>
                    <div class="col-sm-6">
                        <input type="text" name="-" class="form-control" readonly="readonly" value="40 %">
                    </div>
                </div>
                <div class="form-group row pb-3">
                    <label class="col-sm-3 control-label text-sm-end pt-2"><b>Sisa</b></label>
                    <div class="col-sm-6">
                        <input type="text" name="-" class="form-control" readonly="readonly" value="300.000.000">
                    </div>
                </div>
                <div class="form-group row pb-3">
                    <label class="col-sm-3 control-label text-sm-end pt-2"><b>Sisa (%)</b></label>
                    <div class="col-sm-6">
                        <input type="text" name="-" class="form-control" readonly="readonly" value="60 %">
                    </div>
                </div>
                <hr>
            </div>
        </section>
    </div>
</div>


<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Rincian Realisasi Belanja Modal</h2>
            </header>
            <div class="card-body">

                <table class="table table-bordered table-striped mb-0" id="datatable-default">

                    <thead>
                        <tr>
                            <th rowspan="2">NO</th>
                            <th rowspan="2">NAMA KEGIATAN</th>
                            <th rowspan="2">RINCIAN</th>
                            <th colspan="12" style="text-align: center;">REALISASI</th>
                            <th rowspan="2">TOTAL REALISASI</th>
                        </tr>
                        <tr>
                            <th>Januari</th>
                            <th>Februari</th>
                            <th>Maret</th>
                            <th>April</th>
                            <th>Mei</th>
                            <th>Juni</th>
                            <th>Juli</th>
                            <th>Agustus</th>
                            <th>September</th>
                            <th>Oktober</th>
                            <th>November</th>
                            <th>Desember</th>
                        </tr>
                    </thead>
                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>Pembangunan Parapet dan Dinding Penahan Kel. Tamanan</td>
                            <td>Fisik</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td></td>
                            <td>Perencanaan</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td></td>
                            <td>Pengawasan</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td></td>
                            <td>Biaya Umum</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Pembangunan Plengsengan Bawang-Betet</td>
                            <td>Fisik</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td></td>
                            <td>Perencanaan</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td></td>
                            <td>Pengawasan</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td></td>
                            <td>Biaya Umum</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Pembangunan Plengsengan Kali Kandang Kel. Ngletih</td>
                            <td>Fisik</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td></td>
                            <td>Perencanaan</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td></td>
                            <td>Pengawasan</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td></td>
                            <td>Biaya Umum</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>