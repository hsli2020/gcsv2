@php
    $isDashboardRoute = request()->routeIs('dashboard');
    $currentDashboardMode = request()->cookie('mode', 'full');
    $currentDashboardSites = request()->cookie('sites', 'all');

    $navGroups = [
        [
            'label' => 'Dashboard',
            'active' => request()->routeIs('dashboard', 'dashboard.*'),
            'items' => [
                ['label' => 'Full View', 'href' => route('dashboard.view', ['mode' => 'full']), 'active' => $isDashboardRoute && $currentDashboardMode !== 'compact'],
                ['label' => 'Compact View', 'href' => route('dashboard.view', ['mode' => 'compact']), 'active' => $isDashboardRoute && $currentDashboardMode === 'compact'],
                ['type' => 'divider'],
                ['label' => 'All Sites', 'href' => route('dashboard.sites', ['type' => 'all']), 'active' => $isDashboardRoute && ! in_array($currentDashboardSites, ['gm', 'rooftop'], true)],
                ['label' => 'GM Sites', 'href' => route('dashboard.sites', ['type' => 'gm']), 'active' => $isDashboardRoute && $currentDashboardSites === 'gm'],
                ['label' => 'Rooftop Sites', 'href' => route('dashboard.sites', ['type' => 'rooftop']), 'active' => $isDashboardRoute && $currentDashboardSites === 'rooftop'],
            ],
        ],
        [
            'label' => 'Camera',
            'active' => request()->routeIs('project.gmcamera', 'project.camera.*'),
            'items' => [
                ['label' => 'GM Camera', 'href' => route('project.gmcamera'), 'active' => request()->routeIs('project.gmcamera')],
                ['type' => 'divider'],
                ['label' => '45 Progress', 'href' => route('project.camera.45-progress'), 'active' => request()->routeIs('project.camera.45-progress')],
                ['label' => '1485 Lasalle', 'href' => route('project.camera.1485-lasalle'), 'active' => request()->routeIs('project.camera.1485-lasalle')],
                ['label' => '12035 Hwy17', 'href' => route('project.camera.12035-hwy-17'), 'active' => request()->routeIs('project.camera.12035-hwy-17')],
                ['type' => 'divider'],
                ['label' => 'Norfolk', 'href' => 'http://gcsnorfolk.yunfeng.ca:60006/', 'external' => true],
                ['label' => 'HWY2S', 'href' => 'http://hwy2s.yunfeng.ca:60006/', 'external' => true],
                ['label' => 'Rutley', 'href' => 'http://rutley.yunfeng.ca:60006/', 'external' => true],
                ['label' => 'Bruining', 'href' => 'http://bruining.yunfeng.ca:60006/', 'external' => true],
                ['label' => 'Odessa', 'href' => 'http://odessa.yunfeng.ca:60006/', 'external' => true],
                ['label' => 'Sandhurst', 'href' => 'http://sandhurst.yunfeng.ca:60006/', 'external' => true],
                ['label' => 'Unity', 'href' => 'http://unity.yunfeng.ca:60006/', 'external' => true],
                ['label' => 'Alfred', 'href' => 'http://alfred.yunfeng.ca:60006/', 'external' => true],
                ['label' => 'Newboro1', 'href' => 'http://newboro1.yunfeng.ca:60006/', 'external' => true],
            ],
        ],
        [
            'label' => 'Report',
            'active' => request()->routeIs('report.*'),
            'items' => [
                ['label' => 'Daily Report', 'href' => route('report.daily'), 'active' => request()->routeIs('report.daily')],
                ['label' => 'Monthly Report', 'href' => route('report.monthly'), 'active' => request()->routeIs('report.monthly')],
                ['type' => 'divider'],
                ['label' => 'Monthly Budgets', 'href' => route('report.budget'), 'active' => request()->routeIs('report.budget')],
            ],
        ],
        [
            'label' => 'Tools',
            'active' => request()->routeIs('project.export*', 'project.compare', 'project.alert', 'project.map', 'project.analysis'),
            'items' => [
                ['label' => 'Data Exporting', 'href' => route('project.export'), 'active' => request()->routeIs('project.export')],
                ['label' => 'Daily Data Exporting', 'href' => route('project.export-daily'), 'active' => request()->routeIs('project.export-daily')],
                ['label' => 'Combiner Data Exporting', 'href' => route('project.export-combiner'), 'active' => request()->routeIs('project.export-combiner')],
                ['type' => 'divider'],
                ['label' => 'Analytic Tool', 'href' => route('project.compare'), 'active' => request()->routeIs('project.compare')],
                ['type' => 'divider'],
                ['label' => 'Smart Alerts', 'href' => route('project.alert'), 'active' => request()->routeIs('project.alert')],
                ['type' => 'divider'],
                ['label' => 'Sites Map', 'href' => route('project.map'), 'active' => request()->routeIs('project.map')],
                ['label' => 'Analysis', 'href' => route('project.analysis'), 'active' => request()->routeIs('project.analysis')],
            ],
        ],
        [
            'label' => 'Others',
            'active' => request()->routeIs('project.ottawasnow'),
            'items' => [
                ['label' => 'Ottawa Snow Project', 'href' => route('project.ottawasnow'), 'active' => request()->routeIs('project.ottawasnow')],
            ],
        ],
    ];

    $profileActive = request()->routeIs('user.*', 'project.manage');
    $profileItems = [
        ['label' => 'Profile', 'href' => route('user.profile'), 'active' => request()->routeIs('user.profile')],
        ['label' => 'Change Password', 'href' => route('user.change-password'), 'active' => request()->routeIs('user.change-password')],
        ['type' => 'divider'],
        ['label' => 'User Management', 'href' => route('user.manage'), 'active' => request()->routeIs('user.manage')],
        ['label' => 'Project Management', 'href' => route('project.manage'), 'active' => request()->routeIs('project.manage')],
        ['type' => 'divider'],
        ['type' => 'logout', 'label' => 'Log out'],
    ];
