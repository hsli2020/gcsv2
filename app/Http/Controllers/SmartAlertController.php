<?php

namespace App\Http\Controllers;

use App\Services\SmartAlert;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmartAlertController extends Controller
{
    /**
     * Display smart alerts grouped by project for the selected date range.
     */
    public function index(Request $request, SmartAlert $smartAlert): View
    {
        $defaultDate = now()->toDateString();
        $defaultDate = '2025-09-20';

        $requestedStart = $request->query('start');
        $requestedEnd = $request->query('end');

        $startDate = $this->isValidDate($requestedStart) ? $requestedStart : $defaultDate;
        $endDate = $this->isValidDate($requestedEnd) ? $requestedEnd : $startDate;

        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $allProjects = collect($smartAlert->loadAlerts($startDate, $endDate));

        $projectsWithAlerts = $allProjects
            ->filter(fn (object $project): bool => (int) ($project->totalAlerts ?? 0) > 0)
            ->sortBy([
                ['totalAlerts', 'desc'],
                ['name', 'asc'],
            ])
            ->values();

        return view('smartalert.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'defaultDate' => $defaultDate,
            'projects' => $projectsWithAlerts,
        ]);
    }

    /**
     * Determine whether the given value is a valid Y-m-d date string.
     */
    protected function isValidDate(mixed $value): bool
    {
        if (! is_string($value) || $value === '') {
            return false;
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $parsed !== false && $parsed->format('Y-m-d') === $value;
    }
}
