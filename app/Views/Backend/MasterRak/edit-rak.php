<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?php echo base_url('admin/master-data-rak');?>">Data Rak</a></li>
            <li class="active">Edit Rak</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Edit Rak: <?php echo $data_rak['nama_rak'];?></h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">Form Edit Rak</div>
                <div class="panel-body">
                    <form action="<?php echo base_url('admin/update-rak');?>" method="post" class="form-horizontal">
                        <input type="hidden" name="id_rak" value="<?php echo $data_rak['id_rak'];?>">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Nama Rak</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama_rak" class="form-control" value="<?php echo $data_rak['nama_rak'];?>" required onkeypress="return goodchars(event, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 -', this)">
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Perbarui</button>
                        <a href="<?php echo base_url('admin/master-data-rak');?>" class="btn btn-default">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>