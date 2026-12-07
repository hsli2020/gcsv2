<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} — Solar Power Operations</title>

        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#FAFAF7] dark:bg-[#0B0D0E] text-[#161614] dark:text-[#EDEDEC] min-h-screen flex flex-col antialiased selection:bg-amber-200 selection:text-amber-950 dark:selection:bg-amber-500/30 dark:selection:text-amber-100">
        <!-- Top Navigation -->
        <header class="sticky top-0 z-30 border-b border-stone-200/80 dark:border-white/10 bg-[#FAFAF7]/85 dark:bg-[#0B0D0E]/85 backdrop-blur-md">
            <div class="max-w-6xl mx-auto px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                    <span class="w-8 h-8 rounded-md bg-amber-500/15 dark:bg-amber-400/15 border border-amber-500/30 dark:border-amber-400/25 flex items-center justify-center text-amber-600 dark:text-amber-400 transition-colors group-hover:bg-amber-500/25">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2.5M12 19.5V22M4.93 4.93l1.77 1.77M17.3 17.3l1.77 1.77M2 12h2.5M19.5 12H22M4.93 19.07l1.77-1.77M17.3 6.7l1.77-1.77" />
                        </svg>
                    </span>
                    <span class="font-semibold tracking-tight text-sm sm:text-base text-[#161614] dark:text-[#EDEDEC]">
                        {{ config('app.name', 'Laravel') }}
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-7 text-sm text-stone-600 dark:text-stone-400">
                    <a href="#overview" class="hover:text-[#161614] dark:hover:text-white transition-colors">Overview</a>
                    <a href="#capabilities" class="hover:text-[#161614] dark:hover:text-white transition-colors">Capabilities</a>
                    <a href="#workflow" class="hover:text-[#161614] dark:hover:text-white transition-colors">How It Works</a>
                </nav>

                @if (Route::has('login'))
                    <div class="flex items-center gap-3 text-sm">
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex items-center px-4 py-1.5 rounded-md bg-[#161614] hover:bg-stone-800 text-white dark:bg-amber-400 dark:hover:bg-amber-300 dark:text-stone-950 font-medium transition-colors"
                            >
                                Dashboard
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex items-center cursor-pointer px-3.5 py-1.5 rounded-md border border-stone-300 dark:border-white/15 hover:border-stone-400 dark:hover:border-white/30 text-stone-700 dark:text-stone-200 font-medium transition-colors"
                                >
                                    Log out
                                </button>
                            </form>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-md bg-[#161614] hover:bg-stone-800 text-white dark:bg-amber-400 dark:hover:bg-amber-300 dark:text-stone-950 font-medium transition-colors"
                            >
                                <span>Log in</span>
                                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3.5 8h9M8.5 4l4 4-4 4" />
                                </svg>
                            </a>
                        @endauth
                    </div>
                @endif
            </div>
        </header>

        <main class="flex-1">
            <!-- Hero Section -->
            <section id="overview" class="relative overflow-hidden">
                <!-- Subtle sunlit radial glow -->
                <div class="pointer-events-none absolute inset-x-0 -top-24 h-[420px] bg-[radial-gradient(ellipse_at_top,rgba(245,158,11,0.16),transparent_65%)] dark:bg-[radial-gradient(ellipse_at_top,rgba(251,191,36,0.12),transparent_65%)]" aria-hidden="true"></div>

                <div class="relative max-w-6xl mx-auto px-6 lg:px-8 pt-16 pb-20 lg:pt-24 lg:pb-28">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                        <!-- Hero Copy -->
                        <div class="lg:col-span-6 flex flex-col gap-6">
                            <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-amber-500/10 dark:bg-amber-400/10 border border-amber-500/25 dark:border-amber-400/20 text-xs font-medium text-amber-800 dark:text-amber-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span>Utility &amp; Commercial Solar Power Platform</span>
                            </div>

                            <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight leading-[1.1] text-[#161614] dark:text-white">
                                Harness every ray with precision solar operations.
                            </h1>

                            <p class="text-base sm:text-lg leading-relaxed text-stone-600 dark:text-stone-400 max-w-xl">
                                Monitor photovoltaic arrays, track real-time inverter generation, and maximize clean energy yield across every site from one unified operations portal.
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                @auth
                                    <a
                                        href="{{ route('dashboard') }}"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-amber-500 hover:bg-amber-600 text-stone-950 font-medium text-sm transition-colors shadow-xs"
                                    >
                                        <span>Open Operations Dashboard</span>
                                        <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3.5 8h9M8.5 4l4 4-4 4" />
                                        </svg>
                                    </a>
                                @else
                                    @if (Route::has('login'))
                                        <a
                                            href="{{ route('login') }}"
                                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-amber-500 hover:bg-amber-600 text-stone-950 font-medium text-sm transition-colors shadow-xs"
                                        >
                                            <span>Sign in to Portal</span>
                                            <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3.5 8h9M8.5 4l4 4-4 4" />
                                            </svg>
                                        </a>
                                    @endif
                                @endauth

                                <a
                                    href="#capabilities"
                                    class="inline-flex items-center px-5 py-2.5 rounded-md border border-stone-300 dark:border-white/15 hover:border-stone-400 dark:hover:border-white/30 bg-white/70 dark:bg-white/5 text-stone-800 dark:text-stone-200 font-medium text-sm transition-colors"
                                >
                                    Explore Capabilities
                                </a>
                            </div>
                        </div>

                        <!-- Solar Telemetry Preview Card -->
                        <div class="lg:col-span-6">
                            <div class="rounded-2xl bg-white dark:bg-[#121517] border border-stone-200/90 dark:border-white/10 shadow-xl shadow-stone-900/5 dark:shadow-black/40 p-6 flex flex-col gap-6">
                                <!-- Card Header -->
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-xs font-medium uppercase tracking-wider text-stone-500 dark:text-stone-400">
                                            Live Fleet Generation
                                        </span>
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-3xl font-semibold tracking-tight text-[#161614] dark:text-white">48.6 MW</span>
                                            <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400">+6.4% vs forecast</span>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-xs font-medium text-emerald-700 dark:text-emerald-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Grid Synced
                                    </span>
                                </div>

                                <!-- Solar Irradiance / Output SVG Curve -->
                                <div class="rounded-xl bg-[#FAFAF7] dark:bg-[#0B0D0E] border border-stone-200/70 dark:border-white/5 p-4 flex flex-col gap-3">
                                    <div class="flex items-center justify-between text-xs text-stone-500 dark:text-stone-400">
                                        <span>Daily PV Generation Curve</span>
                                        <span class="font-medium text-amber-600 dark:text-amber-400">Peak 12:45 · 51.2 MW</span>
                                    </div>

                                    <svg viewBox="0 0 420 150" class="w-full h-auto overflow-visible" role="img" aria-label="Solar generation curve peaking at midday">
                                        <defs>
                                            <linearGradient id="solarAreaGradient" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.32" />
                                                <stop offset="100%" stop-color="#f59e0b" stop-opacity="0.02" />
                                            </linearGradient>
                                        </defs>

                                        <!-- Horizontal Grid Lines -->
                                        <g class="stroke-stone-200 dark:stroke-white/10" stroke-width="1" stroke-dasharray="3 4">
                                            <line x1="0" y1="25" x2="420" y2="25" />
                                            <line x1="0" y1="65" x2="420" y2="65" />
                                            <line x1="0" y1="105" x2="420" y2="105" />
                                            <line x1="0" y1="135" x2="420" y2="135" />
                                        </g>

                                        <!-- Area under solar curve -->
                                        <path
                                            d="M 10 135 C 55 135, 95 112, 135 66 C 165 32, 195 18, 220 18 C 245 18, 275 34, 305 70 C 340 112, 375 135, 410 135 Z"
                                            fill="url(#solarAreaGradient)"
                                        />

                                        <!-- Generation line -->
                                        <path
                                            d="M 10 135 C 55 135, 95 112, 135 66 C 165 32, 195 18, 220 18 C 245 18, 275 34, 305 70 C 340 112, 375 135, 410 135"
                                            fill="none"
                                            stroke="#f59e0b"
                                            stroke-width="2.5"
                                            stroke-linecap="round"
                                        />

                                        <!-- Solar noon peak indicator -->
                                        <line x1="220" y1="18" x2="220" y2="135" stroke="#f59e0b" stroke-opacity="0.4" stroke-width="1" stroke-dasharray="3 3" />
                                        <circle cx="220" cy="18" r="5" fill="#f59e0b" />
                                        <circle cx="220" cy="18" r="9" fill="#f59e0b" fill-opacity="0.2" />
                                    </svg>

                                    <div class="flex items-center justify-between text-[11px] text-stone-500 dark:text-stone-400">
                                        <span>06:00</span>
                                        <span>09:00</span>
                                        <span class="font-medium text-stone-700 dark:text-stone-200">12:00</span>
                                        <span>15:00</span>
                                        <span>18:00</span>
                                    </div>
                                </div>

                                <!-- Sub-metrics -->
                                <div class="grid grid-cols-3 gap-3">
                                    <div class="rounded-lg bg-stone-50 dark:bg-white/[0.03] border border-stone-200/70 dark:border-white/5 p-3 flex flex-col gap-1">
                                        <span class="text-[11px] text-stone-500 dark:text-stone-400">Daily Yield</span>
                                        <span class="text-sm sm:text-base font-semibold text-[#161614] dark:text-white">312.4 MWh</span>
                                    </div>
                                    <div class="rounded-lg bg-stone-50 dark:bg-white/[0.03] border border-stone-200/70 dark:border-white/5 p-3 flex flex-col gap-1">
                                        <span class="text-[11px] text-stone-500 dark:text-stone-400">Irradiance</span>
                                        <span class="text-sm sm:text-base font-semibold text-[#161614] dark:text-white">892 W/m²</span>
                                    </div>
                                    <div class="rounded-lg bg-stone-50 dark:bg-white/[0.03] border border-stone-200/70 dark:border-white/5 p-3 flex flex-col gap-1">
                                        <span class="text-[11px] text-stone-500 dark:text-stone-400">Perf. Ratio</span>
                                        <span class="text-sm sm:text-base font-semibold text-emerald-600 dark:text-emerald-400">84.2%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Metrics Strip -->
            <section class="border-y border-stone-200/80 dark:border-white/10 bg-white/70 dark:bg-[#101315]">
                <div class="max-w-6xl mx-auto px-6 lg:px-8 py-10">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                        <div class="flex flex-col gap-1">
                            <span class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#161614] dark:text-white">99.8%</span>
                            <span class="text-sm text-stone-600 dark:text-stone-400">Fleet Inverter Availability</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#161614] dark:text-white">24/7</span>
                            <span class="text-sm text-stone-600 dark:text-stone-400">Continuous SCADA Monitoring</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#161614] dark:text-white">&lt; 30s</span>
                            <span class="text-sm text-stone-600 dark:text-stone-400">Fault Alerting Latency</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-2xl sm:text-3xl font-semibold tracking-tight text-amber-600 dark:text-amber-400">100%</span>
                            <span class="text-sm text-stone-600 dark:text-stone-400">Renewable Clean Generation</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Capabilities Section -->
            <section id="capabilities" class="max-w-6xl mx-auto px-6 lg:px-8 py-20 lg:py-24">
                <div class="flex flex-col gap-3 max-w-2xl mb-12">
                    <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                        Capabilities
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#161614] dark:text-white">
                        Built for high-output solar asset management.
                    </h2>
                    <p class="text-stone-600 dark:text-stone-400 text-sm sm:text-base leading-relaxed">
                        Give engineering and field O&amp;M teams clear visibility from utility-scale substations down to individual combiner boxes and strings.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <article class="rounded-xl bg-white dark:bg-[#121517] border border-stone-200/80 dark:border-white/10 p-6 flex flex-col gap-4">
                        <div class="w-10 h-10 rounded-lg bg-amber-500/10 dark:bg-amber-400/10 border border-amber-500/20 flex items-center justify-center text-amber-600 dark:text-amber-400">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="12" rx="1.5" />
                                <path d="M9 4v12M15 4v12M3 10h18M8 20h8M12 16v4" />
                            </svg>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h3 class="text-base font-semibold text-[#161614] dark:text-white">Real-Time Array Telemetry</h3>
                            <p class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">
                                Track active power, DC string currents, module temperatures, and plane-of-array irradiance continuously across your entire portfolio.
                            </p>
                        </div>
                    </article>

                    <article class="rounded-xl bg-white dark:bg-[#121517] border border-stone-200/80 dark:border-white/10 p-6 flex flex-col gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-500/10 dark:bg-emerald-400/10 border border-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M13 2 4 14h7l-1 8 10-12h-7l0-8Z" />
                            </svg>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h3 class="text-base font-semibold text-[#161614] dark:text-white">Inverter &amp; Fault Diagnostics</h3>
                            <p class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">
                                Detect inverter trips, grid voltage anomalies, and underperforming strings rapidly so field crews dispatch with exact root-cause context.
                            </p>
                        </div>
                    </article>

                    <article class="rounded-xl bg-white dark:bg-[#121517] border border-stone-200/80 dark:border-white/10 p-6 flex flex-col gap-4">
                        <div class="w-10 h-10 rounded-lg bg-sky-500/10 dark:bg-sky-400/10 border border-sky-500/20 flex items-center justify-center text-sky-600 dark:text-sky-400">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 19h16M7 15v-4M12 15V7M17 15v-6" />
                            </svg>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h3 class="text-base font-semibold text-[#161614] dark:text-white">Yield &amp; Performance Analytics</h3>
                            <p class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">
                                Benchmark actual MWh output against weather-adjusted expectations, track performance ratio trends, and simplify stakeholder reporting.
                            </p>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Workflow Section -->
            <section id="workflow" class="border-t border-stone-200/80 dark:border-white/10 bg-stone-100/60 dark:bg-white/[0.02]">
                <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20 lg:py-24">
                    <div class="flex flex-col gap-3 max-w-2xl mb-12">
                        <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                            Operations Workflow
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#161614] dark:text-white">
                            From sunlight to actionable intelligence.
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="flex flex-col gap-3">
                            <span class="text-xs font-semibold tracking-wider text-amber-600 dark:text-amber-400">01 / COLLECT</span>
                            <h3 class="text-base font-semibold text-[#161614] dark:text-white">Ingest Site Telemetry</h3>
                            <p class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">
                                Aggregate inverter metrics, revenue meters, and pyranometer weather feeds across distributed solar plants.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3">
                            <span class="text-xs font-semibold tracking-wider text-amber-600 dark:text-amber-400">02 / DIAGNOSE</span>
                            <h3 class="text-base font-semibold text-[#161614] dark:text-white">Identify Yield Losses</h3>
                            <p class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">
                                Surface clipping, soiling, curtailment, and equipment faults early with clear site-by-site comparisons.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3">
                            <span class="text-xs font-semibold tracking-wider text-amber-600 dark:text-amber-400">03 / OPTIMIZE</span>
                            <h3 class="text-base font-semibold text-[#161614] dark:text-white">Maximize Clean Output</h3>
                            <p class="text-sm leading-relaxed text-stone-600 dark:text-stone-400">
                                Coordinate preventive maintenance and verify recovery immediately as arrays return to peak generation.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="max-w-6xl mx-auto px-6 lg:px-8 py-20">
                <div class="rounded-2xl bg-[#161614] dark:bg-[#14181A] border border-stone-800 dark:border-white/10 px-6 py-12 sm:px-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
                    <div class="flex flex-col gap-2 max-w-xl">
                        <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                            Ready to monitor your solar fleet?
                        </h2>
                        <p class="text-sm sm:text-base text-stone-400">
                            Sign in with your operator account to inspect live generation, review site health, and manage daily operations.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-amber-400 hover:bg-amber-300 text-stone-950 font-medium text-sm transition-colors"
                            >
                                Go to Dashboard
                            </a>
                        @else
                            @if (Route::has('login'))
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-amber-400 hover:bg-amber-300 text-stone-950 font-medium text-sm transition-colors"
                                >
                                    <span>Operator Log in</span>
                                    <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3.5 8h9M8.5 4l4 4-4 4" />
                                    </svg>
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-stone-200/80 dark:border-white/10">
            <div class="max-w-6xl mx-auto px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500 dark:text-stone-400">
                <div class="inline-flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. Clean Solar Power Operations.</span>
                </div>

                <div class="flex items-center gap-5">
                    <a href="#overview" class="hover:text-[#161614] dark:hover:text-white transition-colors">Overview</a>
                    <a href="#capabilities" class="hover:text-[#161614] dark:hover:text-white transition-colors">Capabilities</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-[#161614] dark:hover:text-white transition-colors">Dashboard</a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="hover:text-[#161614] dark:hover:text-white transition-colors">Log in</a>
                        @endif
                    @endauth
                </div>
            </div>
        </footer>
    </body>
</html>
