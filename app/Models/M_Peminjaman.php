<?php
namespace App\Models;
use CodeIgniter\Model;

class M_Peminjaman extends Model
{
    protected $table = 'tbl_1peminjaman';        // Tabel peminjaman utama
    protected $tableTemp = 'tbl_temp_peminjaman'; // Tabel keranjang
    protected $tableDetail = 'tbl_peminjaman';    // Tabel detail peminjaman

    // Data peminjaman (header)
    public function getDataPeminjaman($where = false)
    {
        $builder = $this->db->table($this->table);
        $builder->select('*');
        if ($where !== false) $builder->where($where);
        $builder->orderBy('no_peminjaman', 'DESC');
        return $builder->get();
    }

    // Data peminjaman dengan join ke anggota & admin
    public function getDataPeminjamanJoin($where = false)
    {
        $builder = $this->db->table($this->table);
        $builder->select('tbl_1peminjaman.*, tbl_anggota.nama_anggota, tbl_admin.nama_admin');
        $builder->join('tbl_anggota', 'tbl_anggota.id_anggota = tbl_1peminjaman.id_anggota', 'LEFT');
        $builder->join('tbl_admin', 'tbl_admin.id_admin = tbl_1peminjaman.id_admin', 'LEFT');
        if ($where !== false) $builder->where($where);
        $builder->orderBy('tbl_1peminjaman.no_peminjaman', 'DESC');
        return $builder->get();
    }

    // Data detail peminjaman (per buku)
    public function getDataDetail($where = false)
    {
        $builder = $this->db->table($this->tableDetail);
        $builder->select('tbl_peminjaman.*, tbl_buku.judul_buku');
        $builder->join('tbl_buku', 'tbl_buku.id_buku = tbl_peminjaman.id_buku', 'LEFT');
        if ($where !== false) $builder->where($where);
        return $builder->get();
    }

    // Data keranjang (tabel temporari)
    public function getDataTemp($where = false)
{
    if ($where === false) {
        $builder = $this->db->table($this->tableTemp);
        $builder->select('*');
        return $builder->get();
    } else {
        $builder = $this->db->table($this->tableTemp);
        $builder->select('tbl_temp_peminjaman.*, tbl_buku.judul_buku, tbl_buku.pengarang, tbl_buku.penerbit, tbl_buku.tahun');
        $builder->join('tbl_buku', 'tbl_buku.id_buku = tbl_temp_peminjaman.id_buku', 'LEFT');
        foreach ($where as $key => $value) {
            if ($key === 'id_buku') {
                $builder->where('tbl_temp_peminjaman.id_buku', $value);
            } elseif ($key === 'id_anggota') {
                $builder->where('tbl_temp_peminjaman.id_anggota', $value);
            } else {
                $builder->where($key, $value);
            }
        }
        return $builder->get();
    }
}

    public function saveDataPeminjaman($data) {
        return $this->db->table($this->table)->insert($data);
    }

    public function saveDataTemp($data) {
        return $this->db->table($this->tableTemp)->insert($data);
    }

    public function saveDataDetail($data) {
        return $this->db->table($this->tableDetail)->insert($data);
    }

    public function updateDataPeminjaman($data, $where) {
        return $this->db->table($this->table)->where($where)->update($data);
    }

    public function updateDataDetail($data, $where) {
        return $this->db->table($this->tableDetail)->where($where)->update($data);
    }

    public function hapusDataTemp($where) {
        return $this->db->table($this->tableTemp)->delete($where);
    }
}