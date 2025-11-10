<?php
namespace App\Controllers;
use App\Models\VersionModel;

class VersionController extends BaseController {

    public function index() {
        return view('dashboard');
    }

    public function list() {
        $model = new VersionModel();
        $data = $model->getAllVersions();
        return $this->response->setJSON(['data' => $data]);
    }

    public function save() {
        $model = new VersionModel();
        $id = $this->request->getPost('id');
        $file = $this->request->getFile('import_file');
        $filename = '';
        $expectedHeaders = ['zipcode','state','country','1/31/1970','2/28/1970','3/31/1970','4/30/1970','5/31/1970','6/30/1970',
            '7/31/1970','8/31/1970','9/30/1970','10/31/1970','11/30/1970','12/31/1970'
        ];
        if ($file && $file->isValid() && $file->getExtension()==='csv') {
            $tempPath = $file->getTempName();
            $handle = fopen($tempPath, 'r');

            if ($handle === false) {
                return $this->response->setJSON(['status' => false, 'msg' => 'Unable to open CSV file']);
            }

            $header = fgetcsv($handle);
            if (!$header) {
                return $this->response->setJSON(['status' => false, 'msg' => 'CSV header missing or invalid']);
            }
            $header = array_map('trim', $header);

            if (count($header) !== 15) {
                return $this->response->setJSON([
                    'status' => false,
                    'msg' => 'CSV must have exactly 15 columns. Found ' . count($header)
                ]);
            }

            $missingCols = array_diff($expectedHeaders, $header);
            $extraCols   = array_diff($header, $expectedHeaders);

            if (!empty($missingCols) || !empty($extraCols)) {
                $msg = '';
                if (!empty($missingCols)) $msg .= 'Missing columns: ' . implode(', ', $missingCols) . '. ';
                return $this->response->setJSON(['status' => false, 'msg' => trim($msg)]);
            }

            $rowNum = 2;
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) != 15) {
                    fclose($handle);
                    return $this->response->setJSON([
                        'status' => false,
                        'msg' => "Row $rowNum has missing columns or invalid format."
                    ]);
                }

                foreach ($row as $colIndex => $value) {
                    if (trim($value) === '') {
                        fclose($handle);
                        return $this->response->setJSON([
                            'status' => false,
                            'msg' => "Empty value found at Row $rowNum, Column '{$header[$colIndex]}'"
                        ]);
                    }
                }
                $rowNum++;
            }

            fclose($handle);

            $filename = $file->getName();
            $file->move(FCPATH . 'uploads', $filename);
        } elseif (!$id) {
            return $this->response->setJSON(['status'=>false,'msg'=>'Please upload a valid CSV file']);
        }
        

        $data = [
            'version_name' => $this->request->getPost('version_name'),
            'version_date' => $this->request->getPost('version_date'),
            'chart_type'   => $this->request->getPost('chart_type'),
            'import_file'  => $filename,
            'notes'        => $this->request->getPost('notes'),
        ];

        $userId = session()->get('user_id');

        if ($id) {
            if (!$filename) unset($data['import_file']);
            $data['last_updated_by'] = $userId;
            $model->updateVersion($id, $data);
            return $this->response->setJSON(['status'=>true,'msg'=>'Updated successfully']);
        } else {
            $data['created_by'] = $userId; 
            $model->addVersion($data);
            return $this->response->setJSON(['status'=>true,'msg'=>'Added successfully']);
        }
    }

    public function delete($id = null) {
        $model = new VersionModel();
        if ($model->softDeleteVersion($id)) {
            return $this->response->setJSON(['status'=>true,'msg'=>'Deleted successfully']);
        } else {
            return $this->response->setJSON(['status'=>false,'msg'=>'Failed to delete']);
        }
    }

    public function checkVersionName()
    {
        $versionName = $this->request->getPost('version_name');
        $id = $this->request->getPost('id');

        $model = new \App\Models\VersionModel();

        $builder = $model->builder();
        $builder->where('version_name', $versionName);
        $builder->where('status !=', 'Deleted');

        if (!empty($id)) {
            $builder->where('id !=', $id);
        }

        $exists = $builder->countAllResults() > 0;

        if ($exists) {
            return $this->response->setJSON(false);
        } else {
            return $this->response->setJSON(true);
        }   
    }


} 
