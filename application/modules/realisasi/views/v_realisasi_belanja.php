<div class="row">
    <div class="col-lg-12">
        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">Belanja</h2>
                </header>
                <div class="card-body">
                    <div class="form-group row pb-4">
                        <label class="col-lg-2 control-label text-lg-end pt-1"><b>Tahun</b></label>
                        <div class="col-lg-10">
                            <p class="form-control-static mb-0">2024</p>
                        </div>
                    </div>
                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Kode Rekening Belanja</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="-" class="form-control" readonly="readonly" value="5.1.02.01.01.0001">
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Belanja</b></label>
                        <div class="col-sm-6">
                            <input type="text" name="-" class="form-control" readonly="readonly" value="Belanja Bahan-Bahan Bangunan dan Konstruksi">
                        </div>
                    </div>

                </div>
            </section>
        </form>
    </div>
</div>


<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Rincian Realisasi Belanja</h2>
            </header>
            <div class="card-body">

                <table class="table table-bordered table-striped mb-0" id="datatable-default">
                    <thead>
                        <tr>
                            <th rowspan="2">NO</th>
                            <th rowspan="2">NAMA</th>
                            <th rowspan="2">RINCIAN</th>
                            <th colspan="12" style="text-align: center;">REALISASI</th>
                            <!-- <th rowspan="2">EDIT</th> -->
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
                            <b><i>Catatan : Silahkan klik pada angka realisasi untuk mengubah nominal realisasi</i></b>
                        </tr>
                        <?php
                        $no = 0;
                        foreach ($realisasi_belanja as $key_realisasi_belanja) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_realisasi_belanja->nama_rekening_belanja_sub ?></td>
                                <td><?= $key_realisasi_belanja->nama_rekening_belanja_sub_rincian ?><br>
                                    <i>Spesifikasi : <?= $key_realisasi_belanja->spesifikasi ?> </i>
                                </td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_1 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_1, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_2 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_2, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_3 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_3, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_4 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_4, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_5 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_5, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_6 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_6, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_7 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_7, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_8 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_8, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_9 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_9, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_10 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_10, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_11 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_11, 0, ",", ".") . ",-"  ?></a></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja_rincian/') . $key_realisasi_belanja->bulan_12 ?>"><?= "Rp " . number_format($key_realisasi_belanja->nominal_bulan_12, 0, ",", ".") . ",-"  ?></a></td>
                                <!-- <td><a href="#"><i class="fa-solid fa-gear"></i></a></td> -->
                            </tr>
                        <?php endforeach ?>

                        <!-- <tr>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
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
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_detail') ?>"><i class="fa-solid fa-gear"></i></a></td>
                        </tr> -->

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>