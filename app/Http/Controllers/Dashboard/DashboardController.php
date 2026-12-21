<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

use App\Http\Controllers\Controller;
use App\Services\Snapshot;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $sites = $request->cookie('sites') ?? 'all';
        $mode = $request->cookie('mode') ?? 'full';

        $data = Snapshot::make()->load($sites);
        $host = gethostname();

        if ($mode == 'compact') {
            return view('dashboard.compact', compact('data', 'host'));
        }
        return view('dashboard.full', compact('data', 'host'));
    }

    public function view($mode = 'full')
    {
        // $mode = 'full'|'compact'
        $cookie = cookie('mode', $mode);
        return redirect()->route('dashboard')->withCookie($cookie);
    }

    public function sites($type = 'all')
    {
        // $type = 'all'|'gm'|'rooftop'
        $cookie = cookie('sites', $type);
        return redirect()->route('dashboard')->withCookie($cookie);
    }
}
