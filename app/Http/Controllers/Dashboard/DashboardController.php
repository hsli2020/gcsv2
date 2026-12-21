<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Snapshot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** @var list<string> */
    public const VALID_MODES = ['full', 'compact'];

    /** @var list<string> */
    public const VALID_SITES = ['all', 'gm', 'rooftop'];

    /**
     * Display the fleet snapshot dashboard.
     */
    public function index(Request $request): View
    {
        $sites = $request->cookie('sites', 'all');
        if (! in_array($sites, self::VALID_SITES, true)) {
            $sites = 'all';
        }

        $mode = $request->cookie('mode', 'full');
        if (! in_array($mode, self::VALID_MODES, true)) {
            $mode = 'full';
        }

        $data = Snapshot::make()->load($sites);
        $host = gethostname() ?: '';

        $viewName = $mode === 'compact' ? 'dashboard.compact' : 'dashboard.full';

        return view($viewName, [
            'data' => $data,
            'host' => $host,
            'sites' => $sites,
            'mode' => $mode,
        ]);
    }

    /**
     * Switch the dashboard display mode cookie ('full' or 'compact').
     */
    public function view(string $mode = 'full'): RedirectResponse
    {
        if (! in_array($mode, self::VALID_MODES, true)) {
            $mode = 'full';
        }

        return redirect()
            ->route('dashboard')
            ->withCookie(cookie('mode', $mode, 60 * 24 * 30));
    }

    /**
     * Switch the dashboard site filter cookie ('all', 'gm', or 'rooftop').
     */
    public function sites(string $type = 'all'): RedirectResponse
    {
        if (! in_array($type, self::VALID_SITES, true)) {
            $type = 'all';
        }

        return redirect()
            ->route('dashboard')
            ->withCookie(cookie('sites', $type, 60 * 24 * 30));
    }
}