@endphp

<header {{ $attributes->merge(['class' => 'sticky top-0 z-40 w-full border-b border-stone-200/80 dark:border-white/10 bg-[#FAFAF7]/90 dark:bg-[#0B0D0E]/90 backdrop-blur-md']) }}>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between gap-4">
            <!-- Left: Brand + Primary Dropdowns -->
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 shrink-0 group">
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

                <nav class="hidden md:flex items-center gap-1 text-sm" aria-label="Primary navigation">
                    <a
                        href="{{ route('home') }}"
                        @class([
                            'px-3 py-2 rounded-md font-medium transition-colors',
                            'text-amber-700 dark:text-amber-400 bg-amber-500/10 dark:bg-amber-400/10' => request()->routeIs('home'),
                            'text-stone-700 dark:text-stone-300 hover:text-[#161614] dark:hover:text-white hover:bg-stone-200/60 dark:hover:bg-white/5' => ! request()->routeIs('home'),
                        ])
                    >
                        Home
                    </a>

                    @foreach ($navGroups as $group)
                        <div class="relative" data-dropdown>
                            <button
                                type="button"
                                data-dropdown-toggle
                                aria-expanded="false"
                                aria-haspopup="true"
                                @class([
                                    'inline-flex items-center gap-1.5 cursor-pointer px-3 py-2 rounded-md font-medium transition-colors',
                                    'text-amber-700 dark:text-amber-400 bg-amber-500/10 dark:bg-amber-400/10' => $group['active'],
                                    'text-stone-700 dark:text-stone-300 hover:text-[#161614] dark:hover:text-white hover:bg-stone-200/60 dark:hover:bg-white/5' => ! $group['active'],
                                ])
                            >
                                <span>{{ $group['label'] }}</span>
                                <svg class="w-3.5 h-3.5 opacity-70 transition-transform duration-150" data-dropdown-chevron viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 6l4 4 4-4" />
                                </svg>
                            </button>

                            <div
                                data-dropdown-menu
                                class="hidden absolute left-0 mt-1.5 w-56 max-h-[75vh] overflow-y-auto rounded-lg bg-white dark:bg-[#16181A] border border-stone-200 dark:border-white/10 shadow-lg shadow-stone-900/10 dark:shadow-black/50 py-1.5 z-50"
                                role="menu"
                            >
                                @foreach ($group['items'] as $item)
                                    @if (($item['type'] ?? null) === 'divider')
                                        <hr class="my-1.5 border-stone-200/80 dark:border-white/10" role="separator">
                                    @else
                                        <a
                                            href="{{ $item['href'] }}"
                                            @if (! empty($item['external']))
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            @endif
                                            role="menuitem"
                                            @class([
                                                'flex items-center justify-between gap-2 px-3.5 py-2 text-sm transition-colors',
                                                'text-amber-700 dark:text-amber-400 bg-amber-500/10 dark:bg-amber-400/10 font-medium' => ! empty($item['active']),
                                                'text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 hover:text-[#161614] dark:hover:text-white' => empty($item['active']),
                                            ])
                                        >
                                            <span>{{ $item['label'] }}</span>
                                            @if (! empty($item['external']))
                                                <svg class="w-3.5 h-3.5 shrink-0 opacity-50" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M6.5 3.5h6v6M12.5 3.5 6 10" />
                                                </svg>
                                            @endif
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>
            </div>

            <!-- Right: Profile Dropdown + Mobile Toggle -->
            <div class="flex items-center gap-2">
                <div class="relative hidden md:block" data-dropdown>
                    <button
                        type="button"
                        data-dropdown-toggle
                        aria-expanded="false"
                        aria-haspopup="true"
                        @class([
                            'inline-flex items-center gap-2 cursor-pointer px-3 py-2 rounded-md text-sm font-medium transition-colors border',
                            'text-amber-700 dark:text-amber-400 bg-amber-500/10 dark:bg-amber-400/10 border-amber-500/30 dark:border-amber-400/25' => $profileActive,
                            'text-stone-700 dark:text-stone-200 border-stone-200/80 dark:border-white/10 hover:bg-stone-200/60 dark:hover:bg-white/5' => ! $profileActive,
                        ])
                    >
                        <svg class="w-4 h-4 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6" />
                        </svg>
                        <span>Profile</span>
                        <svg class="w-3.5 h-3.5 opacity-70 transition-transform duration-150" data-dropdown-chevron viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 6l4 4 4-4" />
                        </svg>
                    </button>

                    <div
                        data-dropdown-menu
                        class="hidden absolute right-0 mt-1.5 w-56 rounded-lg bg-white dark:bg-[#16181A] border border-stone-200 dark:border-white/10 shadow-lg shadow-stone-900/10 dark:shadow-black/50 py-1.5 z-50"
                        role="menu"
                    >
                        <div class="px-3.5 py-2 border-b border-stone-200/80 dark:border-white/10 mb-1">
                            <p class="text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400">Signed in as</p>
                            <p class="text-sm font-medium text-[#161614] dark:text-white truncate">{{ auth()->user()->name }}</p>
                        </div>

                        @foreach ($profileItems as $item)
                            @if (($item['type'] ?? null) === 'divider')
                                <hr class="my-1.5 border-stone-200/80 dark:border-white/10" role="separator">
                            @elseif (($item['type'] ?? null) === 'logout')
                                <form method="POST" action="{{ route('logout') }}" role="none">
                                    @csrf
                                    <button
                                        type="submit"
                                        role="menuitem"
                                        class="w-full text-left cursor-pointer px-3.5 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors"
                                    >
                                        {{ $item['label'] }}
                                    </button>
                                </form>
                            @else
                                <a
                                    href="{{ $item['href'] }}"
                                    role="menuitem"
                                    @class([
                                        'block px-3.5 py-2 text-sm transition-colors',
                                        'text-amber-700 dark:text-amber-400 bg-amber-500/10 dark:bg-amber-400/10 font-medium' => ! empty($item['active']),
                                        'text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5 hover:text-[#161614] dark:hover:text-white' => empty($item['active']),
                                    ])
                                >
                                    {{ $item['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Mobile Hamburger Button -->
                <button
                    type="button"
                    data-mobile-menu-toggle
                    aria-expanded="false"
                    aria-label="Toggle navigation menu"
                    class="md:hidden inline-flex items-center justify-center cursor-pointer p-2 rounded-md border border-stone-200 dark:border-white/10 text-stone-700 dark:text-stone-200 hover:bg-stone-200/60 dark:hover:bg-white/5 transition-colors"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Panel -->
    <div
        data-mobile-menu
        class="hidden md:hidden border-t border-stone-200/80 dark:border-white/10 bg-white dark:bg-[#121517] max-h-[80vh] overflow-y-auto"
    >
        <div class="px-4 py-4 flex flex-col gap-4 text-sm">
            <a
                href="{{ route('home') }}"
                @class([
                    'px-3 py-2 rounded-md font-medium',
                    'text-amber-700 dark:text-amber-400 bg-amber-500/10 dark:bg-amber-400/10' => request()->routeIs('home'),
                    'text-stone-800 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/5' => ! request()->routeIs('home'),
                ])
            >
                Home
            </a>

            @foreach ($navGroups as $group)
                <div class="flex flex-col gap-1 border-t border-stone-200/70 dark:border-white/10 pt-3">
                    <span class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                        {{ $group['label'] }}
                    </span>

                    @foreach ($group['items'] as $item)
                        @if (($item['type'] ?? null) === 'divider')
                            <hr class="my-1 mx-3 border-stone-200/70 dark:border-white/10">
                        @else
                            <a
                                href="{{ $item['href'] }}"
                                @if (! empty($item['external']))
                                    target="_blank"
                                    rel="noopener noreferrer"
                                @endif
                                @class([
                                    'flex items-center justify-between px-3 py-1.5 rounded-md',
                                    'text-amber-700 dark:text-amber-400 bg-amber-500/10 dark:bg-amber-400/10 font-medium' => ! empty($item['active']),
                                    'text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5' => empty($item['active']),
                                ])
                            >
                                <span>{{ $item['label'] }}</span>
                                @if (! empty($item['external']))
                                    <svg class="w-3.5 h-3.5 shrink-0 opacity-50" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M6.5 3.5h6v6M12.5 3.5 6 10" />
                                    </svg>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
            @endforeach

            <div class="flex flex-col gap-1 border-t border-stone-200/70 dark:border-white/10 pt-3">
                <span class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                    Profile ({{ auth()->user()->name }})
                </span>

                @foreach ($profileItems as $item)
                    @if (($item['type'] ?? null) === 'divider')
                        <hr class="my-1 mx-3 border-stone-200/70 dark:border-white/10">
                    @elseif (($item['type'] ?? null) === 'logout')
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full text-left cursor-pointer px-3 py-1.5 rounded-md text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10"
                            >
                                {{ $item['label'] }}
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ $item['href'] }}"
                            @class([
                                'px-3 py-1.5 rounded-md',
                                'text-amber-700 dark:text-amber-400 bg-amber-500/10 dark:bg-amber-400/10 font-medium' => ! empty($item['active']),
                                'text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-white/5' => empty($item['active']),
                            ])
                        >
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</header>
