@php
    $lightModeEnabled = config('ui.light_mode_enabled');
    $themeAdmin = auth('admin')->user();
    $themeUser = $themeAdmin ? null : auth()->user();
    $savedTheme = $themeAdmin?->theme_preference ?? $themeUser?->theme_preference;
    $themeEndpoint = $themeAdmin
        ? route('admin.theme-preference')
        : ($themeUser ? route('user.theme-preference') : null);
@endphp
<meta name="theme-color" content="#0b0e11" data-theme-color>
<meta name="theme-csrf-token" content="{{ csrf_token() }}">
<script>
    (() => {
        const enabled = @json($lightModeEnabled);
        const storageKey = 'kronos-theme';
        const allowed = ['dark', 'light'];
        const serverTheme = @json($savedTheme);
        const endpoint = @json($themeEndpoint);
        const labels = {
            light: @json(__('Light')),
            dark: @json(__('Dark')),
            switchLight: @json(__('Switch to light mode')),
            switchDark: @json(__('Switch to dark mode')),
        };
        const cookieTheme = document.cookie.match(/(?:^|; )theme_preference=(dark|light)(?:;|$)/)?.[1];
        let storedTheme = null;
        try { storedTheme = localStorage.getItem(storageKey); } catch (_) {}
        const systemTheme = window.matchMedia?.('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
        const initialTheme = enabled
            ? [serverTheme, storedTheme, cookieTheme, systemTheme].find(theme => allowed.includes(theme)) || 'dark'
            : 'dark';

        const apply = (theme, persist = false) => {
            const selected = enabled && allowed.includes(theme) ? theme : 'dark';
            const previous = document.documentElement.dataset.theme;
            document.documentElement.dataset.theme = selected;
            document.documentElement.classList.toggle('dark', selected === 'dark');
            document.documentElement.style.colorScheme = selected;
            document.querySelectorAll('[data-theme-color]').forEach(meta => {
                meta.content = selected === 'light' ? '#f4f6f8' : '#0b0e11';
            });
            document.querySelectorAll('[data-theme-toggle]').forEach(button => {
                button.setAttribute('aria-pressed', selected === 'light' ? 'true' : 'false');
                button.setAttribute('aria-label', selected === 'light' ? labels.switchDark : labels.switchLight);
                button.querySelector('[data-theme-label]')?.replaceChildren(selected === 'light' ? labels.dark : labels.light);
                button.querySelector('[data-theme-sun]')?.classList.toggle('hidden', selected === 'light');
                button.querySelector('[data-theme-moon]')?.classList.toggle('hidden', selected !== 'light');
            });

            if (previous && previous !== selected) {
                window.dispatchEvent(new CustomEvent('kronos:theme-changed', { detail: { theme: selected } }));
            }

            if (!persist || !enabled) return;
            try { localStorage.setItem(storageKey, selected); } catch (_) {}
            document.cookie = `theme_preference=${selected}; Path=/; Max-Age=31536000; SameSite=Lax`;

            if (endpoint) {
                fetch(endpoint, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="theme-csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify({ theme: selected }),
                }).catch(() => {});
            }
        };

        window.KronosTheme = {
            apply,
            current: () => document.documentElement.dataset.theme || 'dark',
            toggle: () => apply(document.documentElement.dataset.theme === 'light' ? 'dark' : 'light', true),
        };
        apply(initialTheme);

        window.addEventListener('storage', event => {
            if (event.key === storageKey && allowed.includes(event.newValue)) apply(event.newValue);
        });
        document.addEventListener('DOMContentLoaded', () => apply(document.documentElement.dataset.theme || initialTheme));
    })();
</script>
