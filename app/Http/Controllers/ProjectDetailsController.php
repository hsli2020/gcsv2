<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ProjectDetails;
use Illuminate\View\View;

class ProjectDetailsController extends Controller
{
    /**
     * Display detailed site specifications and live device readings for a project.
     */
    public function index(Project $project): View
    {
        $today = now()->format('l, F jS Y');
        $now = now()->format('g:i a');

        $projectDetails = new ProjectDetails();
        $details = $projectDetails->get($project);

        return view('project.details', [
            'today' => $today,
            'now' => $now,
            'project' => $project,
            'details' => $details,
        ]);
    }
}
