<div class="row">
    <div class="col-lg-12">

        <?= $this->session->flashdata('pesan'); ?>

        <form id="form" action="<?= base_url('rekening/rekening_kegiatan_sub/insert') ?>" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-primary">
                <header class="card-header">
                    <h2 class="card-title">Tambah <?= $title ?></h2>
                </header>
                <div class="card-body">

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Kode <?= $title ?></b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <input type="text" name="kode_rekening_kegiatan_sub" class="form-control" required autofocus>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2" for="textareaAutosize"><b>Nama Sub Kegiatan</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <textarea class="form-control" name="nama_rekening_kegiatan_sub" rows="3" id="textareaAutosize" data-plugin-textarea-autosize required></textarea>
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
                            <th>Nama Sub Kegiatan</th>
                            <th>Edit | Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 0;
                        foreach ($rekening_kegiatan_sub as $key_rekening_kegiatan_sub) :
                            $no++; ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= $key_rekening_kegiatan_sub->kode_rekening_kegiatan_sub ?></td>
                                <td><?= $key_rekening_kegiatan_sub->nama_rekening_kegiatan_sub ?></td>
                                <td><a href="#"><i class="fa-solid fa-gear"></i></a> | <a href="#"><i class="fa-solid fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach ?>

                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>