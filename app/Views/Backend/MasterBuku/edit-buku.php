<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?php echo base_url('admin/master-data-buku');?>">Data Buku</a></li>
            <li class="active">Edit Buku</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Edit Buku: <?php echo $data_buku['judul_buku'];?></h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel-heading">Form Edit Buku</div>
                <div class="panel-body">
                    <form action="<?php echo base_url('admin/update-buku');?>" method="post" enctype="multipart/form-data" class="form-horizontal" autocomplete="off">
                        <input type="hidden" name="id_buku" value="<?php echo $data_buku['id_buku'];?>">
                        <input type="hidden" name="old_cover" value="<?php echo $data_buku['cover_buku'];?>">
                        <input type="hidden" name="old_e_book" value="<?php echo $data_buku['e_book'];?>">

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Judul Buku</label>
                            <div class="col-sm-9">
                                <input type="text" name="judul_buku" class="form-control" value="<?php echo $data_buku['judul_buku'];?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Pengarang</label>
                            <div class="col-sm-9">
                                <input type="text" name="pengarang" class="form-control" value="<?php echo $data_buku['pengarang'];?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Penerbit</label>
                            <div class="col-sm-9">
                                <input type="text" name="penerbit" class="form-control" value="<?php echo $data_buku['penerbit'];?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Tahun</label>
                            <div class="col-sm-9">
                                <input type="text" name="tahun" class="form-control" value="<?php echo $data_buku['tahun'];?>" required onkeypress="return goodchars(event, '0123456789', this)" maxlength="4">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Jumlah Eksemplar</label>
                            <div class="col-sm-9">
                                <input type="number" name="jumlah_eksemplar" class="form-control" value="<?php echo $data_buku['jumlah_eksemplar'];?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Kategori</label>
                            <div class="col-sm-9">
                                <select name="id_kategori" class="form-control" required>
                                    <?php foreach($data_kategori as $kat): ?>
                                    <option value="<?php echo $kat['id_kategori'];?>" <?php echo ($data_buku['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>><?php echo $kat['nama_kategori'];?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Keterangan</label>
                            <div class="col-sm-9">
                                <textarea name="keterangan" class="form-control" rows="3"><?php echo $data_buku['keterangan'];?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Rak</label>
                            <div class="col-sm-9">
                                <select name="id_rak" class="form-control" required>
                                    <?php foreach($data_rak as $rak): ?>
                                    <option value="<?php echo $rak['id_rak'];?>" <?php echo ($data_buku['id_rak'] == $rak['id_rak']) ? 'selected' : ''; ?>><?php echo $rak['nama_rak'];?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Cover Saat Ini</label>
                            <div class="col-sm-9">
                                <img src="<?php echo base_url('Assets/CoverBuku/'.$data_buku['cover_buku']);?>" width="100"><br>
                                <small>Kosongkan jika tidak ingin mengubah cover</small>
                                <input type="file" name="cover_buku" class="form-control" style="margin-top:5px;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">E-Book Saat Ini</label>
                            <div class="col-sm-9">
                                <a href="<?php echo base_url('Assets/E-Book/'.$data_buku['e_book']);?>" target="_blank"><?php echo $data_buku['e_book'];?></a><br>
                                <div style="margin-top:10px; max-height:500px; overflow-y:auto; border:1px solid #ddd; padding:10px;">
                                    <embed src="<?php echo base_url('Assets/E-Book/'.$data_buku['e_book']);?>" type="application/pdf" width="100%" height="400px" />
                                </div>
                                <small>Kosongkan jika tidak ingin mengubah e-book</small>
                                <input type="file" name="e_book" class="form-control" style="margin-top:5px;">
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Perbarui</button>
                        <a href="<?php echo base_url('admin/master-data-buku');?>" class="btn btn-default">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>