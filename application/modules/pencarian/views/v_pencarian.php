<div class="col-lg-12">
    <div class="tabs">
        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item active">
                <a class="nav-link active" data-bs-target="#popular10" href="#popular10" data-bs-toggle="tab" class="text-center">
                    <h3><i class="fas fa-search"></i> PENCARIAN SEMUA DATA</h3>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-target="#recent10" href="#recent10" data-bs-toggle="tab" class="text-center">
                    <h3><i class="fas fa-search"></i> PENCARIAN PER SUB KEGIATAN</h3>
                </a>
            </li>
        </ul>
        <div class="tab-content">

            <div id="popular10" class="tab-pane active">

                <div class="row">
                    <div class="col">
                        <section class="card card-primary">
                            <!-- <header class="card-header">
                                <h2 class="card-title">PENCARIAN SEMUA DATA</h2>
                            </header> -->
                            <div class="card-body">

                                <form>
                                    <!-- <h3>FILTER</h3> -->
                                    <div class="row form-group pb-3">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="col-form-label" for="FilterTahun"><b>Pilih Tahun</b></label>
                                                <select data-plugin-selectTwo class="form-control input-sm" id="FilterTahun" name="FilterTahun">
                                                    <option value="">Semua</option>
                                                    <option value="2023">2023</option>
                                                    <option value="2024">2024</option>
                                                    <option value="2025">2025</option>
                                                    <option value="2026">2026</option>
                                                    <option value="2027">2027</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="col-form-label" for="FilterNamaBidang"><b>Pilih Bidang</b></label>
                                                <select data-plugin-selectTwo class="form-control input-sm" name="FilterNamaBidang" id="FilterNamaBidang">
                                                    <option value="">Semua</option>
                                                    <?php foreach ($bidang as $key_bidang) : ?>
                                                        <option value="<?= $key_bidang->nama_bidang ?>"><?= $key_bidang->nama_bidang ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="col-form-label" for="FilterPengguna"><b>Pilih PPTK</b></label>
                                                <select data-plugin-selectTwo class="form-control input-sm" name="FilterPengguna" id="FilterPengguna">
                                                    <option value="">Semua</option>
                                                    <?php foreach ($pengguna as $key_pengguna) : ?>
                                                        <option value="<?= $key_pengguna->nip ?>"><?= $key_pengguna->nip ?> - <?= $key_pengguna->nama ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row form-group pb-3">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label class="col-form-label" for="FilterSubKegiatan"><b>Pilih Sub Kegiatan</b></label>
                                                <select data-plugin-selectTwo class="form-control input-sm" name="FilterSubKegiatan" id="FilterSubKegiatan">
                                                    <option value="">Semua</option>
                                                    <?php foreach ($rekening_kegiatan_sub as $key_rekening_kegiatan_sub) : ?>
                                                        <option value="<?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?>">
                                                            <b><?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?></b> -
                                                            <?= $key_rekening_kegiatan_sub->nama_rekening_kegiatan_sub ?>
                                                        </option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label class="col-form-label" for="FilterBelanja"><b>Pilih Belanja</b></label>
                                                <select data-plugin-selectTwo class="form-control input-sm" name="FilterBelanja" id="FilterBelanja">
                                                    <option value="">Semua</option>
                                                    <?php foreach ($rekening_belanja as $key_rekening_belanja) : ?>
                                                        <option value="<?= $key_rekening_belanja->kode_rekening_belanja ?>">
                                                            <?= $key_rekening_belanja->kode_rekening_belanja ?> -
                                                            <?= $key_rekening_belanja->nama_rekening_belanja ?>
                                                        </option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                </form>
                                <br>

                                <!-- <hr> -->
                                <!-- LOAD DATA SEMUANYA PAKAI SERVERSIDE -->
                                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="data_pencarian_seluruhnya">

                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>BIDANG</th>
                                            <th>NIP PPTK</th>
                                            <th>NAMA PPTK</th>
                                            <th>KODE REKENING PROGRAM</th>
                                            <th>NAMA PROGRAM</th>
                                            <th>KODE REKENING KEGIATAN</th>
                                            <th>NAMA KEGIATAN</th>
                                            <th>KODE REKENING SUB KEGIATAN</th>
                                            <th>NAMA SUB KEGIATAN</th>
                                            <th>KODE REKENING BELANJA</th>
                                            <th>NAMA BELANJA</th>
                                            <th>SUB BELANJA</th>
                                            <th>RINCIAN</th>
                                            <th>SPESIFIKASI</th>
                                            <th>TAHUN</th>
                                            <th>ANGGARAN</th>
                                            <th>JANUARI</th>
                                            <th>FEBRUARI</th>
                                            <th>MARET</th>
                                            <th>APRIL</th>
                                            <th>MEI</th>
                                            <th>JUNI</th>
                                            <th>JULI</th>
                                            <th>AGUSTUS</th>
                                            <th>SEPTEMBER</th>
                                            <th>OKTOBER</th>
                                            <th>NOVEMBER</th>
                                            <th>DESEMBER</th>
                                            <th>TOTAL REALISASI</th>
                                            <th>SISA ANGGARAN</th>
                                            <th>NILAI KONTRAK</th>
                                            <th>NOMOR SPK</th>
                                            <th>TANGGAL SPK</th>
                                            <th>NOMOR SPMK</th>
                                            <th>TANGGAL SPMK</th>
                                            <th>TANGGAL AKHIR SPMK</th>
                                            <th>WAKTU PENGERJAAN</th>
                                            <th>NAMA CV</th>
                                            <th>ALAMAT CV</th>
                                            <th>NOMOR BAST</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </section>
                    </div>
                </div>

            </div>


            <div id="recent10" class="tab-pane">

                <div class="row">
                    <div class="col">
                        <section class="card card-primary">
                            <!-- <header class="card-header">
                                <h2 class="card-title">PENCARIAN PER SUB KEGIATAN</h2>
                            </header> -->
                            <div class="card-body">

                                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-default">

                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>BIDANG</th>
                                            <th>PPTK</th>
                                            <th>PROGRAM</th>
                                            <th>KEGIATAN</th>
                                            <th>SUB KEGIATAN</th>
                                            <th>ANGGARAN</th>
                                            <th>REALISASI</th>
                                            <th>SISA ANGGARAN</th>
                                            <th>TAHUN</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $no = 0;
                                        foreach ($list_kegiatan_sub as $key_kegiatan_sub) :
                                            $no++; ?>
                                            <tr>
                                                <td><?= $no ?></td>
                                                <td><?= $key_kegiatan_sub->nama_bidang ?></td>
                                                <td>
                                                    <b><i><?= $key_kegiatan_sub->nama ?></i></b>
                                                    <br><?= $key_kegiatan_sub->nip ?>
                                                </td>
                                                <td>
                                                    <b><i><?= $key_kegiatan_sub->kode_rekening_program ?></i></b>
                                                    <br><?= $key_kegiatan_sub->nama_rekening_program ?>
                                                </td>
                                                <td>
                                                    <b><i><?= $key_kegiatan_sub->kode_rekening_kegiatan ?></i></b>
                                                    <br><?= $key_kegiatan_sub->nama_rekening_kegiatan ?>
                                                </td>
                                                <td>
                                                    <b><i><?= $key_kegiatan_sub->kode_rekening_kegiatan_sub ?></i></b>
                                                    <br><?= $key_kegiatan_sub->nama_rekening_kegiatan_sub ?>
                                                </td>
                                                <td><?= "Rp " . number_format($key_kegiatan_sub->total_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></td>
                                                <td><?= "Rp " . number_format($key_kegiatan_sub->total_realisasi_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></td>
                                                <td><?= "Rp " . number_format($key_kegiatan_sub->total_sisa_rekening_kegiatan_sub, 0, ",", ".") . ",-"  ?></td>
                                                <td><?= $key_kegiatan_sub->tahun ?></td>
                                                <td><a href="<?= base_url('pencarian/sub_kegiatan_detail/') .
                                                                    $key_kegiatan_sub->id_bidang . '-' .
                                                                    $key_kegiatan_sub->id_rekening_program . '-' .
                                                                    $key_kegiatan_sub->id_rekening_kegiatan . '-' .
                                                                    $key_kegiatan_sub->id_rekening_kegiatan_sub . '-' .
                                                                    $key_kegiatan_sub->tahun ?>"><i class="fa-solid fa-eye"></i></a></td> <!-- | <a href="#"><i class="fa-solid fa-trash"></i></a> -->
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>