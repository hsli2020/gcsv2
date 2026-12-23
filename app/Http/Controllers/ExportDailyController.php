<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportDateRangeRequest;
use App\Models\Project;
use App\Services\DataExport;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportDailyController extends Controller
{
    /**
     * Display the daily data exporting form.
     */
    public function index(): View
    {
        $projects = Project::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('export.daily', [
            'projects' => $projects,
            'defaultStartDate' => now()->subDays(7)->toDateString(),
            'defaultEndDate' => now()->toDateString(),
        ]);
    }

    /**
     * Export and download daily project summary data.
     */
    public function download(ExportDateRangeRequest $request, DataExport $dataExport): BinaryFileResponse|RedirectResponse
    {
        set_time_limit(0);

        $validated = $request->validated();
        $params = [
            'project' => (int) $validated['project'],
            'start-time' => $validated['start-time'],
            'end-time' => $validated['end-time'],
        ];

        $filename = $dataExport->exportDaily($params);

        if (! is_string($filename) || $filename === '' || ! is_file($filename)) {
            return back()
                ->withInput()
                ->with('error', 'Unable to generate the daily export file for the selected parameters.');
        }

        return response()->download($filename, basename($filename), [
            'Content-Type' => $this->contentTypeFor($filename),
        ]);
    }

    /**
     * Determine the appropriate MIME type for an exported file.
     */
    protected function contentTypeFor(string $filename): string
    {
        return match (strtolower(pathinfo($filename, PATHINFO_EXTENSION))) {
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'zip' => 'application/zip',
            'csv' => 'text/csv',
            default => 'application/octet-stream',
        };
    }
}
