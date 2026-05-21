<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Master Data / Admin</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Data Admin</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <a href="<?php echo base_url('admin/input-admin');?>" class="btn btn-primary">
                        <span class="glyphicon glyphicon-plus"></span> Tambah Admin
                    </a>
                </div>
                <div class="panel-body">
                    <table data-toggle="table" data-search="true" data-pagination="true">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Admin</th>
                                <th>Username</th>
                                <th>Akses Level</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 0;
                            if (!empty($data_admin)):
                                foreach($data_admin as $data):
                                    // Ubah angka akses level menjadi teks
                                    if($data['akses_level'] == '1') $level = 'Developer';
                                    elseif($data['akses_level'] == '2') $level = 'Kepala Perpustakaan';
                                    elseif($data['akses_level'] == '3') $level = 'Admin Perpustakaan';
                                    else $level = 'Tidak Diketahui';
                            ?>
                            <tr>
                                <td><?php echo $no=$no+1;?></td>
                                <td><?php echo $data['nama_admin'];?></td>
                                <td><?php echo $data['username_admin'];?></td>
                                <td><?php echo $level;?></td>
                                <td>
                                    <a href="<?php echo base_url('admin/edit-admin/'.$data['id_admin']);?>" class="btn btn-warning btn-sm">
                                        <span class="glyphicon glyphicon-edit"></span> Edit
                                    </a>
                                    <a href="#" onclick="doDelete('<?php echo $data['id_admin'];?>')" class="btn btn-danger btn-sm">
                                        <span class="glyphicon glyphicon-trash"></span> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach;
                            else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada data admin</td>
                            </tr>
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
    swal({
        title: "Hapus Data Admin?",
        text: "Data ini akan dihapus permanen!",
        icon: "warning",
        buttons: true,
        dangerMode: false,
    }).then(ok => {
        if (ok) {
            window.location.href = '<?php echo base_url();?>/admin/hapus-admin/' + idDelete;
        }
    });
}
</script>