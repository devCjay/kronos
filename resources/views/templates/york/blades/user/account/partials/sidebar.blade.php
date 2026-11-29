@php
    $accountNavigation = [
        [
            'label' => __('Profile'),
            'description' => __('Personal details'),
            'route' => 'user.account.profile',
            'active' => request()->routeIs('user.account.profile*'),
            'icon' => 'profile',
        ],
        [
            'label' => __('Security'),
            'description' => __('Password & devices'),
            'route' => 'user.account.security',
            'active' => request()->routeIs('user.account.security') || request()->routeIs('user.account.password.*') || request()->routeIs('user.account.sessions.*'),
            'icon' => 'security',
        ],
    ];
@endphp

<nav class="account-nav w-full max-w-full lg:w-auto" aria-label="{{ __('Account settings') }}">
    <div class="flex max-w-full gap-1.5 overflow-x-auto rounded-xl border border-white/[0.07] bg-black/25 p-1.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        @foreach ($accountNavigation as $item)
            <a
                href="{{ route($item['route']) }}"
                @if ($item['active']) aria-current="page" @endif
                class="group flex min-w-[142px] shrink-0 items-center gap-2.5 rounded-lg border px-3 py-2.5 text-left transition duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400/70 sm:min-w-[156px] {{ $item['active'] ? 'border-amber-400/25 bg-amber-400/[0.09] shadow-[0_0_22px_rgba(247,166,0,.06)]' : 'border-transparent hover:border-white/[0.07] hover:bg-white/[0.04]' }}"
            >
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border {{ $item['active'] ? 'border-amber-400/25 bg-amber-400/10 text-amber-400' : 'border-white/[0.07] bg-white/[0.03] text-slate-500 group-hover:text-slate-300' }}" aria-hidden="true">
                    @if ($item['icon'] === 'profile')
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                    @else
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>
                    @endif
                </span>
                <span class="min-w-0">
                    <span class="block text-[11px] font-bold {{ $item['active'] ? 'text-white' : 'text-slate-300 group-hover:text-white' }}">{{ $item['label'] }}</span>
                    <span class="mt-0.5 block truncate text-[9px] font-medium text-slate-500">{{ $item['description'] }}</span>
                </span>
            </a>
        @endforeach
    </div>
</nav>
