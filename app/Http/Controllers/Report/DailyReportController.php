<?php

namespace App\Http\Controllers\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\DailyReport;

class DailyReportController extends Controller
{
    public function index()
    {
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $date = request()->input('date', $yesterday);

        $dailyReport = new DailyReport();
        $report = $dailyReport->load($date);

        return view('report.daily', compact('report', 'date'));
    }

    public function download()
    {
        $date = request()->input('date');

        $dailyReport = new DailyReport();
        $filename = $dailyReport->generateXls($date);

        $headers = [ 'Content-Type: application/xls' ];
        return Response::download($filename, basename($filename), $headers);
    }
}
