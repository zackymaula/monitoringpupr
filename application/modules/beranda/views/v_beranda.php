<div class="row">
    <div class="col-lg-12">
        <section class="card card-featured-left card-featured-primary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-primary">
                            <i class="fas fa-list-check"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">Selamat Datang</h4>
                            <div class="info">
                                <strong class="amount">Sistem Informasi Monitoring Dinas PUPR Kota Kediri</strong>
                            </div>
                        </div>
                        <div class="summary-footer">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <section class="card card-featured-left card-featured-primary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-primary">
                            <i class="fas fa-thumbtack"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">PAGU</h4>
                            <div class="info">
                                <strong class="amount">135.123.273.151</strong>
                                <span class="text-primary">
                                    <h3>-</h3>
                                </span>
                            </div>
                        </div>
                        <div class="summary-footer">
                            <a class="text-muted text-uppercase">2024</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="card card-featured-left card-featured-primary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-primary">
                            <i class="fas fa-thumbtack"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">REALISASI</h4>
                            <div class="info">
                                <strong class="amount">21.842.383.406</strong>
                                <span class="text-primary">
                                    <h3>16 %</h3>
                                </span>
                            </div>
                        </div>
                        <div class="summary-footer">
                            <a class="text-muted text-uppercase">2024</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        <section class="card card-featured-left card-featured-primary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-primary">
                            <i class="fas fa-thumbtack"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">SISA</h4>
                            <div class="info">
                                <strong class="amount">80.123.123.123</strong>
                                <span class="text-primary">
                                    <h3>84 %</h3>
                                </span>
                            </div>
                        </div>
                        <div class="summary-footer">
                            <a class="text-muted text-uppercase">2024</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>


<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <div class="card-actions">
                    <a href="#" class="card-action card-action-toggle" data-card-toggle></a>
                    <a href="#" class="card-action card-action-dismiss" data-card-dismiss></a>
                </div>

                <h2 class="card-title">DAU</h2>
            </header>
            <div class="card-body">

                <form id="form" action="#" class="form-horizontal" method="POST">
                    <div class="row form-group pb-3">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput"><b>Pilih Tahun</b></label>
                                <select class="form-control" id="formGroupExampleInput">
                                    <option value="1">2024</option>
                                    <option value="1">2025</option>
                                    <option value="1">2026</option>
                                    <option value="1">2027</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput"><b>Pilih Bidang</b></label>
                                <select class="form-control" id="formGroupExampleInput">
                                    <option value="1">Semua Bidang</option>
                                    <option value="1">Sekretariat</option>
                                    <option value="1">Tata Ruang</option>
                                    <option value="1">Cipta Karya</option>
                                    <option value="1">Bina Marga</option>
                                    <option value="1">Sumber Daya Air</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput"><b>Pilih Rekening</b></label>
                                <select class="form-control" id="formGroupExampleInput">
                                    <option value="1">Semua Rekening</option>
                                    <option value="1">Rekening Program</option>
                                    <option value="1">R. Program + R. Kegiatan</option>
                                    <option value="1">R. Program + R. Kegiatan + R. Sub Kegiatan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label class="col-form-label" for="formGroupExampleInput">/</label>
                                <button type="submit" class="btn btn-primary form-control" id="formGroupExampleInput">FILTER</button>
                            </div>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered table-striped mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>KODE REKENING</th>
                            <th>NAMA KEGIATAN DAN RINCIAN</th>
                            <th>ANGGARAN</th>
                            <th>REALISASI</th>
                            <th>REALISASI (%)</th>
                            <th>SISA</th>
                            <th>SISA (%)</th>
                            <th>RINCIAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>1.03.02</td>
                            <td>PROGRAM PENGELOLAAN SUMBER DAYA AIR (SDA)</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>-- 1.03.02.2.01</td>
                            <td>Pengelolaan SDA dan Bangunan Pengaman Pantai pada Wilayah Sungai (WS) dalam 1 (Satu) Daerah Kabupaten/Kota</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>-- 1.03.02.2.01.0115</td>
                            <td>Pembangunan Tanggul Sungai</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>---- 5.1.02.05.01.0005</td>
                            <td>Belanja Modal Alat Kantor Lainnya</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>-- 1.03.02.2.01.0115</td>
                            <td>Pembangunan Tanggul Sungai</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>---- 5.2.04.02.04.0005</td>
                            <td>Belanja Modal Bangunan Pengaman Pengamanan Sungai/Pantai</td>
                            <td>6.000.000.000</td>
                            <td>1.000.000.000</td>
                            <td>20%</td>
                            <td>5.000.000.000</td>
                            <td>80%</td>
                            <td><a href="<?php echo base_url('beranda/detail_kegiatan_belanja_modal') ?>"><i class="fa-solid fa-eye"></i></a></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>