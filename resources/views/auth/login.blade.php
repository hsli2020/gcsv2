<x-layouts.app title="Log in">
    <div class="w-full max-w-md bg-white dark:bg-[#161615] p-6 sm:p-8 rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
        <div class="flex flex-col gap-1 mb-6">
            <h1 class="text-lg font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                Log in to your account
            </h1>
            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                Enter your email and password below to continue.
            </p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                    Email address
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="you@example.com"
                    class="w-full px-3.5 py-2 text-sm rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#19140035] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] placeholder:text-[#706f6c]/60 dark:placeholder:text-[#A1A09A]/60 focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC]"
                >
                @error('email')
                    <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                    Password
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2 text-sm rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#19140035] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] placeholder:text-[#706f6c]/60 dark:placeholder:text-[#A1A09A]/60 focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC]"
                >
                @error('password')
                    <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember" class="inline-flex items-center gap-2 text-sm text-[#706f6c] dark:text-[#A1A09A] select-none cursor-pointer">
                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    class="w-4 h-4 rounded-xs border border-[#19140035] dark:border-[#3E3E3A] accent-[#1b1b18] dark:accent-[#eeeeec]"
                >
                <span>Remember me</span>
            </label>

            <button
                type="submit"
                class="w-full cursor-pointer px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white dark:bg-[#eeeeec] dark:hover:bg-white dark:text-[#1C1C1A] border border-black dark:border-[#eeeeec] text-sm font-medium leading-normal transition-colors"
            >
                Log in
            </button>
        </form>
    </div>
</x-layouts.app>
