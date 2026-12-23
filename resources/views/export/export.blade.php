<x-layouts.app title="Data Exporting">
    <div class="w-full max-w-3xl self-start flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Tools
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                    Data Exporting
                </h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Export raw device archives or aggregated interval telemetry (5-, 15-, or 60-minute averages).
                </p>
            </div>

            <div class="inline-flex items-center self-start sm:self-auto rounded-md border border-stone-200 dark:border-white/10 bg-white dark:bg-[#161615] p-0.5 text-xs font-medium shrink-0">
                <a
                    href="{{ route('project.export') }}"
                    class="px-3 py-1.5 rounded-sm bg-[#161614] text-white dark:bg-amber-400 dark:text-stone-950"
                >
                    Telemetry
                </a>
                <a
                    href="{{ route('project.export-daily') }}"
                    class="px-3 py-1.5 rounded-sm text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white transition-colors"
                >
                    Daily
                </a>
                <a
                    href="{{ route('project.export-combiner') }}"
                    class="px-3 py-1.5 rounded-sm text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white transition-colors"
                >
                    Combiner
                </a>
            </div>
        </div>

        @if (session('error'))
            <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/25 text-sm text-red-800 dark:text-red-300" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <!-- Export Form Card -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-6 sm:p-8 shadow-xs flex flex-col gap-6">
            <div class="flex flex-col gap-1">
                <h2 class="text-base font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                    Export Parameters
                </h2>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Raw data downloads as a ZIP archive of CSV files; averaged intervals download as an Excel workbook.
                </p>
            </div>

            <form method="POST" action="{{ route('project.export.download') }}" class="flex flex-col gap-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="export-project" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Project
                        </label>
                        <select
                            id="export-project"
                            name="project"
                            required
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                            <option value="">Select a project...</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected((string) old('project') === (string) $project->id)>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project')
                            <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="export-interval" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Interval
                        </label>
                        <select
                            id="export-interval"
                            name="interval"
                            required
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                            <option value="">Select an interval...</option>
                            <option value="1" @selected((string) old('interval') === '1')>Raw data (ZIP)</option>
                            <option value="5" @selected((string) old('interval') === '5')>5 Minutes (average)</option>
                            <option value="15" @selected((string) old('interval') === '15')>15 Minutes (average)</option>
                            <option value="60" @selected((string) old('interval') === '60')>60 Minutes (average)</option>
                        </select>
                        @error('interval')
                            <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="export-start-time" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Start Date (EST)
                        </label>
                        <input
                            id="export-start-time"
                            type="date"
                            name="start-time"
                            value="{{ old('start-time', $defaultStartDate) }}"
                            required
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                        @error('start-time')
                            <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="export-end-time" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            End Date (EST)
                        </label>
                        <input
                            id="export-end-time"
                            type="date"
                            name="end-time"
                            value="{{ old('end-time', $defaultEndDate) }}"
                            required
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                        @error('end-time')
                            <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-3 border-t border-stone-200/80 dark:border-white/10">
                    <p class="text-xs text-stone-500 dark:text-stone-400">
                        Timestamps are exported in Eastern Standard Time (EST). Large ranges may take a moment to prepare.
                    </p>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 cursor-pointer px-5 py-2 rounded-md bg-amber-500 hover:bg-amber-600 text-stone-950 font-medium text-sm transition-colors shadow-xs shrink-0"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3v12M7 10l5 5 5-5M5 20h14" />
                        </svg>
                        <span>Export &amp; Download</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-layouts.app>
