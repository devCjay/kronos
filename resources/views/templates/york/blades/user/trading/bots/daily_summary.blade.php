@extends('templates.york.blades.layouts.user')

@section('content')
    @php
        $currencyCode = $currency['code'] ?? getSetting('currency');
        $decimalPlaces = (int) getSetting('decimal_places', 2);
        $pairChart = ['labels' => $pair_distribution->pluck('label')->values(), 'data' => $pair_distribution->pluck('value')->map(fn ($value) => (float) $value)->values()];
        $exchangeChart = ['labels' => $exchange_distribution->pluck('label')->values(), 'data' => $exchange_distribution->pluck('value')->map(fn ($value) => (float) $value)->values()];
        $typeChart = ['labels' => $type_distribution->pluck('label')->values(), 'data' => $type_distribution->pluck('value')->map(fn ($value) => (float) $value)->values()];
    @endphp

    <div class="relative min-h-screen pb-12">
        <div class="pointer-events-none fixed right-0 top-0 -z-0 h-[38rem] w-[38rem] -translate-y-1/3 translate-x-1/3 rounded-full bg-amber-500/[0.04] blur-[140px]"></div>
        <div class="relative z-10 mx-auto max-w-7xl space-y-4">
            <header class="rounded-2xl border border-white/[0.08] bg-[#111318] p-5 sm:p-6"><div><div class="mb-2 flex items-center gap-2 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-400"><span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(247,166,0,.75)]"></span>{{ __('Performance reporting') }}</div><h1 class="font-heading text-2xl font-black tracking-tight text-white sm:text-3xl">{{ __('Daily Performance Summary') }}</h1><p class="mt-1.5 max-w-2xl text-xs leading-5 text-slate-400">{{ __('Review daily profit, execution volume, cumulative performance, and contribution by pair, exchange, and strategy type.') }}</p></div></header>

            <nav class="flex max-w-full overflow-x-auto rounded-xl border border-white/[0.07] bg-[#111318] p-1" aria-label="{{ __('Trading bot sections') }}"><a href="{{ route('user.trading-bots.index') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('Marketplace') }}</a><a href="{{ route('user.trading-bots.activations') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('My Bots') }}</a><a href="{{ route('user.trading-bots.daily-summary') }}" class="shrink-0 rounded-lg bg-white/[0.08] px-4 py-2 text-[10px] font-bold text-white">{{ __('Daily Summary') }}</a><a href="{{ route('user.trading-bots.logs') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('Trade Logs') }}</a></nav>

            <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Performance summary') }}">
                @foreach ([
                    [__('Total Profit'), (float) $stats['total_profit'], 'text-emerald-400', __('all recorded trading days')],
                    [__('Average Daily Profit'), (float) $stats['avg_daily_profit'], 'text-white', __('average across active days')],
                ] as [$label, $value, $color, $caption])
                    <article class="rounded-xl border border-white/[0.07] bg-[#111318] p-4"><p class="text-[9px] font-bold uppercase tracking-[0.15em] text-slate-500">{{ $label }}</p><p class="mt-2 break-all font-mono text-xl font-black {{ $value >= 0 ? $color : 'text-rose-400' }}">{{ $value >= 0 ? '+' : '' }}{{ number_format($value, $decimalPlaces) }} <span class="text-[9px] text-slate-600">{{ $currencyCode }}</span></p><p class="mt-1 text-[10px] text-slate-600">{{ $caption }}</p></article>
                @endforeach
                <article class="rounded-xl border border-white/[0.07] bg-[#111318] p-4"><p class="text-[9px] font-bold uppercase tracking-[0.15em] text-slate-500">{{ __('Total Trades') }}</p><p class="mt-2 font-mono text-xl font-black text-white">{{ number_format($stats['total_trades']) }}</p><p class="mt-1 text-[10px] text-slate-600">{{ __('recorded executions') }}</p></article>
                <article class="rounded-xl border border-white/[0.07] bg-[#111318] p-4"><p class="text-[9px] font-bold uppercase tracking-[0.15em] text-slate-500">{{ __('Bot Activations') }}</p><p class="mt-2 font-mono text-xl font-black text-amber-400">{{ number_format($stats['total_activations']) }}</p><p class="mt-1 text-[10px] text-slate-600">{{ __('all strategy activations') }}</p></article>
            </section>

            <section class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                @foreach ([
                    ['chart-pair-distribution', __('Profit by Pair'), __('Trading-pair contribution')],
                    ['chart-exchange-distribution', __('Profit by Exchange'), __('Execution venue contribution')],
                    ['chart-type-distribution', __('Profit by Strategy'), __('Bot category contribution')],
                ] as [$id, $title, $caption])
                    <article class="rounded-2xl border border-white/[0.08] bg-[#111318] p-4 sm:p-5"><h2 class="text-sm font-black text-white">{{ $title }}</h2><p class="mt-1 text-[10px] text-slate-500">{{ $caption }}</p><div id="{{ $id }}" class="mt-3 min-h-[220px]"></div></article>
                @endforeach
            </section>

            <section id="daily-summary-section" class="relative overflow-hidden rounded-2xl border border-white/[0.08] bg-[#111318]">
                <div id="summary-loading" class="absolute inset-0 z-30 hidden flex-col items-center justify-center bg-[#0b0e11]/80 backdrop-blur-sm" aria-live="polite"><div class="h-7 w-7 animate-spin rounded-full border-2 border-white/10 border-t-amber-400"></div><p class="mt-2 text-[10px] font-bold text-slate-400">{{ __('Loading daily performance...') }}</p></div>
                <div class="flex flex-col gap-4 border-b border-white/[0.07] p-4 lg:flex-row lg:items-end lg:justify-between sm:p-5"><div><div class="flex items-center gap-2"><h2 class="text-sm font-black text-white">{{ __('Daily Performance Ledger') }}</h2><span class="rounded-full border border-white/[0.08] px-2 py-0.5 text-[9px] font-bold text-slate-500">{{ $summaries->total() }}</span></div><p class="mt-1 text-[10px] text-slate-500">{{ __('Filter reporting days by an inclusive date range.') }}</p></div><form id="summary-filter-form" class="grid grid-cols-2 gap-2 sm:flex"><div><label for="summary-start" class="sr-only">{{ __('Start date') }}</label><input id="summary-start" type="date" name="start_date" value="{{ request('start_date') }}" max="{{ now()->format('Y-m-d') }}" class="h-10 w-full rounded-lg border border-white/[0.09] bg-[#0b0e11] px-3 text-xs text-slate-300 outline-none focus:border-amber-400/60"></div><div><label for="summary-end" class="sr-only">{{ __('End date') }}</label><input id="summary-end" type="date" name="end_date" value="{{ request('end_date') }}" max="{{ now()->format('Y-m-d') }}" class="h-10 w-full rounded-lg border border-white/[0.09] bg-[#0b0e11] px-3 text-xs text-slate-300 outline-none focus:border-amber-400/60"></div><button type="submit" class="h-10 rounded-lg bg-amber-400 px-4 text-[9px] font-black uppercase text-black">{{ __('Apply') }}</button><button id="summary-clear" type="button" class="h-10 rounded-lg border border-white/[0.08] px-3 text-[9px] font-bold uppercase text-slate-400">{{ __('Clear') }}</button></form></div>
                <div id="daily-cards-container">@include('templates.' . config('site.template') . '.blades.user.trading.bots.partials.daily_cards', ['summaries' => $summaries])</div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const charts = [
                ['#chart-pair-distribution', {{ Illuminate\Support\Js::from($pairChart) }}],
                ['#chart-exchange-distribution', {{ Illuminate\Support\Js::from($exchangeChart) }}],
                ['#chart-type-distribution', {{ Illuminate\Support\Js::from($typeChart) }}],
            ];
            const colors = ['#f7a600', '#10b981', '#3b82f6', '#8b5cf6', '#f43f5e', '#06b6d4'];
            if (typeof ApexCharts !== 'undefined') charts.forEach(([selector, data]) => new ApexCharts(document.querySelector(selector), { chart: { type: 'donut', height: 220, background: 'transparent', fontFamily: 'inherit' }, series: Array.from(data.data || []).map(Number), labels: Array.from(data.labels || []), colors, stroke: { colors: ['#111318'], width: 2 }, dataLabels: { enabled: false }, legend: { position: 'bottom', fontSize: '9px', labels: { colors: '#94a3b8' } }, tooltip: { theme: 'dark' }, noData: { text: {{ Illuminate\Support\Js::from(__('No profit data')) }}, style: { color: '#64748b' } } }).render());

            const startInput = document.getElementById('summary-start');
            const endInput = document.getElementById('summary-end');
            async function loadSummaries(url) {
                const target = new URL(url, window.location.origin);
                if (startInput.value) target.searchParams.set('start_date', startInput.value); else target.searchParams.delete('start_date');
                if (endInput.value) target.searchParams.set('end_date', endInput.value); else target.searchParams.delete('end_date');
                const loading = document.getElementById('summary-loading'); loading.classList.remove('hidden'); loading.classList.add('flex');
                try { const response = await fetch(target, { headers: { 'X-Requested-With': 'XMLHttpRequest' } }); const body = await response.text(); if (!response.ok) { let message = {{ Illuminate\Support\Js::from(__('Unable to load the selected date range.')) }}; try { const error = JSON.parse(body); message = error.message || Object.values(error.errors || {}).flat()[0] || message; } catch (ignored) {} throw new Error(message); } document.getElementById('daily-cards-container').innerHTML = body; window.history.replaceState({}, '', target); }
                catch (error) { if (typeof toastNotification === 'function') toastNotification(error.message, 'error'); }
                finally { loading.classList.add('hidden'); loading.classList.remove('flex'); }
            }
            document.getElementById('summary-filter-form').addEventListener('submit', event => { event.preventDefault(); loadSummaries({{ Illuminate\Support\Js::from(route('user.trading-bots.daily-summary')) }}); });
            document.getElementById('summary-clear').addEventListener('click', () => { startInput.value = ''; endInput.value = ''; loadSummaries({{ Illuminate\Support\Js::from(route('user.trading-bots.daily-summary')) }}); });
            document.addEventListener('click', event => { const link = event.target.closest('.daily-pagination a'); if (link) { event.preventDefault(); loadSummaries(link.href); } });
        });
    </script>
@endpush
