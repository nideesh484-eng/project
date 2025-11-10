<?php
namespace App\Models;
use CodeIgniter\Model;

class ChartModel extends Model
{
    protected $table = 'chart_types';
    protected $primaryKey = 'id';
    protected $allowedFields = ['chart_type','status'];

    public function isExists($type)
    {
        return $this->where('chart_type', $type)
                    ->where('status !=','Deleted')
                    ->countAllResults() > 0;
    }
    public function getActive(){
        return $this->where('status', 'Active')->orderBy('id','DESC')->findAll();
    }
}
