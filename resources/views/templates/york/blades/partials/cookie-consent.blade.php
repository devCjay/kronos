<div id="cookie-consent-banner" role="region" aria-label="{{ __('Cookie preferences') }}" aria-live="polite"
    class="fixed bottom-3 left-3 right-3 z-[100] hidden translate-y-24 transform opacity-0 transition-all duration-500 ease-out sm:bottom-5 sm:left-5 sm:right-5 lg:left-auto lg:right-8 lg:max-w-md">
    <div
        class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#111318]/95 p-4 shadow-2xl backdrop-blur-xl sm:p-5">
        {{-- Atmospheric Glow --}}
        <div
            class="absolute -right-12 -top-12 h-32 w-32 rounded-full bg-amber-400/10 blur-2xl transition-all duration-500 group-hover:bg-amber-400/20">
        </div>

        <div class="relative z-10">
            <div class="mb-3 flex items-center gap-3">
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-xl border border-amber-400/15 bg-amber-400/10 text-amber-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-sm font-black uppercase leading-tight tracking-tight text-white sm:text-base">
                    {{ __('Cookie') }} <span class="text-amber-400">{{ __('Preferences') }}</span>
                </h3>
            </div>

            <p class="mb-4 text-xs leading-5 text-slate-400 sm:text-sm">
                {{ __('We use cookies to improve your experience, personalize content, and analyze platform traffic. By continuing to use our website, you agree to our use of cookies.') }}
            </p>

            <div class="flex flex-col gap-2 sm:flex-row">
                <button id="accept-cookies" type="button"
                    class="min-h-11 flex-1 cursor-pointer rounded-xl bg-amber-400 px-5 py-2.5 text-xs font-black uppercase text-black shadow-lg shadow-amber-400/15 transition-all hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 active:translate-y-0">
                    {{ __('Accept All') }}
                </button>
                <a href="{{ route('privacy-policy') }}"
                    class="flex min-h-11 flex-1 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] px-5 py-2.5 text-center text-xs font-bold text-slate-300 transition-all hover:bg-white/[0.07] hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300">
                    {{ __('Privacy Policy') }}
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const banner = document.getElementById('cookie-consent-banner');
        const acceptBtn = document.getElementById('accept-cookies');

        let consentGiven = false;
        try {
            consentGiven = localStorage.getItem('cookie-consent-given') === 'true';
        } catch (error) {
            consentGiven = false;
        }

        // Check if consent has already been given
        if (!consentGiven) {
            // Show banner with delay for cinematic feel
            setTimeout(() => {
                banner.classList.remove('hidden');
                // Force reflow
                void banner.offsetWidth;
                banner.classList.remove('translate-y-24', 'opacity-0');
            }, 2000);
        }

        acceptBtn.addEventListener('click', function() {
            // Hide banner
            banner.classList.add('translate-y-24', 'opacity-0');

            // Save preference
            try {
                localStorage.setItem('cookie-consent-given', 'true');
            } catch (error) {
                // The banner still dismisses when browser storage is unavailable.
            }

            // Remove from DOM after transition
            setTimeout(() => {
                banner.classList.add('hidden');
            }, 700);
        });
    });
</script>
