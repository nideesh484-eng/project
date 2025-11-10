<?php
namespace App\Controllers;
use App\Models\VersionModel;
use App\Models\VersionPreviewModel;

class VersionPreviewController extends BaseController
{
    public function index(){
        return view('version_preview');
    }
}