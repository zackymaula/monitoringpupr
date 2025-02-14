<div class="row">
    <div class="col-lg-12">

        <?= $this->session->flashdata('pesan'); ?>

        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">DETAIL PROGRES KONTRUKSI</h2>
                </header>
                <div class="card-body">

                    <!-- <th>BIDANG</th>
                    <th>NAMA PAKET</th>
                    <th>METODE PEMILIHAN</th>
                    <th>NAMA KONTRAKTOR</th>
                    <th>NAMA KONSULTAN PENGAWAS</th>
                    <th>NILAI KONTRAK</th>
                    <th>WAKTU PENGERJAAN</th>
                    <th>SPMK MULAI</th>
                    <th>SPMK SELESAI</th>
                    <th>TAHUN</th>
                    <th>STATUS PROGRES</th> -->

                    <?php foreach ($list_data_kontruksi_paket_detail as $key_data_kontruksi_paket_detail) : ?>

                        <div class="form-group row pb-12">
                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nama Paket</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->nama_paket ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Bidang</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->nama_bidang ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Metode Pemilihan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->metode_pemilihan ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nama Kontraktor</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->cv_kontraktor ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nama Konsultan Pengawas</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->cv_pengawas ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Nilai Kontran</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= "Rp " . number_format($key_data_kontruksi_paket_detail->nilai_kontrak_kontruksi, 0, ",", ".") . ",-"  ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Waktu Pengerjaan</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->jangka_waktu ?> Hari</p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Tanggal SPMK</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->tanggal_spmk_mulai ?> - <?= $key_data_kontruksi_paket_detail->tanggal_spmk_selesai ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Tahun</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?= $key_data_kontruksi_paket_detail->tahun_kontruksi ?></p>
                            </div>

                            <label class="col-lg-2 control-label text-lg-end pt-1"><b>Status Progres</b></label>
                            <div class="col-lg-10">
                                <p class="form-control-static mb-0"><?php if ($key_data_kontruksi_paket_detail->status_progres == 'Selesai') { ?>
                                        <span class="badge badge-success"><?= $key_data_kontruksi_paket_detail->status_progres ?></span>
                                    <?php } else { ?>
                                        <span class="badge badge-danger"><?= $key_data_kontruksi_paket_detail->status_progres ?></span>
                                    <?php } ?>
                                </p>
                            </div>
                        </div>

                    <?php
                        break;
                    endforeach;
                    ?>
                </div>
            </section>
        </form>
    </div>
</div>