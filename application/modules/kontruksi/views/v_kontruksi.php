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
                            <th>NAMA PAKET</th>
                            <th>METODE PEMILIHAN</th>
                            <th>NAMA KONTRAKTOR</th>
                            <th>NAMA KONSULTAN PENGAWAS</th>
                            <th>NILAI KONTRAK</th>
                            <th>WAKTU PENGERJAAN</th>
                            <th>SPMK MULAI</th>
                            <th>SPMK SELESAI</th>
                            <th>TAHUN</th>
                            <th>STATUS PROGRES</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($list_data_kontruksi_paket as $key_data_kontruksi_paket) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_data_kontruksi_paket->nama_bidang ?></td>
                                <td><?= $key_data_kontruksi_paket->nama_paket ?></td>
                                <td><?= $key_data_kontruksi_paket->metode_pemilihan ?></td>
                                <td><?= $key_data_kontruksi_paket->cv_kontraktor ?></td>
                                <td><?= $key_data_kontruksi_paket->cv_pengawas ?></td>
                                <td><?= "Rp " . number_format($key_data_kontruksi_paket->nilai_kontrak_kontruksi, 0, ",", ".") . ",-"  ?></td>
                                <td><?= $key_data_kontruksi_paket->jangka_waktu ?> Hari</td>
                                <td><?= $key_data_kontruksi_paket->tanggal_spmk_mulai ?></td>
                                <td><?= $key_data_kontruksi_paket->tanggal_spmk_selesai ?></td>
                                <td><?= $key_data_kontruksi_paket->tahun_kontruksi ?></td>
                                <td>
                                    <?php if ($key_data_kontruksi_paket->status_progres == 'Selesai') { ?>
                                        <span class="badge badge-success"><?= $key_data_kontruksi_paket->status_progres ?></span>
                                    <?php } else { ?>
                                        <span class="badge badge-danger"><?= $key_data_kontruksi_paket->status_progres ?></span>
                                    <?php } ?>

                                </td>
                                <td><a href="<?= base_url('kontruksi/detail/') . $key_data_kontruksi_paket->id_kontruksi_paket ?>"><i class="fa-solid fa-eye"></i></a></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>