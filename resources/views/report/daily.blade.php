<x-layouts.app title="Daily Report">
    <div class="w-full max-w-7xl self-start flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Report
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                    Daily Report
                </h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Daily energy production and month-to-date performance for <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $date }}</span>.
                </p>
            </div>

            <form method="POST" action="{{ route('report.daily.download') }}" class="self-start sm:self-auto">
                @csrf
                <input id="download-report-date" type="hidden" name="date" value="{{ $date }}">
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
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Capacity (kW AC)</span>
                <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white tabular-nums">{{ $summary['capacity_ac'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Daily Measured (kWh)</span>
                <span class="text-2xl font-semibold tracking-tight text-emerald-600 dark:text-emerald-400 tabular-nums">{{ $summary['measured_production'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">MTD Total Energy (kWh)</span>
                <span class="text-2xl font-semibold tracking-tight text-amber-600 dark:text-amber-400 tabular-nums">{{ $summary['mtd_energy'] }}</span>
            </div>
        </div>

        <!-- Flash / Validation Error Banner -->
        @if (session('error'))
            <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/25 text-sm text-red-800 dark:text-red-300" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @error('date')
            <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/25 text-sm text-red-800 dark:text-red-300" role="alert">
                {{ $message }}
            </div>
        @enderror

        <!-- Query Toolbar + Report Table -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
            <div class="p-4 border-b border-stone-200/80 dark:border-white/10 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <form method="GET" action="{{ route('report.daily') }}" class="flex flex-wrap items-center gap-2.5">
                    <label for="report-date" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Select Date
                    </label>
                    <input
                        id="report-date"
                        type="date"
                        name="date"
                        value="{{ $date }}"
                        data-sync-input="download-report-date"
                        class="px-3 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                    <button
                        type="submit"
                        class="cursor-pointer px-4 py-2 rounded-md bg-[#161614] hover:bg-stone-800 text-white dark:bg-white/10 dark:hover:bg-white/15 dark:text-white text-sm font-medium transition-colors"
                    >
                        Query
                    </button>

                    @if ($date !== $defaultDate)
                        <a
                            href="{{ route('report.daily') }}"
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
                        aria-label="Filter projects in daily report"
                        class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] placeholder:text-stone-400 dark:placeholder:text-stone-500 focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="report" class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 bg-stone-50/90 dark:bg-white/[0.03] text-[11px] font-semibold uppercase tracking-wider text-stone-600 dark:text-stone-300">
                            <th rowspan="3" class="px-3 py-2.5 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">No.</th>
                            <th rowspan="3" class="px-4 py-2.5 border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Project Name</th>
                            <th rowspan="3" class="px-3 py-2.5 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Date</th>
                            <th colspan="2" rowspan="2" class="px-3 py-2 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Capacity<br>(kW)</th>
                            <th colspan="2" class="px-3 py-2 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Budget Production</th>
                            <th colspan="2" class="px-3 py-2 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Month-to-Date</th>
                            <th colspan="3" class="px-3 py-2 text-center border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Daily Energy Production</th>
                            <th colspan="3" class="px-3 py-2 text-center whitespace-nowrap">Month-to-Date Performance</th>
                        </tr>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 bg-stone-50/70 dark:bg-white/[0.02] text-[11px] font-medium text-stone-600 dark:text-stone-300">
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Monthly Budget</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">IE POA Insolation</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Total Energy</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Total Insolation</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Daily Expected</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Measured Production</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/80 dark:border-white/10 whitespace-nowrap">Measured POA Insolation</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Actual / Budget</th>
                            <th class="px-3 py-2 text-right border-r border-stone-200/70 dark:border-white/10 whitespace-nowrap">Actual / Expected</th>
                            <th class="px-3 py-2 text-right whitespace-nowrap">Weather Performance</th>
                        </tr>
                        <tr class="border-b border-stone-200 dark:border-white/10 bg-stone-50/50 dark:bg-white/[0.01] text-[11px] font-medium text-stone-500 dark:text-stone-400">
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/70 dark:border-white/10">AC</th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/80 dark:border-white/10">DC</th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/70 dark:border-white/10">kWh</th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/80 dark:border-white/10">kWh/m<sup>2</sup></th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/70 dark:border-white/10">kWh</th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/80 dark:border-white/10">kWh/m<sup>2</sup></th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/70 dark:border-white/10">kWh</th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/70 dark:border-white/10">kWh</th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/80 dark:border-white/10">kWh/m<sup>2</sup></th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/70 dark:border-white/10">%</th>
                            <th class="px-3 py-1.5 text-right border-r border-stone-200/70 dark:border-white/10">%</th>
                            <th class="px-3 py-1.5 text-right">%</th>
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
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Capacity_AC'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/80 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Capacity_DC'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Monthly_Budget'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/80 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['IE_Insolation'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Total_Energy'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/80 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Total_Insolation'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Daily_Expected'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Measured_Production'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right border-r border-stone-200/80 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Measured_Insolation'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right font-medium border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Actual_Budget'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right font-medium border-r border-stone-200/60 dark:border-white/10 tabular-nums whitespace-nowrap">{{ $data['Actual_Expected'] ?? '—' }}</td>
                                <td class="px-3 py-2.5 text-right font-medium tabular-nums whitespace-nowrap">{{ $data['Weather_Performance'] ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No daily report data available for {{ $date }}.
                                </td>
                            </tr>
                        @endforelse

                        @if (count($report) > 0)
                            <tr data-filter-empty class="hidden">
                                <td colspan="15" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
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
