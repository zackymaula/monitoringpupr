<div class="row">
    <div class="col-lg-12">
        <form id="form" action="#" class="form-horizontal" method="POST" onsubmit="return confirm('Yakin untuk menyimpan data?');">
            <section class="card card-warning">
                <header class="card-header">
                    <h2 class="card-title"><?= $title ?></h2>
                </header>
                <div class="card-body">

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Nama Proyek</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <input type="text" name="proyek_nama" class="form-control" required autofocus>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2" for="textareaAutosize"><b>Lokasi</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <textarea class="form-control" rows="3" id="textareaAutosize" data-plugin-textarea-autosize required></textarea>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Bidang</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <select class="form-control mb-3">
                                <option>Cipta Karya</option>
                                <option>Sumber Daya Air</option>
                                <option>Bina Marga</option>
                                <option>Tata Ruang</option>
                                <option>Sekretariat</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>PIC</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <input type="text" name="tgl_pinjaman" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Periode</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <div class="input-daterange input-group" data-plugin-datepicker>
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <input type="text" class="form-control" name="start" required>
                                <span class="input-group-text border-start-0 border-end-0 rounded-0">
                                    <b>s/d</b>
                                </span>
                                <input type="text" class="form-control" name="end" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Perencanaan</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="input-append">
                                    <div class="uneditable-input">
                                        <i class="fas fa-file fileupload-exists"></i>
                                        <span class="fileupload-preview"></span>
                                    </div>
                                    <span class="btn btn-default btn-file">
                                        <span class="fileupload-exists">Ganti</span>
                                        <span class="fileupload-new">Pilih file</span>
                                        <input type="file" required/>
                                    </span>
                                    <a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Hapus</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Fisik</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="input-append">
                                    <div class="uneditable-input">
                                        <i class="fas fa-file fileupload-exists"></i>
                                        <span class="fileupload-preview"></span>
                                    </div>
                                    <span class="btn btn-default btn-file">
                                        <span class="fileupload-exists">Ganti</span>
                                        <span class="fileupload-new">Pilih file</span>
                                        <input type="file" required/>
                                    </span>
                                    <a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Hapus</a>
                                </div>
                            </div>    
                        </div>
                    </div>

                    <div class="form-group row pb-3">
                        <label class="col-sm-3 control-label text-sm-end pt-2"><b>Dokumen Pengawasan</b> <span class="required">*</span></label>
                        <div class="col-sm-6">
                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="input-append">
                                    <div class="uneditable-input">
                                        <i class="fas fa-file fileupload-exists"></i>
                                        <span class="fileupload-preview"></span>
                                    </div>
                                    <span class="btn btn-default btn-file">
                                        <span class="fileupload-exists">Ganti</span>
                                        <span class="fileupload-new">Pilih file</span>
                                        <input type="file" required/>
                                    </span>
                                    <a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Hapus</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <footer class="card-footer text-end">
                    <button type="submit" class="btn btn-warning">Edit & Simpan</button>
                    <button type="reset" class="btn btn-default">Reset</button>
                </footer>
            </section>
        </form>
    </div>
</div>