<?php
namespace App\Models;
use CodeIgniter\Model;

class VersionModel extends Model
{
    protected $table = 'versions';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'version_name', 'version_date', 'chart_type','import_file', 'notes',
        'created_by', 'status', 'last_updated_by'
    ];

    public function getAllVersions()
    {
        $builder = $this->builder();
        $builder->select('versions.*, 
                          creator.name as created_by_name,
                          updater.name as updated_by_name');
        $builder->join('users as creator', 'creator.id = versions.created_by', 'left');
        $builder->join('users as updater', 'updater.id = versions.last_updated_by', 'left');
        $builder->where('versions.status !=', 'Deleted');
        $builder->orderBy('versions.id', 'DESC');
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function addVersion($data)
    {
        $data['status'] = 'InActive';
        $builder = $this->builder();
        $builder->insert($data);
        return $this->db->insertID();
    }

    public function updateVersion($id, $data)
    {
        $builder = $this->builder();
        $builder->where('id', $id);
        return $builder->update($data);
    }

    public function softDeleteVersion($id)
    {
        $builder = $this->builder();
        $builder->where('id', $id);
        return $builder->update(['status' => 'Deleted']);
    }

    public function checkName($name, $id=null)
    {
        $builder = $this->builder();
        $builder->where('version_name', $name);
        $builder->where('status !=','Deleted');

        if ($id) {
            $builder->where('id !=', $id);
        }

        return $builder->countAllResults() > 0;
    }
    

}
