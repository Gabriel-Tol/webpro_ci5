<?php
namespace App\Models;
use CodeIgniter\Model;

class M_Buku extends Model
{
    protected $table = 'tbl_buku';

    public function getDataBuku($where = false)
    {
        if ($where === false) {
            $builder = $this->db->table($this->table);
            $builder->select('tbl_buku.*, id_kategori.nama_kategori, tbl_rak.nama_rak');
            $builder->join('id_kategori', 'id_kategori.id_kategori = tbl_buku.id_kategori', 'LEFT');
            $builder->join('tbl_rak', 'tbl_rak.id_rak = tbl_buku.id_rak', 'LEFT');
            $builder->where('tbl_buku.is_delete_buku', '0');
            $builder->orderBy('tbl_buku.judul_buku', 'ASC');
            return $query = $builder->get();
        } else {
            $builder = $this->db->table($this->table);
            $builder->select('tbl_buku.*, id_kategori.nama_kategori, tbl_rak.nama_rak');
            $builder->join('id_kategori', 'id_kategori.id_kategori = tbl_buku.id_kategori', 'LEFT');
            $builder->join('tbl_rak', 'tbl_rak.id_rak = tbl_buku.id_rak', 'LEFT');
            $builder->where($where);
            $builder->orderBy('tbl_buku.judul_buku', 'ASC');
            return $query = $builder->get();
        }
    }

    public function insertDataBuku($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function updateDataBuku($data, $where)
    {
        $builder = $this->db->table($this->table);
        $builder->where($where);
        return $builder->update($data);
    }

    public function autoNumber()
    {
        $builder = $this->db->table($this->table);
        $builder->select("id_buku");
        $builder->orderBy("id_buku", "DESC");
        $builder->limit(1);
        return $query = $builder->get();
    }
}