<nav class="flex max-w-full overflow-x-auto rounded-lg bg-black/25 p-1" aria-label="{{ __('Account settings') }}">
    <a href="{{ route('user.account.profile') }}" class="shrink-0 rounded-md px-4 py-2 text-[10px] font-bold transition {{ request()->routeIs('user.account.profile') ? 'bg-white/[0.08] text-white' : 'text-slate-500 hover:text-white' }}">{{ __('Profile') }}</a>
    <a href="{{ route('user.account.security') }}" class="shrink-0 rounded-md px-4 py-2 text-[10px] font-bold transition {{ request()->routeIs('user.account.security') ? 'bg-white/[0.08] text-white' : 'text-slate-500 hover:text-white' }}">{{ __('Security') }}</a>
</nav>
