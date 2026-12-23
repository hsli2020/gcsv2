<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetReportController extends Controller
{
    /**
     * Display monthly budgets for the selected project.
     */
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $requestedId = $request->query('id');
        $requestedId = 1;
        $selectedProject = is_numeric($requestedId)
            ? $projects->firstWhere('id', (int) $requestedId)
            : null;

        if ($selectedProject === null) {
            $selectedProject = $projects->first();
        }

        $selectedProjectId = $selectedProject?->id;

        $availableYears = $selectedProjectId !== null
            ? Budget::query()
                ->where('project_id', $selectedProjectId)
                ->select('year')
                ->distinct()
                ->orderByDesc('year')
                ->pluck('year')
                ->map(fn (mixed $year): int => (int) $year)
                ->values()
            : collect();

        $requestedYear = $request->query('year');
        $selectedYear = is_numeric($requestedYear) && $availableYears->contains((int) $requestedYear)
            ? (int) $requestedYear
            : null;

        $budgets = $selectedProjectId !== null
            ? Budget::query()
                ->where('project_id', $selectedProjectId)
                ->when($selectedYear !== null, fn (Builder $query): Builder => $query->where('year', $selectedYear))
                ->orderByDesc('year')
                ->orderBy('month')
                ->get(['project_id', 'year', 'month', 'budget', 'insolation'])
            : collect();

        $totalBudget = (float) $budgets->sum('budget');
        $totalInsolation = (float) $budgets->sum('insolation');

        return view('report.budget', [
            'id' => $selectedProjectId,
            'projects' => $projects,
            'curprj' => $selectedProject,
            'budgets' => $budgets,
            'availableYears' => $availableYears,
            'selectedYear' => $selectedYear,
            'defaultProjectId' => $projects->first()?->id,
            'summary' => [
                'records' => $budgets->count(),
                'years' => $budgets->pluck('year')->unique()->count(),
                'total_budget' => number_format($totalBudget, 2),
                'total_insolation' => number_format($totalInsolation, 2),
            ],
        ]);
    }
}
