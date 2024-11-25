<div class="row">
    <div class="col-lg-4">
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
                            <h4 class="title">TOTAL PROYEK</h4>
                            <div class="info">
                                <strong class="amount">30</strong>
                                <!-- <span class="text-primary">(14 unread)</span> -->
                            </div>
                        </div>
                        <div class="summary-footer">
                            <!-- <a class="text-muted text-uppercase">(view all)</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="card card-featured-left card-featured-tertiary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-tertiary">
                            <i class="fas fa-check-to-slot"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">TOTAL PROYEK SELESAI</h4>
                            <div class="info">
                                <strong class="amount">20</strong>
                            </div>
                        </div>
                        <div class="summary-footer">
                            <!-- <a class="text-muted text-uppercase">(statement)</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="card card-featured-left card-featured-secondary mb-4">
            <div class="card-body">
                <div class="widget-summary">
                    <div class="widget-summary-col widget-summary-col-icon">
                        <div class="summary-icon bg-secondary">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                    <div class="widget-summary-col">
                        <div class="summary">
                            <h4 class="title">TOTAL PROYEK BELUM SELESAI</h4>
                            <div class="info">
                                <strong class="amount">10</strong>
                            </div>
                        </div>
                        <div class="summary-footer">
                            <!-- <a class="text-muted text-uppercase">(withdraw all)</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>


<!-- DATA PROYEK -->

<div class="row">
    <div class="col-lg-12">

        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">List Proyek</h2>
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
                                <a href="<?= base_url('kadin/beranda/detail') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class="fa-regular fa-eye"></i> Detail</a>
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
                                <a href="<?= base_url('kadin/beranda/detail') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class="fa-regular fa-eye"></i> Detail</a>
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
                                <a href="<?= base_url('kadin/beranda/detail') ?>" class="mb-1 mt-1 me-1 btn btn-xs btn-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail"><i class="fa-regular fa-eye"></i> Detail</a>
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