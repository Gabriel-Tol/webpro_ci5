<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?php echo base_url('admin/master-data-admin');?>">Data Admin</a></li>
            <li class="active">Edit Admin</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Edit Admin: <?php echo $data_admin['nama_admin'];?></h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">Form Edit Admin</div>
                <div class="panel-body">
                    <form action="<?php echo base_url('admin/update-admin');?>" method="post" class="form-horizontal" autocomplete="off">
                        <input type="hidden" name="id_admin" value="<?php echo $data_admin['id_admin'];?>">

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Nama Admin</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama_admin" class="form-control" value="<?php echo $data_admin['nama_admin'];?>" required onkeypress="return goodchars(event, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ \'`', this)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Username</label>
                            <div class="col-sm-9">
                                <input type="text" name="username_admin" class="form-control" value="<?php echo $data_admin['username_admin'];?>" required onkeypress="return goodchars(event, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789_', this)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Password <small>(Kosongkan jika tidak ingin mengubah)</small></label>
                            <div class="col-sm-9">
                                <input type="password" name="password_admin" class="form-control" placeholder="Biarkan kosong jika tidak diubah">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Akses Level</label>
                            <div class="col-sm-9">
                                <select name="akses_level" class="form-control" required>
                                    <option value="2" <?php echo ($data_admin['akses_level'] == '2') ? 'selected' : ''; ?>>Kepala Perpustakaan</option>
                                    <option value="3" <?php echo ($data_admin['akses_level'] == '3') ? 'selected' : ''; ?>>Admin Perpustakaan</option>
                                </select>
                            </div>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Perbarui</button>
                        <a href="<?php echo base_url('admin/master-data-admin');?>" class="btn btn-default">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>