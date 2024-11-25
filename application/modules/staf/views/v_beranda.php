<!-- DATA PROYEK -->

<div class="row">
    <div class="col-lg-12">

        <section class="card card-featured card-featured-primary">
            <header class="card-header">
                <h2 class="card-title">List Proyek</h2>
				<br>
				<a href="<?= base_url('staf/proyek/tambah') ?>" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Tambah Protek"><i class="fas fa-plus"></i> Tambah Proyek</a>
			</header>
            <div class="card-body">

                <table class="table table-bordered table-striped mb-0" id="datatable-default">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Proyek</th>
                            <th>Bidang</th>
                            <th>Status</th>
                            <th style="width: 30%;">Progres</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        //foreach ($anggota as $key) :
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>Proyek A</td>
                            <td>Cipta Karya</td>
                            <td><span class="badge badge-success">SELESAI</span></td>
                            <td>
                                <div class="progress progress-xl progress-half-rounded m-0 mt-1 light">
                                    <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
                                        100%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="<?= base_url('staf/proyek/detail') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class="fa-regular fa-eye"></i> DETAIL</a>
                            </td>
                        </tr>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>Proyek B</td>
                            <td>Sumber Daya Air</td>
                            <td><span class="badge badge-warning">ON PROGRESS</span></td>
                            <td>
                                <div class="progress progress-xl progress-half-rounded m-0 mt-1 light">
                                    <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 30%;">
                                        30%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="<?= base_url('staf/proyek/detail') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class="fa-regular fa-eye"></i> DETAIL</a>
                                <a href="<?= base_url('staf/progres/tambah') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Tambah Progres Proyek"><i class="fa-solid fa-square-plus"></i> TAMBAH PROGRES</a>
                                <a href="<?= base_url('staf/proyek/edit') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="fa-solid fa-pen-to-square"></i> EDIT</a>
                            </td>
                        </tr>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>Proyek C</td>
                            <td>Bina Marga</td>
                            <td><span class="badge badge-warning">ON PROGRESS</span></td>
                            <td>
                                <div class="progress progress-xl progress-half-rounded m-0 mt-1 light">
                                    <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 70%;">
                                        70%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="<?= base_url('staf/proyek/detail') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class="fa-regular fa-eye"></i> DETAIL</a>
                                <a href="<?= base_url('staf/progres/tambah') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Tambah Progres Proyek"><i class="fa-solid fa-square-plus"></i> TAMBAH PROGRES</a>
                                <a href="<?= base_url('staf/proyek/edit') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="fa-solid fa-pen-to-square"></i> EDIT</a>
                            </td>
                        </tr>
                        <?php //endforeach
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>