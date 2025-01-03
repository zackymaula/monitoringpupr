<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title"><?= $title ?></h2>
            </header>
            <div class="card-body">

                <table class="table table-responsive-lg table-bordered table-striped table-sm mb-0" id="datatable-tabletools">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>BIDANG</th>
                            <th>PROGRAM</th>
                            <th>KEGIATAN</th>
                            <th>SUB KEGIATAN</th>
                            <th>BELANJA</th>
                            <th>TAHUN</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <!-- <tbody> -->
                    <!-- <tr>
                            <td>1</td>
                            <td>1.03.02</td>
                            <td>PROGRAM PENGELOLAAN SUMBER DAYA AIR (SDA)</td>
                            <td>6.000.000.000</td>
                            <td>6.000.000.000</td>
                            <td></td>
                        </tr> -->
                    <!-- <tr>
                            <td>5</td>
                            <td>5.2.04.02.04.0005</td>
                            <td>Belanja Modal Bangunan Pengaman Pengamanan Sungai/Pantai</td>
                            <td>6.000.000.000</td>
                            <td>6.000.000.000</td>
                            <td><a href="<?php echo base_url('realisasi/edit_realisasi_belanja_modal') ?>"><i class="fa-solid fa-gear"></i></a></td>
                        </tr> -->

                    <!-- </tbody> -->

                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($anggaran_detail as $key_anggaran_detail) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_anggaran_detail->nama_bidang ?></td>
                                <td>
                                    <b><i><?= $key_anggaran_detail->kode_rekening_program ?></i></b>
                                    <br>
                                    <?= $key_anggaran_detail->nama_rekening_program ?>
                                </td>
                                <td>
                                    <b><i><?= $key_anggaran_detail->kode_rekening_kegiatan ?></i></b>
                                    <br><?= $key_anggaran_detail->nama_rekening_kegiatan ?>
                                </td>
                                <td>
                                    <b><i><?= $key_anggaran_detail->kode_rekening_kegiatan_sub ?></i></b>
                                    <br><?= $key_anggaran_detail->nama_rekening_kegiatan_sub ?>
                                </td>
                                <td>
                                    <b><i><?= $key_anggaran_detail->kode_rekening_belanja ?></i></b>
                                    <br><?= $key_anggaran_detail->nama_rekening_belanja ?>
                                </td>
                                <td><?= $key_anggaran_detail->tahun ?></td>
                                <td><a href="<?= base_url('realisasi/edit_realisasi_belanja/') .
                                                    $key_anggaran_detail->id_bidang . '-' .
                                                    $key_anggaran_detail->id_rekening_program . '-' .
                                                    $key_anggaran_detail->id_rekening_kegiatan . '-' .
                                                    $key_anggaran_detail->id_rekening_kegiatan_sub . '-' .
                                                    $key_anggaran_detail->id_rekening_belanja . '-' .
                                                    $key_anggaran_detail->tahun ?>"><i class="fa-solid fa-gear"></i></a></td> <!-- | <a href="#"><i class="fa-solid fa-trash"></i></a> -->
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>