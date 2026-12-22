<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\MonthlyReport;

class MonthlyReportController extends Controller
{
    public function index()
    {
        $month = request()->input('month');

        $monthlyReport = new MonthlyReport();
        $report = $monthlyReport->load($month);

        return view('report.monthly', compact('report', 'month'));
    }

    public function download()
    {
        $month = request()->input('month');

        $monthlyReport = new MonthlyReport();
        $filename = $monthlyReport->generateXls($month);

        $headers = [ 'Content-Type: application/xls' ];
        return Response::download($filename, basename($filename), $headers);
    }
}
