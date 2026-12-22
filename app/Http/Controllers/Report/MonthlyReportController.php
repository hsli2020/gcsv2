<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Services\MonthlyReport;
use DateTimeImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MonthlyReportController extends Controller
{
    /**
     * Display the monthly energy production report.
     */
    public function index(Request $request, MonthlyReport $monthlyReport): View
    {
        $defaultMonth = now()->subMonthNoOverflow()->format('Y-m');
        $requestedMonth = $request->query('month');
        $month = $this->isValidMonth($requestedMonth) ? $requestedMonth : $defaultMonth;

        $loadedReport = $monthlyReport->load($month);
        $report = is_array($loadedReport) ? $loadedReport : [];

        $totalMeasured = 0.0;
        $totalExpected = 0.0;
        $totalBudget = 0.0;

        foreach ($report as $row) {
            if (! is_array($row)) {
                continue;
            }

            $totalMeasured += $this->toFloat($row['Energy_Measured'] ?? 0);
            $totalExpected += $this->toFloat($row['Energy_Expected'] ?? 0);
            $totalBudget += $this->toFloat($row['Energy_Budget'] ?? 0);
        }

        return view('report.monthly', [
            'report' => $report,
            'month' => $month,
            'defaultMonth' => $defaultMonth,
            'summary' => [
                'projects' => count($report),
                'energy_measured' => number_format($totalMeasured, 1),
                'energy_expected' => number_format($totalExpected, 1),
                'energy_budget' => number_format($totalBudget, 1),
            ],
        ]);
    }

    /**
     * Generate and download the monthly report as an Excel file.
     */
    public function download(Request $request, MonthlyReport $monthlyReport): BinaryFileResponse|RedirectResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $loadedReport = $monthlyReport->load($validated['month']);
        $report = is_array($loadedReport) ? $loadedReport : [];

        if ($report === []) {
            return back()->with('error', 'No monthly report data available to download for the selected month.');
        }

        $filename = $monthlyReport->generateXls($report, $validated['month']);

        if (! is_string($filename) || $filename === '' || ! is_file($filename)) {
            return back()->with('error', 'Unable to generate the Excel report for the selected month.');
        }

        return response()->download($filename, basename($filename), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Determine whether the given value is a valid Y-m month string.
     */
    protected function isValidMonth(mixed $value): bool
    {
        if (! is_string($value) || $value === '') {
            return false;
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m', $value);

        return $parsed !== false && $parsed->format('Y-m') === $value;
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
