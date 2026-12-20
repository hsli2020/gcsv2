<x-layouts.app title="Sites Map">
    <div class="w-full max-w-7xl self-start flex flex-col gap-6">
        <!-- Page Header & Filter Controls -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Tools
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                    Sites Map
                </h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Showing <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]" data-visible-count>{{ $locations->count() }}</span> of {{ $locations->count() }} active solar project sites. Click any marker to view its name and address.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    data-type-filter="all"
                    aria-pressed="true"
                    class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium border transition-colors bg-[#161614] text-white border-[#161614] dark:bg-amber-400 dark:text-stone-950 dark:border-amber-400"
                >
                    <span>All Sites</span>
                </button>
                <button
                    type="button"
                    data-type-filter="GroundMount"
                    aria-pressed="false"
                    class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium border transition-colors bg-white dark:bg-[#161615] text-stone-700 dark:text-stone-200 border-stone-200 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/25"
                >
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>GroundMount</span>
                </button>
                <button
                    type="button"
                    data-type-filter="RoofTop"
                    aria-pressed="false"
                    class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium border transition-colors bg-white dark:bg-[#161615] text-stone-700 dark:text-stone-200 border-stone-200 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/25"
                >
                    <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                    <span>RoofTop</span>
                </button>
                <button
                    type="button"
                    data-reset-bounds
                    class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium border border-stone-200 dark:border-white/10 bg-white dark:bg-[#161615] text-stone-700 dark:text-stone-200 hover:border-stone-300 dark:hover:border-white/25 transition-colors"
                >
                    Reset View
                </button>
            </div>
        </div>

        @if (blank($googleMapsApiKey))
            <div class="px-4 py-3 rounded-lg bg-amber-500/10 border border-amber-500/30 text-sm text-amber-900 dark:text-amber-200" role="alert">
                Google Maps API key is not configured. Set <code class="font-mono text-xs px-1.5 py-0.5 rounded-xs bg-amber-500/15">GOOGLE_MAPS_API_KEY</code> in your <code class="font-mono text-xs px-1.5 py-0.5 rounded-xs bg-amber-500/15">.env</code> file to display the interactive map.
            </div>
        @endif

        <div
            data-map-error
            class="hidden px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/30 text-sm text-red-800 dark:text-red-300"
            role="alert"
        >
            Failed to load Google Maps. Please verify that your <code class="font-mono text-xs px-1.5 py-0.5 rounded-xs bg-red-500/15">GOOGLE_MAPS_API_KEY</code> is valid and has the Maps JavaScript API enabled.
        </div>

        <!-- Map + Sites Sidebar -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Google Map Canvas -->
            <div class="lg:col-span-8 xl:col-span-9 rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 overflow-hidden shadow-xs">
                <div
                    id="project-map"
                    data-project-map
                    data-google-maps-key="{{ $googleMapsApiKey ?? '' }}"
                    class="w-full h-[500px] lg:h-[660px] bg-stone-100 dark:bg-[#101315] flex items-center justify-center text-sm text-stone-500 dark:text-stone-400"
                >
                    @if (filled($googleMapsApiKey))
                        <span>Loading Google Maps...</span>
                    @else
                        <span>Map preview unavailable until GOOGLE_MAPS_API_KEY is configured.</span>
                    @endif
                </div>
            </div>

            <!-- Active Sites List -->
            <aside class="lg:col-span-4 xl:col-span-3 rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs flex flex-col overflow-hidden">
                <div class="p-4 border-b border-stone-200/80 dark:border-white/10 flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                            Active Sites
                        </h2>
                        <span class="text-xs text-stone-500 dark:text-stone-400" data-list-count>
                            {{ $locations->count() }}
                        </span>
                    </div>

                    <input
                        type="search"
                        data-site-search
                        placeholder="Search site name or address..."
                        aria-label="Search active sites"
                        class="w-full px-3 py-1.5 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] placeholder:text-stone-400 dark:placeholder:text-stone-500 focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                </div>

                <div class="divide-y divide-stone-200/70 dark:divide-white/10 max-h-[420px] lg:max-h-[556px] overflow-y-auto" data-site-list>
                    @forelse ($locations as $location)
                        <button
                            type="button"
                            data-site-item
                            data-site-id="{{ $location['id'] }}"
                            data-site-type="{{ $location['type'] }}"
                            data-site-search-text="{{ strtolower(trim($location['name'].' '.$location['address'].' '.$location['type'])) }}"
                            class="w-full text-left cursor-pointer px-4 py-3 hover:bg-stone-50 dark:hover:bg-white/5 transition-colors flex flex-col gap-1"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 min-w-0">
                                    <span
                                        @class([
                                            'w-2 h-2 rounded-full shrink-0',
                                            'bg-amber-500' => $location['type'] === 'GroundMount',
                                            'bg-sky-500' => $location['type'] === 'RoofTop',
                                            'bg-emerald-500' => ! in_array($location['type'], ['GroundMount', 'RoofTop'], true),
                                        ])
                                    ></span>
                                    <span class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC] truncate">
                                        {{ $location['name'] }}
                                    </span>
                                </span>

                                @if ($location['type'] !== '')
                                    <span class="text-[11px] shrink-0 px-2 py-0.5 rounded-full bg-stone-100 dark:bg-white/10 text-stone-600 dark:text-stone-300">
                                        {{ $location['type'] }}
                                    </span>
                                @endif
                            </div>

                            @if ($location['address'] !== '')
                                <p class="text-xs text-stone-500 dark:text-stone-400 pl-4 leading-snug">
                                    {{ $location['address'] }}
                                </p>
                            @endif
                        </button>
                    @empty
                        <div class="px-4 py-8 text-center text-sm text-stone-500 dark:text-stone-400">
                            No active project locations found.
                        </div>
                    @endforelse

                    <div data-empty-search class="hidden px-4 py-8 text-center text-sm text-stone-500 dark:text-stone-400">
                        No sites match your filter.
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" id="project-map-locations">@json($locations)</script>
</x-layouts.app>
