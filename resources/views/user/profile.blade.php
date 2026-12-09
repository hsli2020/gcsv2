<x-layouts.app title="Profile">
    <div class="w-full max-w-2xl flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                Profile
            </span>
            <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                Account Settings
            </h1>
            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                Update your username, email address, and account password.
            </p>
        </div>

        <!-- Profile Information Card -->
        <section class="bg-white dark:bg-[#161615] p-6 sm:p-8 rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] flex flex-col gap-6">
            <div class="flex flex-col gap-1">
                <h2 class="text-base font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                    Profile Information
                </h2>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Change your login username and contact email address.
                </p>
            </div>

            @if (session('status') === 'profile-updated')
                <div class="px-4 py-3 rounded-sm bg-emerald-500/10 border border-emerald-500/25 text-sm text-emerald-800 dark:text-emerald-300" role="status">
                    Profile information updated successfully.
                </div>
            @endif

            <form method="POST" action="{{ route('user.profile.update') }}" class="flex flex-col gap-5">
                @csrf
                @method('PATCH')

                <div class="flex flex-col gap-1.5">
                    <label for="name" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Username
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        autocomplete="username"
                        class="w-full px-3.5 py-2 text-sm rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#19140035] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC]"
                    >
                    @error('name')
                        <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Email address
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        autocomplete="email"
                        class="w-full px-3.5 py-2 text-sm rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#19140035] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC]"
                    >
                    @error('email')
                        <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end pt-1">
                    <button
                        type="submit"
                        class="inline-flex items-center cursor-pointer px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white dark:bg-[#eeeeec] dark:hover:bg-white dark:text-[#1C1C1A] border border-black dark:border-[#eeeeec] text-sm font-medium leading-normal transition-colors"
                    >
                        Save Changes
                    </button>
                </div>
            </form>
        </section>

        <!-- Update Password Card -->
        <section class="bg-white dark:bg-[#161615] p-6 sm:p-8 rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] flex flex-col gap-6">
            <div class="flex flex-col gap-1">
                <h2 class="text-base font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                    Update Password
                </h2>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Use a strong, unique password to keep your account secure.
                </p>
            </div>

            @if (session('status') === 'password-updated')
                <div class="px-4 py-3 rounded-sm bg-emerald-500/10 border border-emerald-500/25 text-sm text-emerald-800 dark:text-emerald-300" role="status">
                    Password updated successfully.
                </div>
            @endif

            <form method="POST" action="{{ route('user.password.update') }}" class="flex flex-col gap-5">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-1.5">
                    <label for="current_password" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Current Password
                    </label>
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        class="w-full px-3.5 py-2 text-sm rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#19140035] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC]"
                    >
                    @error('current_password', 'updatePassword')
                        <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        New Password
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="w-full px-3.5 py-2 text-sm rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#19140035] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC]"
                    >
                    @error('password', 'updatePassword')
                        <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                        Confirm New Password
                    </label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full px-3.5 py-2 text-sm rounded-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-[#19140035] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC]"
                    >
                    @error('password_confirmation', 'updatePassword')
                        <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end pt-1">
                    <button
                        type="submit"
                        class="inline-flex items-center cursor-pointer px-5 py-2 rounded-sm bg-[#1b1b18] hover:bg-black text-white dark:bg-[#eeeeec] dark:hover:bg-white dark:text-[#1C1C1A] border border-black dark:border-[#eeeeec] text-sm font-medium leading-normal transition-colors"
                    >
                        Update Password
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-layouts.app>
