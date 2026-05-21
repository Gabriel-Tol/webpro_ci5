<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Transaksi Peminjaman - Step 2</li>
        </ol>
    </div>

    <!-- Keranjang -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Keranjang Peminjaman</div>
                <div class="panel-body">
                    <table data-toggle="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0;
                            if (!empty($dataTemp)):
                                foreach($dataTemp as $temp): ?>
                            <tr>
                                <td><?php echo $no=$no+1;?></td>
                                <td><?php echo $temp['judul_buku'];?></td>
                                <td><?php echo $temp['pengarang'];?></td>
                                <td><?php echo $temp['penerbit'];?></td>
                                <td><?php echo $temp['tahun'];?></td>
                                <td>
                                    <a href="#" onclick="doDelete('<?php echo sha1($temp['id_buku']);?>')" class="btn btn-warning btn-sm"><span class="glyphicon glyphicon-trash"></span> Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach;
                            else: ?>
                            <tr><td colspan="6">Keranjang kosong.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <?php if ($jumlahTemp > 0): ?>
                    <br><a href="<?php echo base_url('admin/simpan-transaksi-peminjaman');?>" class="btn btn-primary btn-block">Simpan Transaksi Peminjaman</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Buku -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Daftar Buku Tersedia</div>
                <div class="panel-body">
                    <table data-toggle="table" data-search="true" data-pagination="true">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Stok</th>
                                <th>Kategori</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0;
                            foreach($dataBuku as $buku): ?>
                            <tr>
                                <td><?php echo $no=$no+1;?></td>
                                <td><?php echo $buku['judul_buku'];?></td>
                                <td><?php echo $buku['pengarang'];?></td>
                                <td><?php echo $buku['penerbit'];?></td>
                                <td><?php echo $buku['tahun'];?></td>
                                <td><?php echo $buku['jumlah_eksemplar'];?></td>
                                <td><?php echo $buku['nama_kategori'];?></td>
                                <td>
                                    <?php if ($buku['jumlah_eksemplar'] > 0): ?>
                                    <a href="<?php echo base_url('admin/simpan-temp-pinjam/'.sha1($buku['id_buku']));?>" class="btn btn-primary btn-sm">Pinjam</a>
                                    <?php else: echo '#'; endif; ?>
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

<script type="text/javascript">
function doDelete(idDelete) {
    swal({ title: "Hapus dari keranjang?", text: "Buku akan dikembalikan stoknya!", icon: "warning", buttons: true })
    .then(ok => { if (ok) window.location.href = '<?php echo base_url();?>/admin/hapus-temp/' + idDelete; });
}
</script>