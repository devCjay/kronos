@if(config('ui.light_mode_enabled'))
    <button type="button" data-theme-toggle onclick="window.KronosTheme?.toggle()"
        class="fixed bottom-4 right-4 z-[100] inline-flex min-h-11 items-center gap-2 border border-[var(--border-strong)] bg-[var(--surface-primary)] px-3 text-xs font-bold text-[var(--text-primary)] shadow-[var(--shadow-panel)] transition hover:border-[var(--brand-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--focus-ring)]"
        aria-pressed="false" aria-label="{{ __('Switch to light mode') }}">
        <svg data-theme-sun class="h-4 w-4 text-[var(--brand-primary)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
        <svg data-theme-moon class="hidden h-4 w-4 text-[var(--brand-primary)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 15.5A8.5 8.5 0 0 1 8.5 4 8.5 8.5 0 1 0 20 15.5Z"/></svg>
        <span data-theme-label>{{ __('Light') }}</span>
    </button>
@endif
