<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?php echo base_url('admin/master-data-anggota');?>">Data Anggota</a></li>
            <li class="active">Edit Anggota</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Edit Anggota: <?php echo $data_anggota['nama_anggota'];?></h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">Form Edit Anggota</div>
                <div class="panel-body">
                    <form action="<?php echo base_url('admin/update-anggota');?>" method="post" class="form-horizontal" autocomplete="off">
                        <input type="hidden" name="id_anggota" value="<?php echo $data_anggota['id_anggota'];?>">

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Nama Anggota</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama_anggota" class="form-control" value="<?php echo $data_anggota['nama_anggota'];?>" required onkeypress="return goodchars(event, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ \'`', this)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Jenis Kelamin</label>
                            <div class="col-sm-9">
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="L" <?php echo ($data_anggota['jenis_kelamin'] == 'L') ? 'selected' : '';?>>Laki-laki</option>
                                    <option value="P" <?php echo ($data_anggota['jenis_kelamin'] == 'P') ? 'selected' : '';?>>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">No. Telepon</label>
                            <div class="col-sm-9">
                                <input type="text" name="no_tlp" class="form-control" value="<?php echo $data_anggota['no_tlp'];?>" onkeypress="return goodchars(event, '0123456789', this)" maxlength="20">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Alamat</label>
                            <div class="col-sm-9">
                                <textarea name="alamat" class="form-control" rows="3" required><?php echo $data_anggota['alamat'];?></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Email</label>
                            <div class="col-sm-9">
                                <input type="email" name="email" class="form-control" value="<?php echo $data_anggota['email'];?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Password <small>(Kosongkan jika tidak ingin mengubah)</small></label>
                            <div class="col-sm-9">
                                <input type="password" name="password_anggota" class="form-control" placeholder="Biarkan kosong jika tidak diubah">
                            </div>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Perbarui</button>
                        <a href="<?php echo base_url('admin/master-data-anggota');?>" class="btn btn-default">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>