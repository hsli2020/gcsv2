<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\ProjectLocation;
use Illuminate\View\View;

class ProjectMapController extends Controller
{
    /**
     * Display the interactive Google Map of active project sites.
     */
    public function __invoke(): View
    {
        $locations = ProjectLocation::query()
            ->active()
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'address1', 'address2', 'lat', 'lng'])
            ->map(fn (ProjectLocation $location): array => [
                'id' => $location->id,
                'name' => $location->name ?? '',
                'type' => $location->type ?? '',
                'address1' => $location->address1 ?? '',
                'address2' => $location->address2 ?? '',
                'address' => $location->fullAddress(),
                'lat' => $location->lat,
                'lng' => $location->lng,
            ])
            ->values();

        return view('project.map', [
            'locations' => $locations,
            'googleMapsApiKey' => config('services.google_maps.api_key'),
        ]);
    }
}
