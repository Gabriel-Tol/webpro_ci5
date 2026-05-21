<?php
namespace App\Models;
use CodeIgniter\Model;

class M_Admin extends Model
{
    protected $table = 'tbl_admin';

    public function getDataAdmin($where = false)
    {
        if ($where === false) {
            $builder = $this->db->table($this->table);
            $builder->select('*');
            $builder->where('is_delete_admin', '0');
            $builder->orderBy('id_admin', 'DESC');
            return $query = $builder->get();
        } else {
            $builder = $this->db->table($this->table);
            $builder->select('*');
            $builder->where($where);
            $builder->orderBy('id_admin', 'DESC');
            return $query = $builder->get();
        }
    }

    // Digunakan untuk autentikasi login
    public function getDataAdminLogin($where)
    {
        $builder = $this->db->table($this->table);
        $builder->select('*');
        $builder->where($where);
        return $query = $builder->get();
    }

    public function insertDataAdmin($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function updateDataAdmin($data, $where)
    {
        $builder = $this->db->table($this->table);
        $builder->where($where);
        return $builder->update($data);
    }

    public function autoNumber()
    {
        $builder = $this->db->table($this->table);
        $builder->select("id_admin");
        $builder->orderBy("id_admin", "DESC");
        $builder->limit(1);
        return $query = $builder->get();
    }
}