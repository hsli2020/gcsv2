<x-layouts.app :title="$title">
    <div class="w-full max-w-4xl bg-white dark:bg-[#161615] p-6 sm:p-8 rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
        <div class="flex flex-col gap-3">
            <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                {{ $section }}
            </span>

            <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                {{ $title }}
            </h1>

            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                Signed in as {{ auth()->user()->name }}. Content for <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $title }}</span> will appear here.
            </p>
        </div>
    </div>
</x-layouts.app>
