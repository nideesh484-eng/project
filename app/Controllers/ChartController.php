<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ChartModel;

class ChartController extends BaseController
{
    public function save()
    {
        $type = strtolower(trim($this->request->getPost('chart_type')));
        $allowed = ['line','bar','pie','scatter'];

        if (!in_array($type, $allowed)) {
            return $this->response->setJSON([
                'status'=>false,
                'msg'=>'Only line, bar, pie, scatter allowed'
            ]);
        }

        $model = new ChartModel();

        if ($model->isExists($type)) {
            return $this->response->setJSON([
                'status'=>false,
                'msg'=>'Chart type already exists'
            ]);
        }

        $model->insert([
            'chart_type' => $type,
            'status' => 'Active'
        ]);

        return $this->response->setJSON([
            'status'=>true,
            'msg'=>'Chart added successfully'
        ]);
    }

    public function checkType()
    {
        $type = strtolower(trim($this->request->getPost('chart_type')));
        $allowed = ['line','bar','pie','scatter'];

        if (!in_array($type, $allowed)) {
            return $this->response->setJSON(false);
        }

        $model = new ChartModel();
        
        $exists = $model->isExists($type);

if ($exists) {
    return $this->response->setJSON(false);
} else {
    return $this->response->setJSON(true);
}

    }

    public function dropdown(){
        $model = new ChartModel();
        $data=$model->getActive();
        return $this->response->setJSON($data);
    }
}
