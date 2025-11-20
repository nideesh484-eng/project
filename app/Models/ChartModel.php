<?php
namespace App\Models;
use CodeIgniter\Model;

class ChartModel extends Model
{
    protected $table = 'chart_types';
    protected $primaryKey = 'id';
    protected $allowedFields = ['chart_type','status'];
    public function isExists($type){
    $query=$this->db->table($this->table)
                    ->where('chart_type', $type)
                    ->where('status !=', 'Deleted')
                    ->countAllResults();
            return $query > 0;
                    
    }
    public function getActive(){
    $result =  $this->db->table($this->table)
                    ->where('status', 'Active')
                    ->orderBy('id', 'DESC')
                    ->get();

    $result_data = [];

    if($result){
        $result_data = $result->getResultArray();
    }

    return $result_data;
}

}
