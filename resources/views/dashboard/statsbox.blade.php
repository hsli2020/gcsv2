@php
    $siteLabels = [
        'all' => 'All Sites',
        'gm' => 'GM Sites',
        'rooftop' => 'Rooftop Sites',
    ];
    $activeSites = $sites ?? 'all';
    $activeMode = $mode ?? 'full';
    $activeSiteLabel = $siteLabels[$activeSites] ?? 'All Sites';
@endphp

<!-- Dashboard Header -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div class="flex flex-col gap-1">
        <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
            Dashboard
        </span>
        <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
            Fleet Snapshot
        </h1>
        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
            Showing <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $activeSiteLabel }}</span> &middot; Auto-refreshes every 30s
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <div class="inline-flex items-center rounded-md border border-stone-200 dark:border-white/10 bg-white dark:bg-[#161615] p-0.5 text-xs font-medium">
            @foreach ($siteLabels as $siteKey => $siteLabel)
                <a
                    href="{{ route('dashboard.sites', ['type' => $siteKey]) }}"
                    @class([
                        'px-3 py-1.5 rounded-sm transition-colors',
                        'bg-[#161614] text-white dark:bg-amber-400 dark:text-stone-950' => $activeSites === $siteKey,
                        'text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white' => $activeSites !== $siteKey,
                    ])
                >
                    {{ $siteLabel }}
                </a>
            @endforeach
        </div>

        <div class="inline-flex items-center rounded-md border border-stone-200 dark:border-white/10 bg-white dark:bg-[#161615] p-0.5 text-xs font-medium">
            <a
                href="{{ route('dashboard.view', ['mode' => 'full']) }}"
                @class([
                    'px-3 py-1.5 rounded-sm transition-colors',
                    'bg-[#161614] text-white dark:bg-amber-400 dark:text-stone-950' => $activeMode !== 'compact',
                    'text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white' => $activeMode === 'compact',
                ])
            >
                Full View
            </a>
            <a
                href="{{ route('dashboard.view', ['mode' => 'compact']) }}"
                @class([
                    'px-3 py-1.5 rounded-sm transition-colors',
                    'bg-[#161614] text-white dark:bg-amber-400 dark:text-stone-950' => $activeMode === 'compact',
                    'text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white' => $activeMode !== 'compact',
                ])
            >
                Compact View
            </a>
        </div>
    </div>
</div>

<!-- Summary Stats -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
    <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex items-center justify-between gap-3">
        <div class="flex flex-col gap-1 min-w-0">
            <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Size (kWAC)</span>
            <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white">{{ $data['total']['project_size_ac'] }}</span>
        </div>
        <span class="w-9 h-9 rounded-md shrink-0 bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 19h18M5 15l4-5 4 3 6-7" />
            </svg>
        </span>
    </div>

    <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex items-center justify-between gap-3">
        <div class="flex flex-col gap-1 min-w-0">
            <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Projects</span>
            <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white">{{ count($data['rows']) }}</span>
        </div>
        <span class="w-9 h-9 rounded-md shrink-0 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="12" rx="1.5" />
                <path d="M9 4v12M15 4v12M3 10h18M8 20h8M12 16v4" />
            </svg>
        </span>
    </div>

    <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex items-center justify-between gap-3">
        <div class="flex flex-col gap-1 min-w-0">
            <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Current Power (kW)</span>
            <span class="text-2xl font-semibold tracking-tight text-emerald-600 dark:text-emerald-400">{{ $data['total']['current_power'] }}</span>
        </div>
        <span class="w-9 h-9 rounded-md shrink-0 bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M13 2 4 14h7l-1 8 10-12h-7l0-8Z" />
            </svg>
        </span>
    </div>

    <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex items-center justify-between gap-3">
        <div class="flex flex-col gap-1 min-w-0">
            <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Avg Irradiance (W/m<sup>2</sup>)</span>
            <span class="text-2xl font-semibold tracking-tight text-amber-600 dark:text-amber-400">{{ $data['total']['average_irradiance'] }}</span>
        </div>
        <span class="w-9 h-9 rounded-md shrink-0 bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4" />
                <path d="M12 2v2.5M12 19.5V22M4.93 4.93l1.77 1.77M17.3 17.3l1.77 1.77M2 12h2.5M19.5 12H22M4.93 19.07l1.77-1.77M17.3 6.7l1.77-1.77" />
            </svg>
        </span>
    </div>

    <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex items-center justify-between gap-3 col-span-2 sm:col-span-1">
        <div class="flex flex-col gap-1 min-w-0">
            <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Performance</span>
            <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white">{{ $data['total']['performance'] }}%</span>
        </div>
        <span class="w-9 h-9 rounded-md shrink-0 bg-lime-500/10 text-lime-600 dark:text-lime-400 flex items-center justify-center">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 19h16M7 15v-4M12 15V7M17 15v-6" />
            </svg>
        </span>
    </div>
</div>
