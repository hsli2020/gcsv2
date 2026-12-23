<x-layouts.app title="Smart Alerts">
    @php
        $hasCustomRange = $startDate !== $defaultDate || $endDate !== $defaultDate;
    @endphp

    <div class="w-full max-w-6xl self-start flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Tools
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                    Smart Alerts
                </h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    System and device alerts from <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $startDate }}</span> to <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $endDate }}</span>.
                </p>
            </div>

            @if ($projects->isNotEmpty())
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <button
                        type="button"
                        data-accordion-expand-all="smart-alerts-table"
                        class="cursor-pointer px-3 py-1.5 rounded-md border border-stone-200 dark:border-white/15 bg-white dark:bg-[#161615] hover:bg-stone-50 dark:hover:bg-white/5 text-xs font-medium text-stone-700 dark:text-stone-200 transition-colors"
                    >
                        Expand All
                    </button>
                    <button
                        type="button"
                        data-accordion-collapse-all="smart-alerts-table"
                        class="cursor-pointer px-3 py-1.5 rounded-md border border-stone-200 dark:border-white/15 bg-white dark:bg-[#161615] hover:bg-stone-50 dark:hover:bg-white/5 text-xs font-medium text-stone-700 dark:text-stone-200 transition-colors"
                    >
                        Collapse All
                    </button>
                </div>
            @endif
        </div>

        <!-- Filter Toolbar + Alerts Table -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
            <div class="p-4 border-b border-stone-200/80 dark:border-white/10 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
                <form method="GET" action="{{ route('project.alert') }}" class="flex flex-wrap items-center gap-2.5">
                    <label for="alert-start-date" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Start Date
                    </label>
                    <input
                        id="alert-start-date"
                        type="date"
                        name="start"
                        value="{{ $startDate }}"
                        class="px-3 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >

                    <label for="alert-end-date" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] sm:ml-2">
                        End Date
                    </label>
                    <input
                        id="alert-end-date"
                        type="date"
                        name="end"
                        value="{{ $endDate }}"
                        class="px-3 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >

                    <button
                        type="submit"
                        class="cursor-pointer px-4 py-2 rounded-md bg-[#161614] hover:bg-stone-800 text-white dark:bg-white/10 dark:hover:bg-white/15 dark:text-white text-sm font-medium transition-colors"
                    >
                        Query
                    </button>

                    @if ($hasCustomRange)
                        <a
                            href="{{ route('project.alert') }}"
                            class="px-3 py-2 rounded-md border border-stone-200 dark:border-white/15 text-sm text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white transition-colors"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                <div class="lg:w-64">
                    <input
                        type="search"
                        data-alert-group-filter="smart-alerts-table"
                        placeholder="Filter by project name..."
                        aria-label="Filter projects with alerts"
                        class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] placeholder:text-stone-400 dark:placeholder:text-stone-500 focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="smart-alerts-table" class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02] text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <th class="w-10 px-4 py-3 text-center"><span class="sr-only">Expand</span></th>
                            <th class="px-4 py-3">Project</th>
                            <th class="px-4 py-3 text-center">Total Alerts</th>
                            <th class="px-4 py-3 text-center">EnvKit</th>
                            <th class="px-4 py-3 text-center">Inverter</th>
                            <th class="px-4 py-3 text-center">GenMeter</th>
                            <th class="px-4 py-3 text-center">Combiner</th>
                            <th class="px-4 py-3 text-center">Last Updated</th>
                        </tr>
                    </thead>

                    @forelse ($projects as $project)
                        @php
                            $panelId = 'alert-details-'.$project->id;
                        @endphp
                        <tbody
                            data-alert-group="{{ strtolower((string) $project->name) }}"
                            class="border-b border-stone-200/70 dark:border-white/10 last:border-b-0"
                        >
                            <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-4 py-3 text-center">
                                    <button
                                        type="button"
                                        data-accordion-toggle="{{ $panelId }}"
                                        aria-expanded="false"
                                        aria-controls="{{ $panelId }}"
                                        aria-label="Toggle alerts for {{ $project->name }}"
                                        class="inline-flex items-center justify-center cursor-pointer w-7 h-7 rounded-md text-stone-500 dark:text-stone-400 hover:bg-stone-200/60 dark:hover:bg-white/10 hover:text-[#1b1b18] dark:hover:text-white transition-colors"
                                    >
                                        <svg class="w-4 h-4 transition-transform duration-150" data-accordion-chevron viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M6 4l4 4-4 4" />
                                        </svg>
                                    </button>
                                </td>

                                <td class="px-4 py-3 font-medium text-[#1b1b18] dark:text-[#EDEDEC] whitespace-nowrap">
                                    <button
                                        type="button"
                                        data-accordion-toggle="{{ $panelId }}"
                                        class="cursor-pointer hover:text-amber-600 dark:hover:text-amber-400 transition-colors text-left"
                                    >
                                        {{ $project->name }}
                                    </button>
                                </td>

                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/25 tabular-nums">
                                        {{ $project->totalAlerts }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center tabular-nums whitespace-nowrap text-stone-700 dark:text-stone-300">
                                    {{ $project->envkitAlerts > 0 ? $project->envkitAlerts : '—' }}
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums whitespace-nowrap text-stone-700 dark:text-stone-300">
                                    {{ $project->inverterAlerts > 0 ? $project->inverterAlerts : '—' }}
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums whitespace-nowrap text-stone-700 dark:text-stone-300">
                                    {{ $project->genmeterAlerts > 0 ? $project->genmeterAlerts : '—' }}
                                </td>
                                <td class="px-4 py-3 text-center tabular-nums whitespace-nowrap text-stone-700 dark:text-stone-300">
                                    {{ $project->combinerAlerts > 0 ? $project->combinerAlerts : '—' }}
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-stone-500 dark:text-stone-400 tabular-nums whitespace-nowrap">
                                    {{ $project->lastAlertTime ?: '—' }}
                                </td>
                            </tr>

                            <tr id="{{ $panelId }}" data-accordion-panel class="hidden bg-stone-50/60 dark:bg-white/[0.015]">
                                <td colspan="8" class="p-4">
                                    <div class="rounded-lg border border-stone-200/80 dark:border-white/10 bg-white dark:bg-[#121415] overflow-x-auto">
                                        <table class="w-full text-left border-collapse text-xs">
                                            <thead>
                                                <tr class="border-b border-stone-200/80 dark:border-white/10 bg-stone-100/80 dark:bg-white/[0.03] text-[11px] font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                                                    <th class="px-3 py-2 text-center">#</th>
                                                    <th class="px-3 py-2">Time</th>
                                                    <th class="px-3 py-2">Project</th>
                                                    <th class="px-3 py-2">Device</th>
                                                    <th class="px-3 py-2">Devcode</th>
                                                    <th class="px-3 py-2">Alert</th>
                                                    <th class="px-3 py-2">Message</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                                                @foreach ($project->alerts as $alert)
                                                    @php
                                                        $alertType = (string) ($alert->alert ?? '');
                                                    @endphp
                                                    <tr class="hover:bg-stone-50 dark:hover:bg-white/[0.02] transition-colors">
                                                        <td class="px-3 py-2 text-center text-stone-400 dark:text-stone-500 tabular-nums whitespace-nowrap">{{ $loop->iteration }}</td>
                                                        <td class="px-3 py-2 text-stone-600 dark:text-stone-300 tabular-nums whitespace-nowrap">{{ $alert->time }}</td>
                                                        <td class="px-3 py-2 font-medium text-[#1b1b18] dark:text-[#EDEDEC] whitespace-nowrap">{{ $alert->project_name }}</td>
                                                        <td class="px-3 py-2 text-stone-600 dark:text-stone-300 whitespace-nowrap">{{ $alert->devtype ?: '—' }}</td>
                                                        <td class="px-3 py-2 text-stone-600 dark:text-stone-300 whitespace-nowrap">{{ $alert->devcode ?: '—' }}</td>
                                                        <td class="px-3 py-2 whitespace-nowrap">
                                                            <span
                                                                @class([
                                                                    'inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium',
                                                                    'bg-red-500/10 text-red-700 dark:text-red-400 border border-red-500/20' => $alertType === 'NO-DATA' || $alertType === 'ERROR-NOT-ZERO',
                                                                    'bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/25' => $alertType === 'LOW-ENERGY' || $alertType === 'COMBINER-ALERTS',
                                                                    'bg-stone-100 dark:bg-white/10 text-stone-700 dark:text-stone-300' => ! in_array($alertType, ['NO-DATA', 'ERROR-NOT-ZERO', 'LOW-ENERGY', 'COMBINER-ALERTS'], true),
                                                                ])
                                                            >
                                                                {{ $alertType ?: 'ALERT' }}
                                                            </span>
                                                        </td>
                                                        <td class="px-3 py-2 text-stone-700 dark:text-stone-200">{{ $alert->message }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tbody>
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No alerts recorded between {{ $startDate }} and {{ $endDate }}.
                                </td>
                            </tr>
                        </tbody>
                    @endforelse

                    @if ($projects->isNotEmpty())
                        <tbody data-alert-group-empty class="hidden">
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No projects match your filter.
                                </td>
                            </tr>
                        </tbody>
                    @endif
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
