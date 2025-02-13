<div class="row">
    <div class="col-lg-12">

        <?= $this->session->flashdata('pesan'); ?>

        <form id="form" action="<?= base_url('rekening/rekening_belanja/insert_belanja') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">Tambah <?= $title ?></h2>
                </header>
                <div class="card-body">

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Kode <?= $title ?></b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <input type="text" name="kode_rekening_belanja" class="form-control" required autofocus>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2" for="textareaAutosize"><b>Nama Belanja</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="nama_rekening_belanja" rows="3" id="textareaAutosize" data-plugin-textarea-autosize required></textarea>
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
                            <th>Kode Rekening</th>
                            <th>Nama Belanja</th>
                            <th>Edit</th> <!-- | Hapus -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($rekening_belanja as $key_rekening_belanja) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_rekening_belanja->kode_rekening_belanja ?></td>
                                <td><?= $key_rekening_belanja->nama_rekening_belanja ?></td>
                                <td>
                                    <!-- <a href="#edit<?= $key_rekening_belanja->id_rekening_belanja ?>" class="mb-1 mt-1 me-1 modal-basic"><i class="fa-solid fa-gear"></i></a> -->
                                    <!-- <a href="#delete<?= $key_rekening_belanja->id_rekening_belanja ?>" class="mb-1 mt-1 me-1 modal-basic"><i class="fa-solid fa-trash"></i></a> -->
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
<?php foreach ($rekening_belanja as $key) : ?>
    <div id="delete<?= $key->id_rekening_belanja ?>" class="modal-block modal-header-color modal-block-danger mfp-hide">
        <form action="<?= base_url('rekening/rekening_belanja/delete_belanja/' . $key->id_rekening_belanja) ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menghapus?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Hapus Data</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <div class="form-group">
                            <label for="input_kode"><b>Kode Rekening Belanja</b></label>
                            <input type="text" name="input_kode" class="form-control" id="input_kode" value="<?= $key->kode_rekening_belanja ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label for="input_nama"><b>Nama Belanja</b></label>
                            <textarea name="input_nama" class="form-control" rows="3" id="input_nama" data-plugin-textarea-autosize disabled><?= $key->nama_rekening_belanja ?></textarea>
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
<?php foreach ($rekening_belanja as $key) : ?>
    <div id="edit<?= $key->id_rekening_belanja ?>" class="modal-block modal-header-color modal-block-warning mfp-hide">
        <form action="<?= base_url('rekening/rekening_belanja/update_belanja/' . $key->id_rekening_belanja) ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk mengubah data?');">
            <section class="card">
                <header class="card-header">
                    <h2 class="card-title">Edit Data</h2>
                </header>
                <div class="card-body">
                    <div class="modal-wrapper">

                        <div class="form-group">
                            <label for="input_kode"><b>Kode Rekening Belanja</b></label>
                            <input type="text" name="input_kode" class="form-control" id="input_kode" value="<?= $key->kode_rekening_belanja ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="input_nama"><b>Nama Belanja</b></label>
                            <textarea name="input_nama" class="form-control" rows="3" id="input_nama" data-plugin-textarea-autosize required><?= $key->nama_rekening_belanja ?></textarea>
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