<?php
namespace App\Models;
use CodeIgniter\Model;

class PreviewModel extends Model
{
    protected $table = 'version_preview_data';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'version_id', 'zipcode', 'state', 'country',
        '1/31/1970','2/28/1970','3/31/1970','4/30/1970','5/31/1970',
        '6/30/1970','7/31/1970','8/31/1970','9/30/1970','10/31/1970',
        '11/30/1970','12/31/1970'
    ];
    public function insertPreviewData($versionId, $dataRows)
    {
        $builder = $this->builder();
        $builder->where('version_id', $versionId)->delete();
        foreach ($dataRows as &$row) {
            $row['version_id'] = $versionId;    
        }
        if (!empty($dataRows)) {
        $builder->insertBatch($dataRows); 
        }
    }
    public function getPreviewData($versionId)
    {
        return $this->where('version_id', $versionId)->findAll();
    }

    public function getPaginatedData($versionId, $start, $length, $searchValue = '')
    {
        $builder = $this->builder();
        $builder->where('version_id', $versionId);

        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('zipcode', $searchValue)
                ->orLike('state', $searchValue)
                ->orLike('country', $searchValue)
                ->groupEnd();
        }
        if($length != -1){
            $builder->limit($length, $start);

        }


        $query = $builder->get();
        return $query->getResultArray();
    }
      public function countAllData($versionId)
    {
        return $this->where('version_id', $versionId)->countAllResults();
    }
    public function countFilteredData($versionId, $searchValue = '')
    {
        $builder = $this->builder();
        $builder->where('version_id', $versionId);

        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('zipcode', $searchValue)
                ->orLike('state', $searchValue)
                ->orLike('country', $searchValue)
                ->groupEnd();
        }

        return $builder->countAllResults();
    }
    public function getMonthly($versionId)
    {
        $builder = $this->builder();

        return $builder->select("state, SUM(`1/31/1970`) As jan,SUM(`2/28/1970`) AS feb,SUM(`3/31/1970`) AS mar,SUM(`4/30/1970`) AS apr,SUM(`5/31/1970`) AS may,SUM(`6/30/1970`) AS jun,
            SUM(`7/31/1970`) AS jul,SUM(`8/31/1970`) AS aug,SUM(`9/30/1970`) AS sep,SUM(`10/31/1970`) AS oct,SUM(`11/30/1970`) AS nov,SUM(`12/31/1970`) AS `dec`")
        ->where('version_id', $versionId)->groupby('state')->get()->getResultArray();  
    }
    public function getScatterData($versionId)
{
    $builder = $this->builder();
    $rows = $builder->select("state,SUM(`1/31/1970` + `2/28/1970` + `3/31/1970` + `4/30/1970` +
                `5/31/1970` + `6/30/1970` + `7/31/1970` + `8/31/1970` +
                `9/30/1970` + `10/31/1970` + `11/30/1970` + `12/31/1970`) AS total")->where('version_id', $versionId)->groupBy('state')->get()->getResultArray();

    $scatter = [];
    $xIndex = 1;
    foreach ($rows as $r) {
        $scatter[] = ['x'=> $xIndex,
                      'y'=> (float)$r['total'],
                      'state' => $r['state']
        ];
        $xIndex++;
    }

    return $scatter;
}
public function getMixedChartData($versionId)
{
    $builder = $this->builder();

    $rows = $builder->select("state, 
                SUM(`1/31/1970`) AS jan_value, 
                SUM(`2/28/1970`) AS feb_value")
        ->where('version_id', $versionId)
        ->groupBy('state')
        ->orderBy('state', 'ASC')
        ->get()
        ->getResultArray();

    if (empty($rows)) {
        return [
            'status' => 'error',
            'message' => 'No data found for mixed chart.'
        ];
    }

    $labels = array_column($rows, 'state');
    $jan_values = array_map('floatval', array_column($rows, 'jan_value'));
    $feb_values = array_map('floatval', array_column($rows, 'feb_value'));

    return [
        'status' => 'success',
        'labels' => $labels,
        'datasets' => [
            [
                'type' => 'bar',
                'label' => 'January (Bar)',
                'data' => $jan_values,
                'borderWidth' => 1,
                'yAxisID' => 'y'
            ],
            [
                'type' => 'pie',
                'label' => 'February',
                'data' => $feb_values,
                'borderWidth' => 2,
                'fill' => false,
                'tension' => 0.3,
                'yAxisID' => 'y1'
            ]
        ]
    ];
}



}