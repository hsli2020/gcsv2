<?php

namespace App\Http\Controllers\Budget;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Budget;

class BudgetReportController extends Controller
{
    public function index()
    {
        $id = request()->input('id', 1);

        $budgets = Budget::where('project_id', $id)->get();
        $projects = Project::all();
        $curprj = Project::find($id);

        return view('report.budget', compact('id', 'budgets', 'projects', 'curprj'));
    }
}
