<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Kategori extends Model
{
    protected $table = 'id_kategori'; // Sesuai dengan nama tabel di SQL

    public function getDataKategori($where = false)
    {
        if ($where === false) {
            $builder = $this->db->table($this->table);
            $builder->select('*');
            $builder->where('is_delete_kategori', '0');
            $builder->orderBy('id_kategori', 'DESC');
            return $query = $builder->get();
        } else {
            $builder = $this->db->table($this->table);
            $builder->select('*');
            $builder->where($where);
            $builder->orderBy('id_kategori', 'DESC');
            return $query = $builder->get();
        }
    }

    public function insertDataKategori($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function updateDataKategori($data, $where)
    {
        $builder = $this->db->table($this->table);
        $builder->where($where);
        return $builder->update($data);
    }

    public function autoNumber()
    {
        $builder = $this->db->table($this->table);
        $builder->select("id_kategori");
        $builder->orderBy("id_kategori", "DESC");
        $builder->limit(1);
        return $query = $builder->get();
    }
}