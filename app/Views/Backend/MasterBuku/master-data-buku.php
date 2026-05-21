<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Master Data / Buku</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Data Buku</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <a href="<?php echo base_url('admin/input-buku');?>" class="btn btn-primary">
                        <span class="glyphicon glyphicon-plus"></span> Tambah Buku
                    </a>
                </div>
                <div class="panel-body">
                    <table data-toggle="table" data-search="true" data-pagination="true">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Eksemplar</th>
                                <th>Kategori</th>
                                <th>Rak</th>
                                <th>Cover</th>
                                <th>E-Book</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0;
                            if (!empty($data_buku)):
                                foreach($data_buku as $data): ?>
                            <tr>
                                <td><?php echo $no=$no+1;?></td>
                                <td><?php echo $data['judul_buku'];?></td>
                                <td><?php echo $data['pengarang'];?></td>
                                <td><?php echo $data['penerbit'];?></td>
                                <td><?php echo $data['tahun'];?></td>
                                <td><?php echo $data['jumlah_eksemplar'];?></td>
                                <td><?php echo $data['nama_kategori'];?></td>
                                <td><?php echo $data['nama_rak'];?></td>
                                <td><img src="<?php echo base_url('Assets/CoverBuku/'.$data['cover_buku']);?>" width="60"></td>
                                <td><a href="<?php echo base_url('Assets/E-Book/'.$data['e_book']);?>" target="_blank">Lihat</a></td>
                                <td>
                                    <a href="<?php echo base_url('admin/edit-buku/'.$data['id_buku']);?>" class="btn btn-warning btn-sm"><span class="glyphicon glyphicon-edit"></span> Edit</a>
                                    <a href="#" onclick="doDelete('<?php echo $data['id_buku'];?>')" class="btn btn-danger btn-sm"><span class="glyphicon glyphicon-trash"></span> Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach;
                            else: ?>
                            <tr><td colspan="11" class="text-center">Tidak ada data buku</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
function doDelete(idDelete) {
    swal({ title: "Hapus Buku?", text: "Data ini akan dihapus permanen!", icon: "warning", buttons: true })
    .then(ok => { if (ok) window.location.href = '<?php echo base_url();?>/admin/hapus-buku/' + idDelete; });
}
</script>