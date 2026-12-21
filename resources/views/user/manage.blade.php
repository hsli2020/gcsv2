<x-layouts.app title="User Management">
    @php
        $showCreateForm = $errors->any();
        $hasActiveFilters = $filters['search'] !== '' || $filters['status'] !== 'all' || $filters['role'] !== 'all';
    @endphp

    <div class="w-full max-w-6xl self-start flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Administration
                </span>
                <h1 class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-[#EDEDEC]">
                    User Management
                </h1>
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Create accounts, manage administrator roles, toggle active status, and remove users.
                </p>
            </div>

            <button
                type="button"
                data-toggle-target="create-user-panel"
                aria-expanded="{{ $showCreateForm ? 'true' : 'false' }}"
                aria-controls="create-user-panel"
                class="self-start sm:self-auto inline-flex items-center gap-2 cursor-pointer px-4 py-2 rounded-md bg-amber-500 hover:bg-amber-600 text-stone-950 font-medium text-sm transition-colors shadow-xs"
            >
                <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 3v10M3 8h10" />
                </svg>
                <span>Add User</span>
            </button>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Users</span>
                <span class="text-2xl font-semibold tracking-tight text-[#1b1b18] dark:text-white">{{ $summary['total'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Active</span>
                <span class="text-2xl font-semibold tracking-tight text-emerald-600 dark:text-emerald-400">{{ $summary['active'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Inactive</span>
                <span class="text-2xl font-semibold tracking-tight text-stone-600 dark:text-stone-300">{{ $summary['inactive'] }}</span>
            </div>
            <div class="rounded-lg bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-4 flex flex-col gap-1">
                <span class="text-xs font-medium text-stone-500 dark:text-stone-400">Administrators</span>
                <span class="text-2xl font-semibold tracking-tight text-amber-600 dark:text-amber-400">{{ $summary['admins'] }}</span>
            </div>
        </div>

        <!-- Flash Banners -->
        @if (session('status'))
            <div class="px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/25 text-sm text-emerald-800 dark:text-emerald-300" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/25 text-sm text-red-800 dark:text-red-300" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <!-- Add User Form Panel -->
        <section
            id="create-user-panel"
            @class([
                'rounded-xl bg-gray-100 dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 p-6 shadow-xs flex flex-col gap-5',
                'hidden' => ! $showCreateForm,
            ])
        >
            <div class="flex items-center justify-between gap-4">
                <div class="flex flex-col gap-0.5">
                    <h2 class="text-base font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                        Create New User
                    </h2>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                        Add a new account to the operations portal.
                    </p>
                </div>

                <button
                    type="button"
                    data-toggle-target="create-user-panel"
                    class="cursor-pointer text-xs font-medium text-stone-500 hover:text-[#1b1b18] dark:text-stone-400 dark:hover:text-white transition-colors"
                >
                    Cancel
                </button>
            </div>

            <form method="POST" action="{{ route('user.manage.store') }}" class="flex flex-col gap-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="create-name" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Username
                        </label>
                        <input
                            id="create-name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autocomplete="off"
                            placeholder="e.g. jsmith"
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                        @error('name')
                            <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="create-email" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Email Address
                        </label>
                        <input
                            id="create-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="off"
                            placeholder="operator@example.com"
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                        @error('email')
                            <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="create-role" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Role
                        </label>
                        <select
                            id="create-role"
                            name="role"
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                            <option value="0" @selected((string) old('role', '0') === '0')>Standard User</option>
                            <option value="{{ \App\Models\User::ADMIN }}" @selected((string) old('role') === (string) \App\Models\User::ADMIN)>Administrator</option>
                        </select>
                        @error('role')
                            <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="create-password" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Password
                        </label>
                        <input
                            id="create-password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Minimum 8 characters"
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                        @error('password')
                            <p class="text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="create-password-confirmation" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                            Confirm Password
                        </label>
                        <input
                            id="create-password-confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Re-enter password"
                            class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-300 dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                        >
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                    <label for="create-active" class="inline-flex items-center gap-2 text-sm text-[#1b1b18] dark:text-[#EDEDEC] cursor-pointer select-none">
                        <input
                            id="create-active"
                            type="checkbox"
                            name="active"
                            value="1"
                            @checked(old('active', true))
                            class="w-4 h-4 rounded-xs border border-stone-300 dark:border-[#3E3E3A] accent-amber-500"
                        >
                        <span>Active account (can sign in immediately)</span>
                    </label>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center cursor-pointer px-5 py-2 rounded-md bg-[#1b1b18] hover:bg-black text-white dark:bg-[#eeeeec] dark:hover:bg-white dark:text-[#1C1C1A] border border-black dark:border-[#eeeeec] text-sm font-medium transition-colors"
                    >
                        Create User
                    </button>
                </div>
            </form>
        </section>

        <!-- Filter Bar + Users Table -->
        <section class="rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-xs overflow-hidden flex flex-col">
            <form method="GET" action="{{ route('user.manage') }}" class="p-4 border-b border-stone-200/80 dark:border-white/10 flex flex-col md:flex-row items-stretch md:items-center gap-3">
                <div class="flex-1">
                    <input
                        type="search"
                        name="search"
                        value="{{ $filters['search'] }}"
                        placeholder="Search by username or email..."
                        aria-label="Search users"
                        class="w-full px-3.5 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] placeholder:text-stone-400 dark:placeholder:text-stone-500 focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <select
                        name="status"
                        aria-label="Filter by status"
                        class="px-3 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                        <option value="all" @selected($filters['status'] === 'all')>All Statuses</option>
                        <option value="active" @selected($filters['status'] === 'active')>Active Only</option>
                        <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive Only</option>
                    </select>

                    <select
                        name="role"
                        aria-label="Filter by role"
                        class="px-3 py-2 text-sm rounded-md bg-[#FDFDFC] dark:bg-[#0a0a0a] border border-stone-200 dark:border-white/15 text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-amber-500 dark:focus:border-amber-400"
                    >
                        <option value="all" @selected($filters['role'] === 'all')>All Roles</option>
                        <option value="admin" @selected($filters['role'] === 'admin')>Administrators</option>
                        <option value="user" @selected($filters['role'] === 'user')>Standard Users</option>
                    </select>

                    <button
                        type="submit"
                        class="cursor-pointer px-4 py-2 rounded-md bg-[#161614] hover:bg-stone-800 text-white dark:bg-white/10 dark:hover:bg-white/15 dark:text-white text-sm font-medium transition-colors"
                    >
                        Filter
                    </button>

                    @if ($hasActiveFilters)
                        <a
                            href="{{ route('user.manage') }}"
                            class="px-3 py-2 rounded-md border border-stone-200 dark:border-white/15 text-sm text-stone-600 dark:text-stone-300 hover:text-[#1b1b18] dark:hover:text-white transition-colors"
                        >
                            Clear
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-stone-200/80 dark:border-white/10 bg-stone-50/80 dark:bg-white/[0.02] text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <th class="px-5 py-3">User</th>
                            <th class="px-5 py-3">Role</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Created</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                        @forelse ($users as $managedUser)
                            @php
                                $isCurrentUser = $managedUser->is(auth()->user());
                                $isActive = (bool) $managedUser->active;
                            @endphp
                            <tr class="hover:bg-stone-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-col gap-0.5">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                                                {{ $managedUser->name }}
                                            </span>
                                            @if ($isCurrentUser)
                                                <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-800 dark:text-amber-300">
                                                    You
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-xs text-stone-500 dark:text-stone-400">
                                            {{ $managedUser->email }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($managedUser->isAdmin())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/25">
                                            Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-100 dark:bg-white/10 text-stone-700 dark:text-stone-300">
                                            User
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($isActive)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-200/70 dark:bg-white/10 text-stone-600 dark:text-stone-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-stone-500 dark:text-stone-400">
                                    {{ $managedUser->created_at?->format('M j, Y') ?? '—' }}
                                </td>

                                <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                    @if ($isCurrentUser)
                                        <span class="text-xs text-stone-400 dark:text-stone-500">Current account</span>
                                    @else
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('user.manage.status', $managedUser) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    @class([
                                                        'cursor-pointer px-2.5 py-1 rounded-md text-xs font-medium border transition-colors',
                                                        'border-stone-300 dark:border-white/15 text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/10' => $isActive,
                                                        'border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-500/20' => ! $isActive,
                                                    ])
                                                >
                                                    {{ $isActive ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('user.manage.role', $managedUser) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="cursor-pointer px-2.5 py-1 rounded-md text-xs font-medium border border-stone-300 dark:border-white/15 text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/10 transition-colors"
                                                >
                                                    {{ $managedUser->isAdmin() ? 'Make User' : 'Make Admin' }}
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('user.manage.destroy', $managedUser) }}"
                                                data-confirm-title="Delete User"
                                                data-confirm="Are you sure you want to delete user &quot;{{ $managedUser->name }}&quot;? This action cannot be undone."
                                                data-confirm-button="Delete User"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="cursor-pointer px-2.5 py-1 rounded-md text-xs font-medium border border-red-500/30 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                                    No users found matching your criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-3.5 border-t border-stone-200/80 dark:border-white/10">
                    {{ $users->links() }}
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
