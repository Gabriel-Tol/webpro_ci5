<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?php echo base_url('admin/master-data-kategori');?>">Data Kategori</a></li>
            <li class="active">Edit Kategori</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Edit Kategori: <?php echo $data_kategori['nama_kategori'];?></h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">Form Edit Kategori</div>
                <div class="panel-body">
                    <form action="<?php echo base_url('admin/update-kategori');?>" method="post" class="form-horizontal">
                        <input type="hidden" name="id_kategori" value="<?php echo $data_kategori['id_kategori'];?>">
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Nama Kategori</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama_kategori" class="form-control" value="<?php echo $data_kategori['nama_kategori'];?>" required onkeypress="return goodchars(event, 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 -', this)">
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Perbarui</button>
                        <a href="<?php echo base_url('admin/master-data-kategori');?>" class="btn btn-default">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>