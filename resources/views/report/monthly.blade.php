<x-layouts.app title="Monthly Report">
    <div class="w-full max-w-7xl self-start flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Report
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                    Monthly Report
                </h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Monthly insolation, energy production, and fleet performance for <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $month }}</span>.
                </p>
            </div>

            <form method="POST" action="{{ route('report.monthly.download') }}" class="self-start sm:self-auto">
                @csrf
                <input id="download-report-month" type="hidden" name="month" value="{{ $month }}">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 cursor-pointer px-4 py-2 rounded-md bg-amber-500 hover:bg-amber-600 text-stone-950 font-medium text-sm transition-colors shadow-xs"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v12M7 10l5 5 5-5M5 20h14" />
                    </svg>
                    <span>Download Excel</span>
                </button>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Projects</span>
                <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white tabular-nums">{{ $summary['projects'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Measured Energy (kWh)</span>
                <span class="text-2xl font-semibold tracking-tight text-emerald-600 dark:text-emerald-400 tabular-nums">{{ $summary['energy_measured'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Expected Energy (kWh)</span>
                <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white tabular-nums">{{ $summary['energy_expected'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Budget Energy (kWh)</span>
                <span class="text-2xl font-semibold tracking-tight text-amber-600 dark:text-amber-400 tabular-nums">{{ $summary['energy_budget'] }}</span>
            </div>
        </div>

        <!-- Flash / Validation Error Banner -->
        @if (session('error'))
            <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/25 text-sm text-red-800 dark:text-red-300" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @error('month')
            <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/25 text-sm text-red-800 dark:text-red-300" role="alert">
                {{ $message }}
            </div>
        @enderror

        <!-- Query Toolbar + Report Table -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
            <div class="p-4 border-b border-stone-200/80 dark:border-white/10 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <form method="GET" action="{{ route('report.monthly') }}" class="flex flex-wrap items-center gap-2.5">
                    <label for="report-month" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Select Month
                    </label>
                    <input
                        id="report-month"
                        type="month"
                        name="month"
                        value="{{ $month }}"
                        data-sync-input="download-report-month"
                        class="px-3 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                    <button
                        type="submit"
                        class="cursor-pointer px-4 py-2 rounded-md bg-[#161614] hover:bg-stone-800 text-white dark:bg-white/10 dark:hover:bg-white/15 dark:text-white text-sm font-medium transition-colors"
                    >
                        Query
                    </button>

                    @if ($month !== $defaultMonth)
                        <a
                            href="{{ route('report.monthly') }}"
                            class="px-3 py-2 rounded-md border border-stone-200 dark:border-white/15 text-sm text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white transition-colors"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                <div class="md:w-64">
                    <input
                        type="search"
                        data-table-filter="report"
                        placeholder="Filter by project name..."
                        aria-label="Filter projects in monthly report"
                        class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] placeholder:text-stone-400 dark:placeholder:text-stone-500 focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="report" class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 bg-stone-50/90 dark:bg-white/[0.03] text-[11px] font-semibold uppercase tracking-wider text-stone-600 dark:text-stone-300">
                            <th rowspan="2" class="px-3 py-2.5 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">No.</th>
                            <th rowspan="2" class="px-4 py-2.5 border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Project</th>
                            <th rowspan="2" class="px-3 py-2.5 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Month-Year</th>
                            <th colspan="2" class="px-3 py-2 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Insolation</th>
                            <th colspan="3" class="px-3 py-2 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Energy Production</th>
                            <th colspan="3" class="px-3 py-2 text-center whitespace-nowrap">Performance</th>
                        </tr>
                        <tr class="border-b border-stone-200 dark:border-white/10 bg-stone-50/60 dark:bg-white/[0.015] text-[11px] font-medium text-stone-600 dark:text-stone-300">
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Actual<br><span class="text-stone-400 dark:text-stone-500 font-normal">kWh/m<sup>2</sup></span></th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Reference<br><span class="text-stone-400 dark:text-stone-500 font-normal">kWh/m<sup>2</sup></span></th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Measured<br><span class="text-stone-400 dark:text-stone-500 font-normal">kWh</span></th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Expected<br><span class="text-stone-400 dark:text-stone-500 font-normal">kWh</span></th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Budget<br><span class="text-stone-400 dark:text-stone-500 font-normal">kWh</span></th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Actual /<br>Budget</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Actual /<br>Expected</th>
                            <th class="px-3 py-2 text-right whitespace-nowrap">Weather<br>Performance</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                        @forelse ($report as $id => $data)
                            <tr
                                data-filter-row="{{ strtolower((string) ($data['Project_Name'] ?? '')) }}"
                                class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors"
                            >
                                <td class="px-3 py-2.5 text-center text-stone-500 dark:text-stone-400 border-r border-stone-200/70 dark:border-white/10 tabular-nums whitespace-nowrap">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-4 py-2.5 border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">
                                    <a
                                        href="/project/details/{{ $id }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] hover:text-amber-600 dark:hover:text-amber-400 transition-colors"
                                    >
                                        {{ $data['Project_Name'] ?? '—' }}
                                    </a>
                                </td>
                                <td class="px-3 py-2.5 text-center text-stone-600 dark:text-stone-300 border-r border-stone-200/70 dark:border-white/10 tabular-nums whitespace-nowrap">
                                    {{ $data['Date'] ?? '—' }}
                                </td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Insolation_Actual'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/80 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Insolation_Reference'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Energy_Measured'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Energy_Expected'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/80 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Energy_Budget'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right font-medium border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Actual_Budget'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right font-medium border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Actual_Expected'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right font-medium tabular-nums whitespace-nowrap">{{ $data['Weather_Performance'] ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No monthly report data available for {{ $month }}.
                                </td>
                            </tr>
                        @endforelse

                        @if (count($report) > 0)
                            <tr data-filter-empty class="hidden">
                                <td colspan="11" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No projects match your filter.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
