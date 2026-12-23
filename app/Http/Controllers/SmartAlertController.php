<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Models\Project;
use App\Services\SmartAlert;

class SmartAlertController extends Controller
{
    public function index()
    {
        $today = '2025-09-20'; //date('Y-m-d');

        $startDate = request()->input('start', $today);
        $endDate = request()->input('end', $today);

        $smartAlert = new SmartAlert();
        $projects = $smartAlert->loadAlerts($startDate, $endDate);

        return view('smartalert.index', compact('startDate', 'endDate', 'projects'));
    }
}
