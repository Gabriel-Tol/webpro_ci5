<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?php echo base_url('admin/master-data-buku');?>">Data Buku</a></li>
            <li class="active">Input Buku</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Input Data Buku</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel-heading">Form Input Buku</div>
                <div class="panel-body">
                    <form action="<?php echo base_url('admin/simpan-buku');?>" method="post" enctype="multipart/form-data" class="form-horizontal" autocomplete="off">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Judul Buku</label>
                            <div class="col-sm-9">
                                <input type="text" name="judul_buku" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Pengarang</label>
                            <div class="col-sm-9">
                                <input type="text" name="pengarang" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Penerbit</label>
                            <div class="col-sm-9">
                                <input type="text" name="penerbit" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Tahun</label>
                            <div class="col-sm-9">
                                <input type="text" name="tahun" class="form-control" required onkeypress="return goodchars(event, '0123456789', this)" maxlength="4">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Jumlah Eksemplar</label>
                            <div class="col-sm-9">
                                <input type="number" name="jumlah_eksemplar" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Kategori</label>
                            <div class="col-sm-9">
                                <select name="id_kategori" class="form-control" required>
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    <?php foreach($data_kategori as $kat): ?>
                                    <option value="<?php echo $kat['id_kategori'];?>"><?php echo $kat['nama_kategori'];?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Keterangan</label>
                            <div class="col-sm-9">
                                <textarea name="keterangan" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Rak</label>
                            <div class="col-sm-9">
                                <select name="id_rak" class="form-control" required>
                                    <option value="" selected disabled>-- Pilih Rak --</option>
                                    <?php foreach($data_rak as $rak): ?>
                                    <option value="<?php echo $rak['id_rak'];?>"><?php echo $rak['nama_rak'];?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Cover Buku (jpg/png)</label>
                            <div class="col-sm-9">
                                <input type="file" name="cover_buku" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">E-Book (pdf)</label>
                            <div class="col-sm-9">
                                <input type="file" name="e_book" class="form-control" required>
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Simpan</button>
                        <a href="<?php echo base_url('admin/master-data-buku');?>" class="btn btn-default">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>