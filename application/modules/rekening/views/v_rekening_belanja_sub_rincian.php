<div class="row">
    <div class="col-lg-12">

        <?= $this->session->flashdata('pesan'); ?>

        <form id="form" action="<?= base_url('rekening/rekening_belanja/insert_belanja_sub_rincian') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">Tambah <?= $title ?></h2>
                </header>
                <div class="card-body">

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2" for="textareaAutosize"><b>Nama <?= $title ?></b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="nama_rekening_belanja_sub_rincian" rows="3" id="textareaAutosize" data-plugin-textarea-autosize required></textarea>
                        </div>
                    </div>

                </div>
                <footer class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-default">Reset</button>
                </footer>
            </section>
        </form>
    </div>
</div>


<div class="row">
    <div class="col">
        <section class="card card-primary">
            <header class="card-header">
                <h2 class="card-title">Edit <?= $title ?></h2>
            </header>
            <div class="card-body">

                <table class="table table-bordered table-striped mb-0" id="datatable-default">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama <?= $title ?></th>
                            <th>Edit</th> <!-- | Hapus -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($rekening_belanja_sub_rincian as $key_rekening_belanja_sub_rincian) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_rekening_belanja_sub_rincian->nama_rekening_belanja_sub_rincian ?></td>
                                <td>
                                    <!-- <a href="#edit<?= $key_rekening_belanja_sub_rincian->id_rekening_belanja_sub_rincian ?>" class="mb-1 mt-1 me-1 modal-basic"><i class="fa-solid fa-gear"></i></a> -->
                                    <!-- <a href="#delete<?= $key_rekening_belanja_sub_rincian->id_rekening_belanja_sub_rincian ?>" class="mb-1 mt-1 me-1 modal-basic"><i class="fa-solid fa-trash"></i></a> -->
                                </td>
                            </tr>
                        <?php endforeach ?>

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- DELETE DATA -->
<?php foreach ($rekening_belanja_sub_rincian as $key) : ?>
    <div id="delete<?= $key->id_rekening_belanja_sub_rincian ?>" class="modal-block modal-header-color modal-block-danger mfp-hide">
        <form action="<?= base_url('rekening/rekening_belanja/delete_belanja_sub_rincian/' . $key->id_rekening_belanja_sub_rincian) ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menghapus?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Hapus Data</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <div class="form-group">
                            <label for="input"><b>Rincian</b></label>
                            <textarea name="input" class="form-control" rows="3" id="input" data-plugin-textarea-autosize disabled><?= $key->nama_rekening_belanja_sub_rincian ?></textarea>
                        </div>

                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>


<!-- EDIT DATA -->
<?php foreach ($rekening_belanja_sub_rincian as $key) : ?>
    <div id="edit<?= $key->id_rekening_belanja_sub_rincian ?>" class="modal-block modal-header-color modal-block-warning mfp-hide">
        <form action="<?= base_url('rekening/rekening_belanja/update_belanja_sub_rincian/' . $key->id_rekening_belanja_sub_rincian) ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk mengubah data?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Edit Data</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <div class="form-group">
                            <label for="input_nama"><b>Rincian</b></label>
                            <textarea name="input_nama" class="form-control" rows="3" id="input_nama" data-plugin-textarea-autosize required><?= $key->nama_rekening_belanja_sub_rincian ?></textarea>
                        </div>

                    </div>
                </div>
                <footer class="card-footer">
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-warning">Edit</button>
                            <button type="reset" class="btn btn-default modal-dismiss">Batal</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
<?php endforeach ?>