<div
    id="confirm-modal"
    data-confirm-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-modal-title"
    aria-describedby="confirm-modal-message"
    class="hidden fixed inset-0 z-50 flex items-center justify-center p-4"
>
    <!-- Backdrop -->
    <div
        data-confirm-backdrop
        class="fixed inset-0 bg-stone-950/55 dark:bg-black/75 backdrop-blur-xs transition-opacity"
        aria-hidden="true"
    ></div>

    <!-- Modal Panel -->
    <div class="relative z-10 w-full max-w-md rounded-xl bg-white dark:bg-[#161615] border border-stone-200/90 dark:border-white/10 shadow-2xl shadow-stone-950/20 dark:shadow-black/60 p-6 flex flex-col gap-5">
        <div class="flex items-start gap-4">
            <span class="w-10 h-10 rounded-lg shrink-0 bg-red-500/10 dark:bg-red-500/15 border border-red-500/20 flex items-center justify-center text-red-600 dark:text-red-400">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 9v4M12 17h.01" />
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                </svg>
            </span>

            <div class="flex flex-col gap-1.5 min-w-0">
                <h2 id="confirm-modal-title" data-confirm-title class="text-base font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                    Confirm Action
                </h2>
                <p id="confirm-modal-message" data-confirm-message class="text-sm leading-relaxed text-[#706f6c] dark:text-[#A1A09A] break-words">
                    Are you sure you want to continue?
                </p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-stone-200/80 dark:border-white/10">
            <button
                type="button"
                data-confirm-cancel
                class="cursor-pointer px-4 py-2 rounded-md border border-stone-300 dark:border-white/15 bg-white dark:bg-[#161615] hover:bg-stone-100 dark:hover:bg-white/5 text-sm font-medium text-stone-700 dark:text-stone-200 transition-colors"
            >
                Cancel
            </button>

            <button
                type="button"
                data-confirm-accept
                class="cursor-pointer px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white text-sm font-medium transition-colors shadow-xs"
            >
                Confirm
            </button>
        </div>
    </div>
</div>
