<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard-admin');?>"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Master Data / Anggota</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Data Anggota</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <a href="<?php echo base_url('admin/input-anggota');?>" class="btn btn-primary">
                        <span class="glyphicon glyphicon-plus"></span> Tambah Anggota
                    </a>
                </div>
                <div class="panel-body">
                    <table data-toggle="table" data-show-refresh="true" data-show-toggle="true" data-show-columns="true" data-search="true" data-select-item-name="toolbar1" data-pagination="true" data-sort-name="nama_anggota" data-sort-order="asc">
                        <thead>
                            <tr>
                                <th data-sortable="true">No</th>
                                <th data-sortable="true">ID Anggota</th>
                                <th data-sortable="true">Nama</th>
                                <th data-sortable="true">Jenis Kelamin</th>
                                <th data-sortable="true">No. Telepon</th>
                                <th data-sortable="true">Alamat</th>
                                <th data-sortable="true">Email</th>
                                <th data-sortable="true">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 0;
                            if (!empty($data_anggota)):
                                foreach($data_anggota as $data):
                            ?>
                            <tr>
                                <td><?php echo $no=$no+1;?></td>
                                <td><?php echo $data['id_anggota'];?></td>
                                <td><?php echo $data['nama_anggota'];?></td>
                                <td><?php echo ($data['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan';?></td>
                                <td><?php echo $data['no_tlp'];?></td>
                                <td><?php echo $data['alamat'];?></td>
                                <td><?php echo $data['email'];?></td>
                                <td>
                                    <a href="<?php echo base_url('admin/edit-anggota/'.$data['id_anggota']);?>" class="btn btn-warning btn-sm" title="Edit">
                                        <span class="glyphicon glyphicon-edit"></span> Edit
                                    </a>
                                    <a href="#" onclick="doDelete('<?php echo $data['id_anggota'];?>')" class="btn btn-danger btn-sm" title="Hapus">
                                        <span class="glyphicon glyphicon-trash"></span> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                endforeach;
                            else:
                            ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data</td>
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
            title: "Hapus Data Anggota?",
            text: "Data ini akan dihapus permanen!!",
            icon: "warning",
            buttons: true,
            dangerMode: false,
        })
        .then(ok => {
            if (ok) {
                window.location.href = '<?php echo base_url(); ?>/admin/hapus-anggota/' + idDelete;
            } else {
                $(this).removeAttr('disabled')
            }
        })
    }
</script>