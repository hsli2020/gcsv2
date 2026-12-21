@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @stack('meta')

        <title>{{ $title ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body {{ $attributes->merge(['class' => 'bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] min-h-screen flex flex-col antialiased']) }}>
        @auth
            <x-navbar />
        @else
            <header class="w-full max-w-4xl mx-auto px-6 pt-6 lg:px-8 lg:pt-8">
                <nav class="flex items-center justify-between gap-4 text-sm">
                    <a
                        href="{{ route('home') }}"
                        class="font-medium tracking-tight text-[#1b1b18] dark:text-[#EDEDEC] hover:opacity-80 transition-opacity"
                    >
                        {{ config('app.name', 'Laravel') }}
                    </a>

                    <div class="flex items-center gap-3">
                        @if (! request()->routeIs('login'))
                            <a
                                href="{{ route('login') }}"
                                class="inline-block px-4 py-1.5 rounded-sm border border-[#19140035] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b] text-[#1b1b18] dark:text-[#EDEDEC] leading-normal transition-colors"
                            >
                                Log in
                            </a>
                        @endif
                    </div>
                </nav>
            </header>
        @endauth

        <main class="flex-1 flex items-center justify-center px-6 py-10 lg:px-8">
            {{ $slot }}
        </main>

        @auth
            <x-confirm-modal />
        @endauth
    </body>
</html>
