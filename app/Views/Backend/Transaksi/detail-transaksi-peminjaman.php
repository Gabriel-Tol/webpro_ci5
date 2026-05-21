<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li><a href="<?php echo base_url('admin/data-transaksi-peminjaman');?>">Data Transaksi</a></li>
            <li class="active">Detail</li>
        </ol>
    </div>
    <div class="row">
        <div class="col-lg-12"><h1 class="page-header">Detail Transaksi <?php echo $header['no_peminjaman'];?></h1></div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <p><strong>Anggota:</strong> <?php echo $header['nama_anggota'];?></p>
            <p><strong>Tanggal:</strong> <?php echo $header['tgl_pinjam'];?></p>
            <p><strong>Status:</strong> <?php echo $header['status_transaksi'];?></p>
        </div>
        <div class="col-md-6">
            <?php if (!empty($header['qr_code']) && is_file(FCPATH . 'Assets/qr_code/' . $header['qr_code'])): ?>
                <h4>QR Code Peminjaman</h4>
                <img src="<?= base_url('Assets/qr_code/' . $header['qr_code']); ?>" 
                    alt="QR Code" width="200">
            <?php else: ?>
                <div class="alert alert-warning">QR Code belum tersedia.</div>
            <?php endif; ?>
        </div>
    </div>
    <hr>
    <h4>Buku yang Dipinjam</h4>
    <table class="table table-bordered">
        <thead>
            <tr><th>No</th><th>Judul</th><th>Status</th><th>Tgl Kembali</th></tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($detail as $d): ?>
            <tr>
                <td><?php echo $no++;?></td>
                <td><?php echo $d['judul_buku'];?></td>
                <td><?php echo $d['status_pinjam'];?></td>
                <td><?php echo $d['tgl_kembali'];?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="<?php echo base_url('admin/data-transaksi-peminjaman');?>" class="btn btn-default">Kembali</a>
</div>