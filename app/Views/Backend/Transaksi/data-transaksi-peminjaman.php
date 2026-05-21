<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Data Transaksi Peminjaman</li>
        </ol>
    </div>
    <div class="row">
        <div class="col-lg-12"><h1 class="page-header">Data Transaksi Peminjaman</h1></div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <table data-toggle="table" data-search="true" data-pagination="true">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Peminjaman</th>
                                <th>Anggota</th>
                                <th>Tgl Pinjam</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0;
                            foreach($dataPeminjaman as $row): ?>
                            <tr>
                                <td><?php echo $no=$no+1;?></td>
                                <td><?php echo $row['no_peminjaman'];?></td>
                                <td><?php echo $row['nama_anggota'];?></td>
                                <td><?php echo $row['tgl_pinjam'];?></td>
                                <td><?php echo $row['total_pinjam'];?></td>
                                <td><?php echo $row['status_transaksi'];?></td>
                                <td>
                                    <a href="<?php echo base_url('admin/detail-transaksi-peminjaman/'.$row['no_peminjaman']);?>" class="btn btn-info btn-sm"><span class="glyphicon glyphicon-eye-open"></span></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>