<x-layouts.app title="Dashboard">
    <div class="w-full max-w-7xl self-start flex flex-col gap-6">
        @include('dashboard.statsbox')

        <!-- Compact Snapshot Grid -->
        @if (count($data['rows']) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3">
                @foreach ($data['rows'] as $row)
                    @php
                        $headerTone = 'bg-stone-100/90 dark:bg-white/[0.04] text-[#1b1b18] dark:text-[#EDEDEC]';

                        if (($row->error['GCPR'] ?? '') === 'WARN-4') {
                            $headerTone = 'bg-red-600 text-white dark:bg-red-500/90 dark:text-white';
                        }

                        if (($row->error['inverters_generating'] ?? '') === 'WARN-4') {
                            $headerTone = 'bg-amber-500 text-stone-950 dark:bg-amber-400 dark:text-stone-950';
                        }
                    @endphp

                    <article class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
                        <!-- Card Header -->
                        <div class="px-3 py-2.5 flex items-center justify-between gap-2 border-b border-stone-200/70 dark:border-white/10 {{ $headerTone }}">
                            <div class="flex items-center gap-1.5 min-w-0">
                                @if ($host !== 'GCS-AWS' && (! empty($row->camera) || $row->project_id == 9))
                                    <a
                                        href="/project/camera/{{ $row->project_id }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="Site Camera"
                                        aria-label="Site camera for {{ $row->project_name }}"
                                        class="shrink-0 opacity-80 hover:opacity-100 transition-opacity"
                                    >
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                                            <circle cx="12" cy="13" r="3" />
                                        </svg>
                                    </a>
                                @endif

                                <a
                                    href="/project/details/{{ $row->project_id }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="{{ $row->project_name }}"
                                    class="text-xs font-semibold truncate hover:underline"
                                >
                                    {{ $row->project_name }}
                                </a>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <span class="text-[11px] font-medium opacity-85 whitespace-nowrap tabular-nums">
                                    {{ $row->project_size_ac }} kW
                                </span>

                                <a
                                    href="/project/chart/{{ $row->project_id }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="View Chart"
                                    aria-label="View chart for {{ $row->project_name }}"
                                    class="opacity-80 hover:opacity-100 transition-opacity"
                                >
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 19h16M7 15v-4M12 15V7M17 15v-6" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <!-- Card Readings -->
                        <div class="grid grid-cols-3 divide-x divide-stone-200/70 dark:divide-white/10 text-center bg-white dark:bg-[#161615] hover:bg-stone-50/80 dark:hover:bg-white/[0.03] transition-colors">
                            <div class="px-1.5 py-2.5 flex flex-col gap-0.5">
                                <span class="text-[10px] uppercase tracking-wider text-stone-400 dark:text-stone-500">GC PI</span>
                                <span class="text-xs font-semibold text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums">{{ $row->GCPR }}</span>
                            </div>

                            <div class="px-1.5 py-2.5 flex flex-col gap-0.5">
                                <span class="text-[10px] uppercase tracking-wider text-stone-400 dark:text-stone-500">Power</span>
                                <span class="text-xs font-semibold text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums">{{ $row->current_power }} kW</span>
                            </div>

                            <div class="px-1.5 py-2.5 flex flex-col gap-0.5">
                                <span class="text-[10px] uppercase tracking-wider text-stone-400 dark:text-stone-500">Irrad.</span>
                                <span class="text-xs font-semibold text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums">{{ $row->irradiance }} W/m<sup>2</sup></span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs p-10 text-center text-sm text-stone-500 dark:text-stone-400">
                No project snapshot data available.
            </section>
        @endif
    </div>

    @push('meta')
        <meta http-equiv="refresh" content="30">
    @endpush
</x-layouts.app>
