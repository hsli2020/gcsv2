<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use App\Services\DataExport;

class ExportCombinerController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        return view('export.combiner', compact('projects'));
    }

    public function download()
    {
        set_time_limit(0);

        $filename = DataExport::make()->exportCombiner();

        $headers = [ 'Content-Type: application/csv' ];
        return Response::download($filename, basename($filename), $headers);
    }
}
