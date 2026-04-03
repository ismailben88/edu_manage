{{-- resources/views/components/flash-message.blade.php --}}

@if(session('success') || session('error') || session('warning') || session('info'))
<div id="flash-container" class="fixed top-5 right-5 z-50 flex flex-col gap-3" style="max-width: 380px;">

    @if(session('success'))
    <div class="flash-toast flex items-start gap-3 bg-white dark:bg-gray-900 border border-emerald-100 dark:border-emerald-900 rounded-2xl px-4 py-3.5 shadow-lg shadow-emerald-100/40 dark:shadow-none"
         role="alert">
        <div class="flex-shrink-0 w-8 h-8 rounded-xl bg-emerald-50 dark:bg-emerald-950 border border-emerald-200 dark:border-emerald-800 flex items-center justify-center">
            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                <polyline points="2,8 6,12 14,4"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0 pt-0.5">
            <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-0.5">Succès</p>
            <p class="text-sm text-gray-700 dark:text-gray-300">{{ session('success') }}</p>
        </div>
        <button onclick="dismissToast(this)" class="flex-shrink-0 text-gray-300 dark:text-gray-600 hover:text-gray-500 dark:hover:text-gray-400 transition-colors mt-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                <line x1="3" y1="3" x2="13" y2="13"/><line x1="13" y1="3" x2="3" y2="13"/>
            </svg>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="flash-toast flex items-start gap-3 bg-white dark:bg-gray-900 border border-red-100 dark:border-red-900 rounded-2xl px-4 py-3.5 shadow-lg shadow-red-100/40 dark:shadow-none"
         role="alert">
        <div class="flex-shrink-0 w-8 h-8 rounded-xl bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 flex items-center justify-center">
            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                <circle cx="8" cy="8" r="6"/><line x1="8" y1="5" x2="8" y2="8.5"/><circle cx="8" cy="11" r="0.5" fill="currentColor"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0 pt-0.5">
            <p class="text-xs font-semibold text-red-600 dark:text-red-400 uppercase tracking-wider mb-0.5">Erreur</p>
            <p class="text-sm text-gray-700 dark:text-gray-300">{{ session('error') }}</p>
        </div>
        <button onclick="dismissToast(this)" class="flex-shrink-0 text-gray-300 dark:text-gray-600 hover:text-gray-500 dark:hover:text-gray-400 transition-colors mt-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                <line x1="3" y1="3" x2="13" y2="13"/><line x1="13" y1="3" x2="3" y2="13"/>
            </svg>
        </button>
    </div>
    @endif

    @if(session('warning'))
    <div class="flash-toast flex items-start gap-3 bg-white dark:bg-gray-900 border border-amber-100 dark:border-amber-900 rounded-2xl px-4 py-3.5 shadow-lg shadow-amber-100/40 dark:shadow-none"
         role="alert">
        <div class="flex-shrink-0 w-8 h-8 rounded-xl bg-amber-50 dark:bg-amber-950 border border-amber-200 dark:border-amber-800 flex items-center justify-center">
            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                <path d="M8 2L15 14H1L8 2z"/><line x1="8" y1="7" x2="8" y2="10"/><circle cx="8" cy="12" r="0.5" fill="currentColor"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0 pt-0.5">
            <p class="text-xs font-semibold text-amber-600 dark:text-amber-400 uppercase tracking-wider mb-0.5">Attention</p>
            <p class="text-sm text-gray-700 dark:text-gray-300">{{ session('warning') }}</p>
        </div>
        <button onclick="dismissToast(this)" class="flex-shrink-0 text-gray-300 dark:text-gray-600 hover:text-gray-500 dark:hover:text-gray-400 transition-colors mt-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                <line x1="3" y1="3" x2="13" y2="13"/><line x1="13" y1="3" x2="3" y2="13"/>
            </svg>
        </button>
    </div>
    @endif

    @if(session('info'))
    <div class="flash-toast flex items-start gap-3 bg-white dark:bg-gray-900 border border-indigo-100 dark:border-indigo-900 rounded-2xl px-4 py-3.5 shadow-lg shadow-indigo-100/40 dark:shadow-none"
         role="alert">
        <div class="flex-shrink-0 w-8 h-8 rounded-xl bg-indigo-50 dark:bg-indigo-950 border border-indigo-200 dark:border-indigo-800 flex items-center justify-center">
            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                <circle cx="8" cy="8" r="6"/><line x1="8" y1="7" x2="8" y2="11"/><circle cx="8" cy="5" r="0.5" fill="currentColor"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0 pt-0.5">
            <p class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider mb-0.5">Info</p>
            <p class="text-sm text-gray-700 dark:text-gray-300">{{ session('info') }}</p>
        </div>
        <button onclick="dismissToast(this)" class="flex-shrink-0 text-gray-300 dark:text-gray-600 hover:text-gray-500 dark:hover:text-gray-400 transition-colors mt-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                <line x1="3" y1="3" x2="13" y2="13"/><line x1="13" y1="3" x2="3" y2="13"/>
            </svg>
        </button>
    </div>
    @endif

</div>

<style>
.flash-toast {
    animation: slideIn .3s cubic-bezier(.16,1,.3,1) both;
}
.flash-toast.dismissing {
    animation: slideOut .25s ease-in forwards;
}
@keyframes slideIn {
    from { opacity: 0; transform: translateX(24px) scale(.97); }
    to   { opacity: 1; transform: translateX(0)   scale(1);    }
}
@keyframes slideOut {
    to { opacity: 0; transform: translateX(24px) scale(.97); max-height: 0; padding: 0; margin: 0; }
}
</style>

<script>
function dismissToast(btn) {
    const toast = btn.closest('.flash-toast');
    toast.classList.add('dismissing');
    toast.addEventListener('animationend', () => toast.remove(), { once: true });
}

// Auto-dismiss après 5 secondes
document.querySelectorAll('.flash-toast').forEach((toast, i) => {
    setTimeout(() => {
        if (toast.isConnected) dismissToast(toast.querySelector('button'));
    }, 5000 + i * 300);
});
</script>
@endif
