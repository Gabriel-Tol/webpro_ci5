<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Transaksi Peminjaman - Step 1</li>
        </ol>
    </div>
    <div class="row">
        <div class="col-lg-12"><h1 class="page-header">Pilih Anggota</h1></div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-body">
                    <form action="<?php echo base_url('admin/proses-peminjaman-step1');?>" method="post" class="form-horizontal">
                        <div class="form-group">
                            <label class="col-sm-4 control-label">ID Anggota</label>
                            <div class="col-sm-8">
                                <input type="text" name="id_anggota" class="form-control" placeholder="Masukkan ID Anggota" required autofocus>
                            </div>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary">Lanjut <span class="glyphicon glyphicon-arrow-right"></span></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>