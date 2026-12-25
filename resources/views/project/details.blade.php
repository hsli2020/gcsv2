<x-layouts.app :title="$project->name.' - Detailed Site Information'">
    @php
        $displayValue = static function (mixed $value): string {
            if ($value === null || $value === '') {
                return '—';
            }

            return (string) $value;
        };

        $genmeters = is_array($details['genmeters'] ?? null) ? $details['genmeters'] : [];
        $envkits = is_array($details['envkits'] ?? null) ? $details['envkits'] : [];
        $inverters = is_array($details['inverters'] ?? null) ? $details['inverters'] : [];

        $totalInverterPower = 0.0;
        foreach ($inverters as $inverter) {
            $totalInverterPower += (float) str_replace(',', '', (string) ($inverter['power'] ?? 0));
        }

        $historicalRows = [
            ['label' => 'Today', 'data' => $details['today'] ?? []],
            ['label' => 'Yesterday', 'data' => $details['yesterday'] ?? []],
            ['label' => 'Month-to-Date', 'data' => $details['month-to-date'] ?? []],
        ];
    @endphp

    <div class="w-full max-w-6xl self-start flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Project Details
                </span>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                        {{ $project->name }}
                    </h1>
                    @if (! empty($project->type))
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/25 uppercase">
                            {{ $project->type }}
                        </span>
                    @endif
                </div>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    {{ $today }} &middot; {{ $now }}
                </p>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-auto">
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-flex items-center px-3.5 py-2 rounded-md border border-stone-200 dark:border-white/15 bg-white dark:bg-[#161615] hover:bg-stone-50 dark:hover:bg-white/5 text-sm font-medium text-stone-700 dark:text-stone-200 transition-colors"
                >
                    Back to Dashboard
                </a>
            </div>
        </div>

        <!-- Site Specifications & Historical Production -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Site Specifications Card -->
            <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02]">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-600 dark:text-stone-300">
                        Site Specifications
                    </h2>
                </div>

                <dl class="divide-y divide-stone-200/70 dark:divide-white/10 text-sm">
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <dt class="text-stone-500 dark:text-stone-400">AC Size (kW)</dt>
                        <dd class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums">{{ $displayValue($details['ac_size'] ?? null) }}</dd>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <dt class="text-stone-500 dark:text-stone-400">DC Size (kW)</dt>
                        <dd class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums">{{ $displayValue($details['dc_size'] ?? null) }}</dd>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <dt class="text-stone-500 dark:text-stone-400 shrink-0">Address</dt>
                        <dd class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] text-right">{{ $displayValue($details['address'] ?? null) }}</dd>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <dt class="text-stone-500 dark:text-stone-400">Inverter Type</dt>
                        <dd class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $displayValue($details['inverter_type'] ?? null) }}</dd>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <dt class="text-stone-500 dark:text-stone-400">Number of Inverters</dt>
                        <dd class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums">{{ $displayValue($details['num_of_inverters'] ?? null) }}</dd>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <dt class="text-stone-500 dark:text-stone-400">Number of EnvKits</dt>
                        <dd class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums">{{ $displayValue($details['num_of_envkits'] ?? null) }}</dd>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between gap-4">
                        <dt class="text-stone-500 dark:text-stone-400">Number of GenMeters</dt>
                        <dd class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] tabular-nums">{{ $displayValue($details['num_of_genmeters'] ?? null) }}</dd>
                    </div>
                </dl>
            </section>

            <!-- Historical Production Card -->
            <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02]">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-600 dark:text-stone-300">
                        Production &amp; Insolation Summary
                    </h2>
                </div>

                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-stone-200/80 dark:border-white/10 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                                <th class="px-5 py-3">Period</th>
                                <th class="px-5 py-3 text-right">Total Production (kWh)</th>
                                <th class="px-5 py-3 text-right">Total Insolation (W/m<sup>2</sup>)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                            @foreach ($historicalRows as $row)
                                <tr class="hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                    <td class="px-5 py-3.5 font-medium text-[#1b1b18] dark:text-[#EDEDEC] whitespace-nowrap">
                                        {{ $row['label'] }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-medium text-emerald-600 dark:text-emerald-400 tabular-nums whitespace-nowrap">
                                        {{ $displayValue($row['data']['prod'] ?? null) }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right text-stone-700 dark:text-stone-200 tabular-nums whitespace-nowrap">
                                        {{ $displayValue($row['data']['inso'] ?? null) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Meter Generation -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
            <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02] flex items-center justify-between gap-2">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-600 dark:text-stone-300">
                    Meter Generation &mdash; Current Reading
                </h2>
                <span class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">{{ count($genmeters) }} {{ count($genmeters) === 1 ? 'meter' : 'meters' }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <th class="px-5 py-3">Meter Number</th>
                            <th class="px-4 py-3 text-right">kW</th>
                            <th class="px-4 py-3 text-right">VLA (Volts)</th>
                            <th class="px-4 py-3 text-right">VLB (Volts)</th>
                            <th class="px-5 py-3 text-right">VLC (Volts)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                        @forelse ($genmeters as $code => $genmeter)
                            <tr data-code="{{ $code }}" class="hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-5 py-3 font-medium text-[#1b1b18] dark:text-[#EDEDEC] whitespace-nowrap">Meter {{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($genmeter['kvar'] ?? null) }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($genmeter['vla'] ?? null) }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($genmeter['vlb'] ?? null) }}</td>
                                <td class="px-5 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($genmeter['vlc'] ?? null) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No meter readings available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Weather Station -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
            <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02] flex items-center justify-between gap-2">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-600 dark:text-stone-300">
                    Weather Station &mdash; Current Reading
                </h2>
                <span class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">{{ count($envkits) }} {{ count($envkits) === 1 ? 'station' : 'stations' }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <th class="px-5 py-3">Weather Station Number</th>
                            <th class="px-4 py-3 text-right">Insolation (W/m<sup>2</sup>)</th>
                            <th class="px-5 py-3 text-right">Ambient Temperature (&deg;C)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                        @forelse ($envkits as $code => $envkit)
                            <tr data-code="{{ $code }}" class="hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-5 py-3 font-medium text-[#1b1b18] dark:text-[#EDEDEC] whitespace-nowrap">WS {{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($envkit['inso'] ?? null) }}</td>
                                <td class="px-5 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($envkit['oat'] ?? null) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No weather station readings available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Inverters -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
            <div class="px-5 py-3.5 border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02] flex items-center justify-between gap-2">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-600 dark:text-stone-300">
                    Inverter Data &mdash; Current Reading
                </h2>
                <span class="text-xs text-stone-500 dark:text-stone-400 tabular-nums">{{ count($inverters) }} {{ count($inverters) === 1 ? 'inverter' : 'inverters' }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <th class="px-5 py-3">Inverter Number</th>
                            <th class="px-4 py-3 text-right">Power (kW)</th>
                            <th class="px-4 py-3 text-right">VLA (Volts)</th>
                            <th class="px-4 py-3 text-right">VLB (Volts)</th>
                            <th class="px-4 py-3 text-right">VLC (Volts)</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3">Inverter IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                        @forelse ($inverters as $code => $inverter)
                            <tr data-code="{{ $code }}" class="hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                                            {{ $inverter['label'] ?? 'Inverter '.$loop->iteration }}
                                        </span>

                                        @if (! empty($inverter['combiner']) && isset($inverter['number']))
                                            <a
                                                href="/project/combiner/{{ $project->id }}-{{ $inverter['number'] }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center px-2 py-0.5 rounded-sm text-[11px] font-medium border border-red-500/35 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors"
                                            >
                                                Combiner
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right font-medium tabular-nums whitespace-nowrap">{{ $displayValue($inverter['power'] ?? null) }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($inverter['vla'] ?? null) }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($inverter['vlb'] ?? null) }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ $displayValue($inverter['vlc'] ?? null) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-stone-700 dark:text-stone-300">{{ $displayValue($inverter['status'] ?? null) }}</td>
                                <td class="px-5 py-3 whitespace-nowrap font-mono text-xs text-stone-500 dark:text-stone-400">{{ $displayValue($inverter['ip'] ?? null) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No inverter readings available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if (count($inverters) > 0)
                        <tfoot>
                            <tr class="border-t border-stone-200 dark:border-white/15 bg-stone-50/80 dark:bg-white/[0.02] text-sm font-semibold text-[#1b1b18] dark:text-white">
                                <td class="px-5 py-3">Total</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ number_format($totalInverterPower, 2) }}</td>
                                <td colspan="5"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
