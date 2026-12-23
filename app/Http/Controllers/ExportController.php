<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportDataRequest;
use App\Models\Project;
use App\Services\DataExport;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    /**
     * Display the raw and interval data exporting form.
     */
    public function index(): View
    {
        $projects = Project::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('export.export', [
            'projects' => $projects,
            'defaultStartDate' => now()->subDay()->toDateString(),
            'defaultEndDate' => now()->toDateString(),
        ]);
    }

    /**
     * Export and download project telemetry data.
     */
    public function download(ExportDataRequest $request, DataExport $dataExport): BinaryFileResponse|RedirectResponse
    {
        set_time_limit(0);

        $validated = $request->validated();
        $params = [
            'project' => (int) $validated['project'],
            'interval' => (int) $validated['interval'],
            'start-time' => $validated['start-time'],
            'end-time' => $validated['end-time'],
        ];

        $filename = $dataExport->export($params);

        if (! is_string($filename) || $filename === '' || ! is_file($filename)) {
            return back()
                ->withInput()
                ->with('error', 'Unable to generate the export file for the selected parameters.');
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
