<?php
namespace App\Controllers;
use App\Models\PreviewModel;
use App\Models\VersionModel;
use App\Models\ChartModel;


class PreviewController extends BaseController
{
    public function show($versionId)
    {
        $versionModel  = new VersionModel();
        $previewModel  = new PreviewModel();
        $chartModel    = new ChartModel();

        $version = $versionModel->find($versionId);
        if (!$version) {
            return redirect()->to('/versions')->with('error', 'Version not found');
        }

        $csvPath = FCPATH . 'uploads/' . $version['import_file'];
        if (empty($previewModel->getPreviewData($versionId))) {

            $handle = fopen($csvPath, 'r');
            $header = fgetcsv($handle);
            $rows = [];

            while (($data = fgetcsv($handle)) !== false) {
                $rows[] = array_combine($header, $data);
            }
            fclose($handle);

            $previewModel->insertPreviewData($versionId, $rows);
        }

        $chartTypeRow = $chartModel->find($version['chart_type']);
        $chartType    = $chartTypeRow['chart_type'];

        return view('preview_page', [
            'version'   => $version,
            'chartType' => $chartType
        ]);
    }

    /*public function loadData($versionId)
    {
        $request = service('request');
        $previewModel = new PreviewModel();
        $versionModel = new VersionModel();

        $version = $versionModel->find($versionId);
        if (!$version) {
            return $this->response->setJSON([
                'draw' => intval($request->getGet('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }

        $csvPath = FCPATH . 'uploads/' . $version['import_file'];
        if (!file_exists($csvPath)) {
            return $this->response->setJSON([
                'draw' => intval($request->getGet('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }
      
        if (empty($previewModel->getPreviewData($versionId))) {
            $handle = fopen($csvPath, 'r');
            $header = fgetcsv($handle);
            $rows = [];
            while (($data = fgetcsv($handle)) !== false) {
                $rows[] = array_combine($header, $data);
            }
            fclose($handle);
            $previewModel->insertPreviewData($versionId, $rows);
        }

        $draw = intval($request->getGet('draw'));
        $start = intval($request->getGet('start'));
        $length = intval($request->getGet('length'));
        $searchValue = $request->getGet('search')['value'] ?? '';

        $data = $previewModel->getPaginatedData($versionId, $start, $length, $searchValue);
        $totalRecords = $previewModel->countAllData($versionId);
        $filteredRecords = $previewModel->countFilteredData($versionId, $searchValue);

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }*/

    public function download($versionId){
    $request = service('request');
    $db = \Config\Database::connect();

    $start = intval($request->getGet('start')); ;
    $length = intval($request->getGet('length'));
    $searchValue = $request->getGet('search') ?? '';

    $builder = $db->table('version_preview_data');
    $builder->where('version_id', $versionId);

    if (!empty($searchValue)) {
        $builder->groupStart()
            ->like('zipcode', $searchValue)
            ->orLike('state', $searchValue)
            ->orLike('country', $searchValue)
            ->groupEnd();
    }

    $builder->limit($length, $start);
    $data = $builder->get()->getResultArray();

    if (empty($data)) {
        return $this->response->setBody('No data found for this page.');
    }

    $filename = "version_page_{$versionId}_" . time() . ".csv";
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=\"$filename\"");

    $output = fopen('php://output', 'w');
    fputcsv($output, array_keys($data[0])); 

    foreach ($data as $row) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
}
public function chart($versionId)
{
    $versionModel = new VersionModel();
    $version = $versionModel->find($versionId);

    if (!$version) {
        return redirect()->to('/versions')->with('error', 'Version not found');
    }

    return view('chart_view', ['version' => $version]);
}

        public function chartData($versionId)
    {
        $previewModel = new PreviewModel();
        $version      = (new VersionModel())->find($versionId);
        $chartTypeRow = (new ChartModel())->find($version['chart_type']);
        $chartType    = $chartTypeRow['chart_type'];
        if ($chartType === 'scatter') {
            return $this->response->setJSON($previewModel->getScatterData($versionId));
        }
        return $this->response->setJSON($previewModel->getMonthly($versionId));
    }
    public function getMixedChartData($versionId){
    $previewModel = new PreviewModel();
    $data = $previewModel->getMixedChartData($versionId);

    return $this->response->setJSON($data);
    }
}