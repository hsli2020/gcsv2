<x-layouts.app title="Monthly Budgets">
    @php
        $monthNames = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];
        $hasCustomFilter = ($id !== null && $id !== $defaultProjectId) || $selectedYear !== null;
    @endphp

    <div class="w-full max-w-6xl self-start flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Report
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                    Monthly Budgets
                </h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    @if ($curprj)
                        Monthly energy production budgets and reference POA insolation for <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $curprj->name }}</span>@if ($selectedYear) ({{ $selectedYear }})@endif.
                    @else
                        Monthly energy production budgets and reference POA insolation by project.
                    @endif
                </p>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Monthly Entries</span>
                <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white tabular-nums">{{ $summary['records'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Years Covered</span>
                <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white tabular-nums">{{ $summary['years'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Budget (kWh)</span>
                <span class="text-2xl font-semibold tracking-tight text-emerald-600 dark:text-emerald-400 tabular-nums">{{ $summary['total_budget'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Insolation (kWh/m<sup>2</sup>)</span>
                <span class="text-2xl font-semibold tracking-tight text-amber-600 dark:text-amber-400 tabular-nums">{{ $summary['total_insolation'] }}</span>
            </div>
        </div>

        <!-- Filter Toolbar + Budget Table -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
            <form method="GET" action="{{ route('report.budget') }}" class="p-4 border-b border-stone-200/80 dark:border-white/10 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <label for="budget-project" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Project
                    </label>
                    <select
                        id="budget-project"
                        name="id"
                        class="min-w-52 px-3 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                        @forelse ($projects as $project)
                            <option value="{{ $project->id }}" @selected($id === $project->id)>{{ $project->name }}</option>
                        @empty
                            <option value="">No projects available</option>
                        @endforelse
                    </select>

                    @if ($availableYears->isNotEmpty())
                        <label for="budget-year" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] sm:ml-2">
                            Year
                        </label>
                        <select
                            id="budget-year"
                            name="year"
                            class="px-3 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                            <option value="">All Years</option>
                            @foreach ($availableYears as $yearOption)
                                <option value="{{ $yearOption }}" @selected($selectedYear === $yearOption)>{{ $yearOption }}</option>
                            @endforeach
                        </select>
                    @endif

                    <button
                        type="submit"
                        class="cursor-pointer px-4 py-2 rounded-md bg-[#161614] hover:bg-stone-800 text-white dark:bg-white/10 dark:hover:bg-white/15 dark:text-white text-sm font-medium transition-colors"
                    >
                        Query
                    </button>

                    @if ($hasCustomFilter)
                        <a
                            href="{{ route('report.budget') }}"
                            class="px-3 py-2 rounded-md border border-stone-200 dark:border-white/15 text-sm text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white transition-colors"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table id="budget" class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02] text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <th class="px-5 py-3">Project Name</th>
                            <th class="px-4 py-3 text-center">Year</th>
                            <th class="px-4 py-3">Month</th>
                            <th class="px-5 py-3 text-right">Budget (kWh)</th>
                            <th class="px-5 py-3 text-right">Insolation (kWh/m<sup>2</sup>)</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                        @forelse ($budgets as $budget)
                            <tr class="hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-5 py-3 font-medium text-[#1b1b18] dark:text-[#EDEDEC] whitespace-nowrap">
                                    {{ $curprj?->name ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-center text-stone-600 dark:text-stone-300 tabular-nums whitespace-nowrap">
                                    {{ $budget->year }}
                                </td>
                                <td class="px-4 py-3 text-stone-700 dark:text-stone-200 whitespace-nowrap">
                                    <span class="tabular-nums text-stone-400 dark:text-stone-500 mr-1.5">{{ str_pad((string) $budget->month, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span>{{ $monthNames[$budget->month] ?? $budget->month }}</span>
                                </td>
                                <td class="px-5 py-3 text-right font-medium text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums whitespace-nowrap">
                                    {{ number_format((float) $budget->budget, 2) }}
                                </td>
                                <td class="px-5 py-3 text-right text-stone-700 dark:text-stone-200 tabular-nums whitespace-nowrap">
                                    {{ number_format((float) $budget->insolation, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                                    @if ($curprj)
                                        No monthly budget data found for {{ $curprj->name }}.
                                    @else
                                        No project budget data available.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if ($budgets->isNotEmpty())
                        <tfoot>
                            <tr class="border-t border-stone-200 dark:border-white/15 bg-stone-50/80 dark:bg-white/[0.02] text-sm font-semibold text-[#1b1b18] dark:text-white">
                                <td colspan="3" class="px-5 py-3 text-right uppercase text-xs tracking-wider text-stone-500 dark:text-stone-400">
                                    Total
                                </td>
                                <td class="px-5 py-3 text-right tabular-nums whitespace-nowrap">
                                    {{ $summary['total_budget'] }}
                                </td>
                                <td class="px-5 py-3 text-right tabular-nums whitespace-nowrap">
                                    {{ $summary['total_insolation'] }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
