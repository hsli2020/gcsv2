<x-layouts.app title="Dashboard">
    @php
        $warningStyles = [
            'WARN-1' => 'font-semibold text-blue-600 dark:text-blue-400',
            'WARN-2' => 'font-semibold text-purple-600 dark:text-purple-400',
            'WARN-3' => 'font-semibold text-red-600 dark:text-red-400',
            'WARN-4' => 'font-semibold bg-red-600 text-white dark:bg-red-500/90 dark:text-white',
        ];

        $cellWarningClass = static function (object $row, string $key) use ($warningStyles): string {
            $level = $row->error[$key] ?? '';

            return $warningStyles[$level] ?? '';
        };
    @endphp

    <div class="w-full max-w-7xl self-start flex flex-col gap-6">
        @include('dashboard.statsbox')

        <!-- Snapshot Table -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm" data-sortable-table>
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02] text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <th class="px-4 py-3 cursor-pointer select-none hover:text-[#1b1b18] dark:hover:text-white" data-sort-col="0" data-sort-type="text">
                                Site
                            </th>
                            <th class="px-3 py-3 text-center">Chart</th>
                            <th class="px-3 py-3 text-right cursor-pointer select-none hover:text-[#1b1b18] dark:hover:text-white" data-sort-col="2" data-sort-type="number">
                                GC PI
                            </th>
                            <th class="px-3 py-3 text-right cursor-pointer select-none hover:text-[#1b1b18] dark:hover:text-white" data-sort-col="3" data-sort-type="number">
                                Project Size<br>(AC)
                            </th>
                            <th class="px-3 py-3 text-right cursor-pointer select-none hover:text-[#1b1b18] dark:hover:text-white" data-sort-col="4" data-sort-type="number">
                                Inverter Power<br>(kW)
                            </th>
                            <th class="px-3 py-3 text-right cursor-pointer select-none hover:text-[#1b1b18] dark:hover:text-white" data-sort-col="5" data-sort-type="number">
                                Irradiance<br>(W/m<sup>2</sup>)
                            </th>
                            <th class="px-3 py-3 text-center cursor-pointer select-none hover:text-[#1b1b18] dark:hover:text-white" data-sort-col="6" data-sort-type="number">
                                Inverters<br>Generating
                            </th>
                            <th class="px-3 py-3 text-center cursor-pointer select-none hover:text-[#1b1b18] dark:hover:text-white" data-sort-col="7" data-sort-type="number">
                                Devices<br>Communicating
                            </th>
                            <th class="px-4 py-3 text-center cursor-pointer select-none hover:text-[#1b1b18] dark:hover:text-white" data-sort-col="8" data-sort-type="text">
                                Data Received<br>(EST)
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                        @forelse ($data['rows'] as $row)
                            <tr class="hover:bg-stone-50/80 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap" data-sort-value="{{ strtolower($row->project_name) }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <a
                                            href="/project/details/{{ $row->project_id }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] hover:text-amber-600 dark:hover:text-amber-400 transition-colors"
                                        >
                                            {{ $row->project_name }}
                                        </a>

                                        <div class="inline-flex items-center gap-1.5 shrink-0">
                                            @if (! empty($row->camera_link))
                                                <a
                                                    href="{{ $row->camera_link }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="External Camera"
                                                    aria-label="External camera for {{ $row->project_name }}"
                                                    class="text-stone-400 hover:text-amber-600 dark:hover:text-amber-400 transition-colors"
                                                >
                                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                                                        <circle cx="12" cy="13" r="3" />
                                                    </svg>
                                                </a>
                                            @endif

                                            @if ($host !== 'GCS-AWS-New')
                                                @if (! empty($row->camera))
                                                    <a
                                                        href="/project/camera/{{ $row->project_id }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        title="Site Camera"
                                                        aria-label="Site camera for {{ $row->project_name }}"
                                                        class="text-stone-400 hover:text-amber-600 dark:hover:text-amber-400 transition-colors"
                                                    >
                                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                                                            <circle cx="12" cy="13" r="3" />
                                                        </svg>
                                                    </a>
                                                @endif

                                                @if ($row->project_id == 45 && auth()->id() !== 10)
                                                    {{-- Northwind (user ID 10) is not allowed to see Newboro 4 camera --}}
                                                    <a
                                                        href="/project/newboro4"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        title="Newboro 4 Camera"
                                                        aria-label="Newboro 4 camera"
                                                        class="text-stone-400 hover:text-amber-600 dark:hover:text-amber-400 transition-colors"
                                                    >
                                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                                                            <circle cx="12" cy="13" r="3" />
                                                        </svg>
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    <a
                                        href="/project/chart/{{ $row->project_id }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="View Chart"
                                        aria-label="View chart for {{ $row->project_name }}"
                                        class="inline-flex items-center justify-center p-1.5 rounded-md text-stone-500 dark:text-stone-400 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-stone-100 dark:hover:bg-white/5 transition-colors"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 19h16M7 15v-4M12 15V7M17 15v-6" />
                                        </svg>
                                    </a>
                                </td>

                                <td class="px-3 py-3 text-right whitespace-nowrap tabular-nums {{ $cellWarningClass($row, 'GCPR') }}" data-sort-value="{{ $row->raw_gcpr ?? 0 }}">
                                    {{ $row->GCPR }}
                                </td>

                                <td class="px-3 py-3 text-right whitespace-nowrap tabular-nums {{ $cellWarningClass($row, 'project_size_ac') }}" data-sort-value="{{ $row->raw_project_size_ac ?? 0 }}">
                                    {{ $row->project_size_ac }}
                                </td>

                                <td class="px-3 py-3 text-right whitespace-nowrap tabular-nums {{ $cellWarningClass($row, 'current_power') }}" data-sort-value="{{ $row->raw_current_power ?? 0 }}">
                                    {{ $row->current_power }}
                                </td>

                                <td class="px-3 py-3 text-right whitespace-nowrap tabular-nums {{ $cellWarningClass($row, 'irradiance') }}" data-sort-value="{{ $row->raw_irradiance ?? 0 }}">
                                    {{ $row->irradiance }}
                                </td>

                                <td class="px-3 py-3 text-center whitespace-nowrap tabular-nums {{ $cellWarningClass($row, 'inverters_generating') }}" data-sort-value="{{ $row->raw_inverters_generating ?? 0 }}">
                                    {{ $row->inverters_generating }}
                                </td>

                                <td class="px-3 py-3 text-center whitespace-nowrap tabular-nums {{ $cellWarningClass($row, 'devices_communicating') }}" data-sort-value="{{ $row->raw_devices_communicating ?? 0 }}">
                                    {{ $row->devices_communicating }}
                                </td>

                                <td class="px-4 py-3 text-center whitespace-nowrap text-xs text-stone-500 dark:text-stone-400 tabular-nums {{ $cellWarningClass($row, 'last_com') }}" data-sort-value="{{ $row->last_com }}">
                                    {{ $row->last_com }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No project snapshot data available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @push('meta')
        <meta http-equiv="refresh" content="30">
    @endpush
</x-layouts.app>
