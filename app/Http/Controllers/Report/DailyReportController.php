<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Services\DailyReport;
use DateTimeImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DailyReportController extends Controller
{
    /**
     * Display the daily energy production report.
     */
    public function index(Request $request, DailyReport $dailyReport): View
    {
        $defaultDate = now()->subDay()->toDateString();
        $requestedDate = $request->query('date');
        $date = $this->isValidDate($requestedDate) ? $requestedDate : $defaultDate;

        $loadedReport = $dailyReport->load($date);
        $report = is_array($loadedReport) ? $loadedReport : [];

        $totalCapacityAc = 0.0;
        $totalMeasuredProduction = 0.0;
        $totalMtdEnergy = 0.0;

        foreach ($report as $row) {
            if (! is_array($row)) {
                continue;
            }

            $totalCapacityAc += $this->toFloat($row['Capacity_AC'] ?? 0);
            $totalMeasuredProduction += $this->toFloat($row['Measured_Production'] ?? 0);
            $totalMtdEnergy += $this->toFloat($row['Total_Energy'] ?? 0);
        }

        return view('report.daily', [
            'report' => $report,
            'date' => $date,
            'defaultDate' => $defaultDate,
            'summary' => [
                'projects' => count($report),
                'capacity_ac' => number_format($totalCapacityAc, 1),
                'measured_production' => number_format($totalMeasuredProduction, 1),
                'mtd_energy' => number_format($totalMtdEnergy, 1),
            ],
        ]);
    }

    /**
     * Generate and download the daily report as an Excel file.
     */
    public function download(Request $request, DailyReport $dailyReport): BinaryFileResponse|RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $filename = $dailyReport->generateXls($validated['date']);

        if (! is_string($filename) || $filename === '' || ! is_file($filename)) {
            return back()->with('error', 'Unable to generate the Excel report for the selected date.');
        }

        return response()->download($filename, basename($filename), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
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

    /**
     * Parse a formatted numeric string into a float.
     */
    protected function toFloat(mixed $value): float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        return (float) str_replace(',', '', (string) $value);
    }
}
