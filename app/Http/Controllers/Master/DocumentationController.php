<?php 

namespace App\Http\Controllers\Master;
use App\Http\Controllers\Controller;

class DocumentationController extends Controller
{
    public function index()
    {
        return view('master.documentation.index');
    }
}