<x-layouts.app title="Dashboard">
    <div class="w-full max-w-2xl bg-white dark:bg-[#161615] p-6 sm:p-8 rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-lg font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                    Welcome back, {{ auth()->user()->name }}
                </h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    You are signed in as {{ auth()->user()->email }}.
                </p>
            </div>

            <div class="pt-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A] flex items-center justify-between gap-4">
                <a
                    href="{{ route('home') }}"
                    class="text-sm underline underline-offset-4 text-[#706f6c] hover:text-[#1b1b18] dark:text-[#A1A09A] dark:hover:text-[#EDEDEC] transition-colors"
                >
                    Back to home
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-block cursor-pointer px-5 py-1.5 rounded-sm bg-[#1b1b18] hover:bg-black text-white dark:bg-[#eeeeec] dark:hover:bg-white dark:text-[#1C1C1A] border border-black dark:border-[#eeeeec] text-sm font-medium leading-normal transition-colors"
                    >
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
