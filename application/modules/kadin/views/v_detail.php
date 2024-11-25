<div class="row">
    <div class="col-lg-12">
        <form id="form" action="<?= base_url('angsuran/tambah_aksi') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title"><?= $title ?></h2>
                </header>
                <div class="card-body">
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Proyek</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Proyek A">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2" for="textareaAutosize"><b>Lokasi</b></label>
                        <div class="col-sm-6">
                            <textarea class="form-control" rows="3" id="textareaAutosize" data-plugin-textarea-autosize readonly="readonly">Kota Kediri</textarea>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Bidang</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Cipta Karya">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>PIC</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value="Anonim">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Periode</b></label>
                        <div class="col-sm-6">
                            <div class="input-daterange input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input type="text" class="form-control" name="start" readonly="readonly" value="01/01/2024">
                                <span class="input-group-text border-start-0 border-end-0 rounded-0">
                                    <b>s/d</b>
                                </span>
                                <input type="text" class="form-control" name="end" readonly="readonly" value="01/12/2024">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Perencanaan</b></label>
                        <div class="col-sm-6">
                            <!-- <input type="text" name="tgl_pinjaman" class="form-control" readonly="readonly" value=".pdf"> -->
                            <a href="<?= base_url('assets/dokumen') ?>/contoh-file.pdf" target="_blank"><img src="<?= base_url('assets/img') ?>/icon-pdf.png" alt="HTML tutorial" style="height:30px;"> Dokumen Perencanaan.pdf</a> <!-- width:42px; -->
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Fisik</b></label>
                        <div class="col-sm-6">
                            <a href="<?= base_url('assets/dokumen') ?>/contoh-file.pdf" target="_blank"><img src="<?= base_url('assets/img') ?>/icon-pdf.png" alt="HTML tutorial" style="height:30px;"> Dokumen Fisik.pdf</a>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Pengawasan</b></label>
                        <div class="col-sm-6">
                            <a href="<?= base_url('assets/dokumen') ?>/contoh-file.pdf" target="_blank"><img src="<?= base_url('assets/img') ?>/icon-pdf.png" alt="HTML tutorial" style="height:30px;"> Dokumen Pengawasan.pdf</a>
                        </div>
                    </div>

                </div>
                <footer class="card-footer text-end">
                </footer>
            </section>
        </form>
    </div>
</div>

<!-- <div class="row">
    <div class="col">
        <section class="card card-featured card-featured-primary mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <p class="text-center"><b>PROGRES PERENCANAAN</b></p>
                    </div>
                </div>
                <div class="row show-grid">
                    <div class="col-2">
                        <b>01 Januari 2024</b>
                    </div>
                    <div class="col-8">
                        <div class="progress light m-2">
                            <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                70%
                            </div>
                        </div>
                        <div class="progress light m-2">
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 40%;">
                                40%
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <b>31 Desember 2024</b>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <p class="text-center"><b>PROGRES REALISASI</b></p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div> -->

<!-- PROGRESS -->

<div class="row">
    <div class="col">
        <!-- <section class="card card-featured card-featured-primary mb-4"> -->
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Progres</h2>
            </header>
            <div class="card-body">
                <div class="row">
                    <div class="col-2"></div>
                    <div class="col-4">
                        <p class="text-start"><b>01 Januari 2024</b></p>
                    </div>
                    <div class="col-2">-</div>
                    <div class="col-4">
                        <p class="text-end"><b>01 Desember 2024</b></p>
                    </div>
                </div>
                <div class="row"> <!-- show-grid -->
                    <div class="col-2">
                        <b>PROGRES PERENCANAAN</b>
                    </div>
                    <div class="col-10">
                        <div class="progress m-2"> <!-- light -->
                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                70%
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row"> <!-- show-grid -->
                    <div class="col-2">
                        <b>PROGRES REALISASI</b>
                    </div>
                    <div class="col-10">
                        <div class="progress  m-2"> <!-- light -->
                            <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 40%;">
                                40%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- TIMELINE -->

<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Foto Progres</h2>
            </header>
        </section>
    </div>
</div>

<div class="timeline">
    <div class="tm-body">
        <!-- <div class="tm-title">
            <h5 class="m-0 pt-2 pb-2 text-dark font-weight-semibold text-uppercase">September 2023</h5>
        </div> -->
        <ol class="tm-items">
            <li>
                <div class="tm-info">
                    <div class="tm-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <time class="tm-datetime" datetime="2023-09-08 16:13">
                        <div class="tm-datetime-date">1 Januari 2024</div>
                        <div class="tm-datetime-time">0%</div>
                    </time>
                </div>
                <div class="tm-box appear-animation" data-appear-animation="fadeInRight">
                    <!-- <p>
                        Checkout! How cool is that!
                    </p> -->
                    <div class="thumbnail-gallery">
                        <a class="img-thumbnail" href="<?= base_url('assets/foto-progres') ?>/progresA-1.png">
                            <img width="500" src="<?= base_url('assets/foto-progres') ?>/progresA-1.png">
                            <span class="zoom">
                                <i class="bx bx-search"></i>
                            </span>
                        </a>
                    </div>
                    <!-- <div class="tm-meta">
                        <span>
                            <i class="bx bx-user-circle"></i> By <a href="#">John Doe</a>
                        </span>
                        <span>
                            <i class="fas fa-tag"></i> <a href="#">Duis</a>, <a href="#">News</a>
                        </span>
                        <span>
                            <i class="fas fa-comments"></i> <a href="#">12 Comments</a>
                        </span>
                    </div> -->
                </div>
            </li>

            <li>
                <div class="tm-info">
                    <div class="tm-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <time class="tm-datetime" datetime="2023-09-08 16:13">
                        <div class="tm-datetime-date">1 Juni 2024</div>
                        <div class="tm-datetime-time">50%</div>
                    </time>
                </div>
                <div class="tm-box appear-animation" data-appear-animation="fadeInRight">
                    <div class="thumbnail-gallery">
                        <a class="img-thumbnail" href="<?= base_url('assets/foto-progres') ?>/progresA-2.png">
                            <img width="500" src="<?= base_url('assets/foto-progres') ?>/progresA-2.png">
                            <span class="zoom">
                                <i class="bx bx-search"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </li>


            <li>
                <div class="tm-info">
                    <div class="tm-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <time class="tm-datetime" datetime="2023-09-08 16:13">
                        <div class="tm-datetime-date">1 Desember 2024</div>
                        <div class="tm-datetime-time">100%</div>
                    </time>
                </div>
                <div class="tm-box appear-animation" data-appear-animation="fadeInRight">
                    <div class="thumbnail-gallery">
                        <a class="img-thumbnail" href="<?= base_url('assets/foto-progres') ?>/progresA-3.png">
                            <img width="500" src="<?= base_url('assets/foto-progres') ?>/progresA-3.png">
                            <span class="zoom">
                                <i class="bx bx-search"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </li>
        </ol>
    </div>
</div>