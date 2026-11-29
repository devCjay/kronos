@extends('templates.york.blades.layouts.user')

@section('content')
    @php
        $currency = getSetting('currency');
        $decimalPlaces = (int) getSetting('decimal_places', 2);
        $totalCapital = (float) ($activation_stats->total_capital ?? 0);
        $totalProfit = (float) ($activation_stats->total_profit ?? 0);
        $portfolioRoi = $totalCapital > 0 ? ($totalProfit / $totalCapital) * 100 : 0;
    @endphp

    <div class="relative min-h-screen pb-12">
        <div class="pointer-events-none fixed right-0 top-0 -z-0 h-[38rem] w-[38rem] -translate-y-1/3 translate-x-1/3 rounded-full bg-amber-500/[0.04] blur-[140px]"></div>

        <div class="relative z-10 mx-auto max-w-7xl space-y-4">
            <header class="rounded-2xl border border-white/[0.08] bg-[#111318] p-5 sm:p-6">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <div><div class="mb-2 flex items-center gap-2 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-400"><span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(247,166,0,.75)]"></span>{{ __('Strategy portfolio') }}</div><h1 class="font-heading text-2xl font-black tracking-tight text-white sm:text-3xl">{{ __('My Trading Bots') }}</h1><p class="mt-1.5 max-w-2xl text-xs leading-5 text-slate-400">{{ __('Monitor allocated capital, returned profit, trade activity, and the lifecycle of every activated strategy.') }}</p></div>
                    <a href="{{ route('user.trading-bots.index') }}" class="flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-amber-400 px-5 text-xs font-black uppercase tracking-wider text-black transition hover:bg-amber-300 sm:w-auto"><span class="text-base">+</span>{{ __('Activate Bot') }}</a>
                </div>
            </header>

            <nav class="flex max-w-full overflow-x-auto rounded-xl border border-white/[0.07] bg-[#111318] p-1" aria-label="{{ __('Trading bot sections') }}">
                <a href="{{ route('user.trading-bots.index') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('Marketplace') }}</a>
                <a href="{{ route('user.trading-bots.activations') }}" class="shrink-0 rounded-lg bg-white/[0.08] px-4 py-2 text-[10px] font-bold text-white">{{ __('My Bots') }} <span class="ml-1 rounded-full bg-amber-400/[0.1] px-1.5 py-0.5 text-[8px] text-amber-400">{{ $activation_stats->total_count ?? 0 }}</span></a>
                <a href="{{ route('user.trading-bots.daily-summary') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('Daily Summary') }}</a>
                <a href="{{ route('user.trading-bots.logs') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('Trade Logs') }}</a>
            </nav>

            <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Bot portfolio summary') }}">
                @foreach ([
                    [__('Total Capital'), $totalCapital, 'text-white', __('across all activations')],
                    [__('Returned Profit'), $totalProfit, 'text-emerald-400', __('credited profit')],
                ] as [$label, $value, $color, $caption])
                    <article class="rounded-xl border border-white/[0.07] bg-[#111318] p-4"><p class="text-[9px] font-bold uppercase tracking-[0.15em] text-slate-500">{{ $label }}</p><p class="mt-2 break-all font-mono text-xl font-black {{ $color }}">{{ number_format($value, $decimalPlaces) }} <span class="text-[9px] text-slate-600">{{ $currency }}</span></p><p class="mt-1 text-[10px] text-slate-600">{{ $caption }}</p></article>
                @endforeach
                <article class="rounded-xl border border-white/[0.07] bg-[#111318] p-4"><p class="text-[9px] font-bold uppercase tracking-[0.15em] text-slate-500">{{ __('Portfolio ROI') }}</p><p class="mt-2 font-mono text-xl font-black {{ $portfolioRoi >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">{{ $portfolioRoi >= 0 ? '+' : '' }}{{ number_format($portfolioRoi, 2) }}%</p><p class="mt-1 text-[10px] text-slate-600">{{ __('returned profit versus capital') }}</p></article>
                <article class="rounded-xl border border-white/[0.07] bg-[#111318] p-4"><p class="text-[9px] font-bold uppercase tracking-[0.15em] text-slate-500">{{ __('Active Strategies') }}</p><p class="mt-2 font-mono text-xl font-black text-amber-400">{{ (int) ($activation_stats->active_count ?? 0) }}</p><p class="mt-1 text-[10px] text-slate-600">{{ __('currently running') }}</p></article>
            </section>

            <section class="overflow-hidden rounded-2xl border border-white/[0.08] bg-[#111318]">
                <div class="flex items-center justify-between border-b border-white/[0.07] p-4 sm:p-5"><div><div class="flex items-center gap-2"><h2 class="text-sm font-black text-white">{{ __('Activation History') }}</h2><span class="rounded-full border border-white/[0.08] px-2 py-0.5 text-[9px] font-bold text-slate-500">{{ $activations->total() }}</span></div><p class="mt-1 text-[10px] text-slate-500">{{ __('Strategy performance values reflect recorded platform activity.') }}</p></div><a href="{{ route('user.trading-bots.logs') }}" class="hidden rounded-lg border border-white/[0.08] px-3 py-2 text-[9px] font-bold uppercase text-slate-400 transition hover:text-white sm:inline-flex">{{ __('All Logs') }}</a></div>

                <div class="divide-y divide-white/[0.06]">
                    @forelse ($activations as $activation)
                        @php
                            $bot = $activation->bot;
                            $profit = (float) $activation->returned_profit;
                            $capital = (float) $activation->amount;
                            $roi = $capital > 0 ? ($profit / $capital) * 100 : 0;
                            $isActive = $activation->status === 'active';
                            $hasTimeline = $activation->start_date > 0 && $activation->end_date > $activation->start_date;
                            $progress = $hasTimeline ? min(100, max(0, ((time() - $activation->start_date) / max(1, $activation->end_date - $activation->start_date)) * 100)) : ($isActive ? 0 : 100);
                            $statusStyle = match ($activation->status) { 'active' => 'border-emerald-400/15 bg-emerald-400/[0.07] text-emerald-400', 'completed' => 'border-blue-400/15 bg-blue-400/[0.07] text-blue-400', 'cancelled', 'failed' => 'border-rose-400/15 bg-rose-400/[0.07] text-rose-400', default => 'border-white/[0.08] bg-white/[0.03] text-slate-400' };
                        @endphp
                        <article class="p-4 sm:p-5">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-white/[0.08] bg-[#0b0e11]">@if ($bot)<img src="{{ asset('assets/images/bots/' . $bot->logo) }}" alt="" class="h-full w-full object-cover" onerror="this.classList.add('hidden');this.nextElementSibling.classList.remove('hidden')"><span class="hidden text-xs font-black text-amber-400">{{ strtoupper(substr($bot->name, 0, 2)) }}</span>@else<span class="text-xs font-black text-slate-500">--</span>@endif</div>
                                    <div class="min-w-0"><div class="flex flex-wrap items-center gap-2"><h3 class="truncate text-sm font-black text-white">{{ $bot?->name ?? __('Unavailable Strategy') }}</h3><span class="rounded-full border px-2 py-0.5 text-[8px] font-black uppercase tracking-wider {{ $statusStyle }}">{{ __(ucfirst($activation->status)) }}</span></div><p class="mt-1 text-[9px] text-slate-600">{{ $bot ? __(ucwords(str_replace('_', ' ', $bot->type))) : __('Archived') }} · {{ __('Started') }} {{ date('M d, Y - H:i', $activation->start_date) }}</p></div>
                                </div>

                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:min-w-[34rem]">
                                    <div class="rounded-lg bg-white/[0.02] p-3"><p class="text-[8px] font-bold uppercase tracking-wider text-slate-600">{{ __('Capital') }}</p><p class="mt-1 font-mono text-xs font-bold text-white">{{ number_format($capital, $decimalPlaces) }} {{ $currency }}</p></div>
                                    <div class="rounded-lg bg-white/[0.02] p-3"><p class="text-[8px] font-bold uppercase tracking-wider text-slate-600">{{ __('Profit') }}</p><p class="mt-1 font-mono text-xs font-bold {{ $profit >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">{{ $profit >= 0 ? '+' : '' }}{{ number_format($profit, $decimalPlaces) }} {{ $currency }}</p></div>
                                    <div class="rounded-lg bg-white/[0.02] p-3"><p class="text-[8px] font-bold uppercase tracking-wider text-slate-600">{{ __('ROI') }}</p><p class="mt-1 font-mono text-xs font-bold {{ $roi >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">{{ $roi >= 0 ? '+' : '' }}{{ number_format($roi, 2) }}%</p></div>
                                    <div class="rounded-lg bg-white/[0.02] p-3"><p class="text-[8px] font-bold uppercase tracking-wider text-slate-600">{{ __('Trades') }}</p><p class="mt-1 font-mono text-xs font-bold text-white">{{ number_format($activation->logs_count) }}</p></div>
                                </div>
                            </div>

                            <div class="mt-4 grid grid-cols-1 gap-3 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">
                                <div>
                                    <div class="flex items-center justify-between gap-3 text-[9px]"><span class="font-bold uppercase tracking-wider text-slate-600">{{ $hasTimeline ? __('Term Progress') : __('Lifecycle') }}</span><span class="font-mono text-slate-400">{{ $hasTimeline ? round($progress) . '%' : ($isActive ? __('Ongoing') : __(ucfirst($activation->status))) }}</span></div>
                                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/[0.05]"><div class="h-full rounded-full {{ $isActive ? 'bg-amber-400' : 'bg-slate-500' }}" style="width: {{ $hasTimeline ? $progress : ($isActive ? 8 : 100) }}%"></div></div>
                                    <div class="mt-2 flex justify-between text-[8px] text-slate-700"><span>{{ date('M d, Y', $activation->start_date) }}</span><span>{{ $activation->end_date > 0 ? date('M d, Y', $activation->end_date) : __('No fixed end date') }}</span></div>
                                </div>
                                <a href="{{ route('user.trading-bots.logs') }}" class="inline-flex min-h-9 items-center justify-center rounded-lg border border-white/[0.08] px-4 text-[9px] font-bold uppercase text-slate-400 transition hover:bg-white/[0.04] hover:text-white">{{ __('View Trade Logs') }}</a>
                            </div>
                        </article>
                    @empty
                        <div class="p-14 text-center"><div class="text-sm font-semibold text-slate-400">{{ __('No bot activations yet') }}</div><p class="mt-1 text-[10px] text-slate-600">{{ __('Choose a strategy from the marketplace to begin.') }}</p><a href="{{ route('user.trading-bots.index') }}" class="mt-4 inline-flex rounded-lg bg-amber-400 px-4 py-2 text-[10px] font-black uppercase text-black">{{ __('Browse Marketplace') }}</a></div>
                    @endforelse
                </div>

                @if ($activations->hasPages())<div class="border-t border-white/[0.07] p-4 sm:p-5">{{ $activations->links('templates.york.blades.partials.pagination') }}</div>@endif
            </section>
        </div>
    </div>
@endsection
