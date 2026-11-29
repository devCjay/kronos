@extends('templates.york.blades.layouts.user')

@section('content')
    @php
        $currency = getSetting('currency');
        $currencySymbol = getSetting('currency_symbol', '$');
        $decimalPlaces = (int) getSetting('decimal_places', 2);
        $balance = (float) auth()->user()->balance;
        $botPayload = $bots->getCollection()->map(fn ($bot) => [
            'id' => $bot->id,
            'name' => $bot->name,
            'type' => $bot->type,
            'min_amount' => (float) $bot->min_amount,
            'max_amount' => (float) $bot->max_amount,
            'daily_return_min' => (float) $bot->daily_return_min,
            'daily_return_max' => (float) $bot->daily_return_max,
            'duration' => $bot->duration,
            'duration_type' => $bot->duration_type,
            'pairs' => array_values($bot->traded_pairs ?? []),
            'exchanges' => array_values($bot->exchanges ?? []),
            'capital_returned' => (bool) $bot->is_capital_returned,
        ])->values();
        $types = $bots->getCollection()->pluck('type')->filter()->unique()->values();
    @endphp

    <div class="relative min-h-screen pb-12">
        <div class="pointer-events-none fixed right-0 top-0 -z-0 h-[38rem] w-[38rem] -translate-y-1/3 translate-x-1/3 rounded-full bg-amber-500/[0.04] blur-[140px]"></div>

        <div class="relative z-10 mx-auto max-w-7xl space-y-4">
            <header class="rounded-2xl border border-white/[0.08] bg-[#111318] p-5 sm:p-6">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <div class="mb-2 flex items-center gap-2 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-400"><span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(247,166,0,.75)]"></span>{{ __('Automated strategies') }}</div>
                        <h1 class="font-heading text-2xl font-black tracking-tight text-white sm:text-3xl">{{ __('Trading Bot Marketplace') }}</h1>
                        <p class="mt-1.5 max-w-2xl text-xs leading-5 text-slate-400">{{ __('Compare strategy terms, allocation limits, trading schedules, and estimated daily return ranges before activating a bot.') }}</p>
                    </div>
                    <div class="rounded-xl border border-amber-400/15 bg-amber-400/[0.06] px-4 py-3 lg:min-w-60"><p class="text-[9px] font-bold uppercase tracking-wider text-amber-400">{{ __('Available Balance') }}</p><p class="mt-1 break-all font-mono text-xl font-black text-white">{{ number_format($balance, $decimalPlaces) }} <span class="text-[9px] text-slate-500">{{ $currency }}</span></p></div>
                </div>
            </header>

            <nav class="flex max-w-full overflow-x-auto rounded-xl border border-white/[0.07] bg-[#111318] p-1" aria-label="{{ __('Trading bot sections') }}">
                <a href="{{ route('user.trading-bots.index') }}" class="shrink-0 rounded-lg bg-white/[0.08] px-4 py-2 text-[10px] font-bold text-white">{{ __('Marketplace') }}</a>
                <a href="{{ route('user.trading-bots.activations') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('My Bots') }} <span class="ml-1 rounded-full bg-amber-400/[0.1] px-1.5 py-0.5 text-[8px] text-amber-400">{{ $total_activations }}</span></a>
                <a href="{{ route('user.trading-bots.daily-summary') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('Daily Summary') }}</a>
                <a href="{{ route('user.trading-bots.logs') }}" class="shrink-0 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 transition hover:text-white">{{ __('Trade Logs') }}</a>
            </nav>

            <section class="overflow-hidden rounded-2xl border border-white/[0.08] bg-[#111318]">
                <div class="flex flex-col gap-4 border-b border-white/[0.07] p-4 sm:flex-row sm:items-end sm:justify-between sm:p-5">
                    <div><div class="flex items-center gap-2"><h2 class="text-sm font-black text-white">{{ __('Available Strategies') }}</h2><span class="rounded-full border border-white/[0.08] px-2 py-0.5 text-[9px] font-bold text-slate-500">{{ $bots->total() }}</span></div><p class="mt-1 text-[10px] text-slate-500">{{ __('Estimated returns are ranges and are not guaranteed.') }}</p></div>
                    <div class="flex w-full gap-2 sm:w-auto">
                        <div class="relative min-w-0 flex-1 sm:w-60"><label for="bot-search" class="sr-only">{{ __('Search bots') }}</label><svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg><input id="bot-search" type="search" placeholder="{{ __('Search strategies') }}" class="h-10 w-full rounded-lg border border-white/[0.09] bg-[#0b0e11] pl-9 pr-3 text-xs text-white outline-none placeholder:text-slate-600 focus:border-amber-400/60"></div>
                        @if ($types->count() > 1)<label for="bot-type" class="sr-only">{{ __('Strategy type') }}</label><select id="bot-type" class="h-10 rounded-lg border border-white/[0.09] bg-[#0b0e11] px-3 text-xs text-slate-400 outline-none focus:border-amber-400/60"><option value="">{{ __('All types') }}</option>@foreach ($types as $type)<option value="{{ strtolower($type) }}">{{ __(ucwords(str_replace('_', ' ', $type))) }}</option>@endforeach</select>@endif
                    </div>
                </div>

                @if ($bots->isEmpty())
                    <div class="p-14 text-center"><div class="text-sm font-semibold text-slate-400">{{ __('No trading bots are currently available') }}</div><p class="mt-1 text-[10px] text-slate-600">{{ __('New automated strategies will appear here when enabled.') }}</p></div>
                @else
                    <div id="bot-marketplace-grid" class="grid grid-cols-1 gap-3 p-4 md:grid-cols-2 sm:p-5 xl:grid-cols-3">
                        @foreach ($bots as $bot)
                            @php
                                $days = array_map(fn ($day) => substr($day, 0, 3), $bot->trading_days ?? []);
                                $durationLabel = $bot->duration . ' ' . __($bot->duration_type) . ($bot->duration > 1 ? 's' : '');
                                $searchTerms = strtolower($bot->name . ' ' . $bot->type . ' ' . implode(' ', $bot->traded_pairs ?? []) . ' ' . implode(' ', $bot->exchanges ?? []));
                            @endphp
                            <article class="bot-marketplace-card flex min-w-0 flex-col rounded-xl border border-white/[0.07] bg-white/[0.02] transition hover:border-amber-400/25 hover:bg-amber-400/[0.02]" data-search="{{ $searchTerms }}" data-type="{{ strtolower($bot->type) }}">
                                <div class="flex items-start gap-3 p-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-white/[0.08] bg-[#0b0e11]"><img src="{{ asset('assets/images/bots/' . $bot->logo) }}" alt="" class="h-full w-full object-cover" onerror="this.classList.add('hidden');this.nextElementSibling.classList.remove('hidden')"><span class="hidden text-xs font-black text-amber-400">{{ strtoupper(substr($bot->name, 0, 2)) }}</span></div>
                                    <div class="min-w-0 flex-1"><div class="flex items-start justify-between gap-2"><div class="min-w-0"><h3 class="truncate text-sm font-black text-white">{{ $bot->name }}</h3><p class="mt-1 text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ __(ucwords(str_replace('_', ' ', $bot->type))) }} · {{ $durationLabel }}</p></div><span class="shrink-0 rounded-full border border-emerald-400/15 bg-emerald-400/[0.07] px-2 py-1 font-mono text-[9px] font-black text-emerald-400">+{{ number_format($bot->daily_return_min, 2) }}–{{ number_format($bot->daily_return_max, 2) }}%</span></div></div>
                                </div>

                                <div class="grid grid-cols-2 gap-px border-y border-white/[0.06] bg-white/[0.06]"><div class="bg-[#111318] p-3"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ __('Minimum') }}</p><p class="mt-1 font-mono text-xs font-bold text-white">{{ number_format($bot->min_amount, $decimalPlaces) }} {{ $currency }}</p></div><div class="bg-[#111318] p-3"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ __('Maximum') }}</p><p class="mt-1 font-mono text-xs font-bold text-white">{{ number_format($bot->max_amount, $decimalPlaces) }} {{ $currency }}</p></div></div>

                                <div class="flex-1 space-y-3 p-4">
                                    <div><p class="text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ __('Trading Schedule') }}</p><div class="mt-2 flex gap-1">@foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)<span class="flex h-6 flex-1 items-center justify-center rounded text-[9px] font-bold {{ in_array($day, $days) ? 'bg-amber-400/[0.1] text-amber-400' : 'bg-white/[0.02] text-slate-700' }}">{{ substr($day, 0, 1) }}</span>@endforeach</div></div>
                                    <div class="flex min-w-0 items-center justify-between gap-3 text-[9px]"><span class="text-slate-600">{{ __('Pairs') }}</span><span class="truncate font-mono text-slate-400" title="{{ implode(', ', $bot->traded_pairs ?? []) }}">{{ implode(' · ', array_slice($bot->traded_pairs ?? [], 0, 4)) ?: __('Not specified') }}</span></div>
                                    <div class="flex min-w-0 items-center justify-between gap-3 text-[9px]"><span class="text-slate-600">{{ __('Capital') }}</span><span class="font-bold {{ $bot->is_capital_returned ? 'text-emerald-400' : 'text-amber-400' }}">{{ $bot->is_capital_returned ? __('Returned at maturity') : __('Included in strategy terms') }}</span></div>
                                </div>

                                <div class="border-t border-white/[0.06] p-3"><button type="button" data-bot-id="{{ $bot->id }}" class="open-bot-modal flex min-h-10 w-full cursor-pointer items-center justify-center rounded-lg bg-amber-400 text-[10px] font-black uppercase tracking-wider text-black transition hover:bg-amber-300">{{ __('Activate Bot') }}</button></div>
                            </article>
                        @endforeach
                    </div>

                    <div id="bot-search-empty" class="hidden p-14 text-center"><div class="text-sm font-semibold text-slate-400">{{ __('No matching strategies') }}</div><p class="mt-1 text-[10px] text-slate-600">{{ __('Try a different bot, pair, exchange, or strategy type.') }}</p></div>

                    @if ($bots->hasPages())<div class="border-t border-white/[0.07] p-4 sm:p-5">{{ $bots->links('templates.york.blades.partials.pagination') }}</div>@endif
                @endif
            </section>
        </div>
    </div>

    <div id="activation-modal" class="fixed inset-0 z-50 hidden items-end justify-center bg-black/80 p-0 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="activation-modal-title">
        <div class="flex max-h-[94vh] w-full max-w-md flex-col overflow-hidden rounded-t-2xl border border-white/[0.1] bg-[#111318] shadow-2xl sm:rounded-2xl">
            <div class="flex items-center justify-between border-b border-white/[0.07] p-4 sm:p-5"><div><p class="text-[9px] font-bold uppercase tracking-wider text-amber-400">{{ __('Activate Strategy') }}</p><h2 id="activation-modal-title" class="mt-1 text-lg font-black text-white">{{ __('Trading Bot') }}</h2></div><button id="activation-modal-close" type="button" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-white/[0.08] text-slate-500 transition hover:bg-white/[0.05] hover:text-white" aria-label="{{ __('Close') }}"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg></button></div>

            <form id="activation-form" class="overflow-y-auto p-4 sm:p-5">
                @csrf
                <input type="hidden" name="bot_id" id="activation-bot-id">
                <div class="grid grid-cols-2 gap-2"><div class="rounded-lg border border-white/[0.06] bg-white/[0.02] p-3"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ __('Daily Return Range') }}</p><p id="activation-return" class="mt-1 font-mono text-xs font-black text-emerald-400">--</p></div><div class="rounded-lg border border-white/[0.06] bg-white/[0.02] p-3"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ __('Duration') }}</p><p id="activation-duration" class="mt-1 text-xs font-black text-white">--</p></div></div>
                <div class="mt-2 rounded-lg border border-white/[0.06] bg-white/[0.02] p-3"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ __('Trading Pairs') }}</p><p id="activation-pairs" class="mt-1 truncate font-mono text-[10px] text-slate-300">--</p></div>

                <div class="mt-5"><div class="flex items-center justify-between gap-3"><label for="activation-amount" class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Investment Amount') }}</label><span class="text-[9px] text-slate-500">{{ __('Available') }}: <strong class="font-mono text-slate-300">{{ number_format($balance, $decimalPlaces) }} {{ $currency }}</strong></span></div><div class="relative mt-2"><span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-amber-400">{{ $currencySymbol }}</span><input id="activation-amount" type="number" name="amount" min="0" step="any" required inputmode="decimal" placeholder="0.00" class="h-12 w-full rounded-xl border border-white/[0.09] bg-[#0b0e11] pl-9 pr-16 font-mono text-base font-bold text-white outline-none placeholder:text-slate-700 focus:border-amber-400/60"><button id="activation-max" type="button" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md bg-amber-400/[0.1] px-2 py-1 text-[9px] font-black text-amber-400">{{ __('MAX') }}</button></div><div class="mt-2 flex justify-between text-[9px] text-slate-600"><span>{{ __('Minimum') }} <strong id="activation-min" class="text-slate-400">--</strong></span><span>{{ __('Maximum') }} <strong id="activation-max-label" class="text-slate-400">--</strong></span></div></div>

                <div class="mt-5 rounded-xl border border-amber-400/10 bg-amber-400/[0.04] p-3"><p class="text-[10px] leading-5 text-slate-400">{{ __('Activating a bot allocates the entered balance for its configured term. Returns shown are estimates and actual results may vary.') }}</p><p id="activation-capital-policy" class="mt-2 text-[9px] font-bold text-amber-400"></p></div>

                <button id="activation-submit" type="submit" class="mt-5 flex min-h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-amber-400 px-5 text-xs font-black uppercase tracking-wider text-black transition hover:bg-amber-300 disabled:cursor-not-allowed disabled:opacity-50"><span>{{ __('Confirm Activation') }}</span><span class="activation-spinner hidden h-4 w-4 animate-spin rounded-full border-2 border-black/30 border-t-black"></span></button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bots = {{ Illuminate\Support\Js::from($botPayload) }};
            const botMap = new Map(bots.map(bot => [String(bot.id), bot]));
            const modal = document.getElementById('activation-modal');
            const form = document.getElementById('activation-form');
            const amount = document.getElementById('activation-amount');
            const balance = {{ $balance }};
            const currency = {{ Illuminate\Support\Js::from($currency) }};
            let selectedBot = null;

            function formatMoney(value) { return Number(value).toLocaleString(undefined, { minimumFractionDigits: {{ $decimalPlaces }}, maximumFractionDigits: {{ $decimalPlaces }} }) + ' ' + currency; }
            function durationLabel(bot) { return bot.duration + ' ' + bot.duration_type + (Number(bot.duration) > 1 ? 's' : ''); }
            function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.classList.remove('overflow-hidden'); }
            function openModal(botId) {
                selectedBot = botMap.get(String(botId));
                if (!selectedBot) return;
                document.getElementById('activation-bot-id').value = selectedBot.id;
                document.getElementById('activation-modal-title').textContent = selectedBot.name;
                document.getElementById('activation-return').textContent = '+' + selectedBot.daily_return_min.toFixed(2) + '% – ' + selectedBot.daily_return_max.toFixed(2) + '%';
                document.getElementById('activation-duration').textContent = durationLabel(selectedBot);
                document.getElementById('activation-pairs').textContent = selectedBot.pairs.length ? selectedBot.pairs.join(' · ') : {{ Illuminate\Support\Js::from(__('Not specified')) }};
                document.getElementById('activation-min').textContent = formatMoney(selectedBot.min_amount);
                document.getElementById('activation-max-label').textContent = formatMoney(selectedBot.max_amount);
                document.getElementById('activation-capital-policy').textContent = selectedBot.capital_returned ? {{ Illuminate\Support\Js::from(__('Allocated capital is returned at maturity.')) }} : {{ Illuminate\Support\Js::from(__('Capital follows the configured strategy terms.')) }};
                amount.min = selectedBot.min_amount;
                amount.max = Math.min(selectedBot.max_amount, balance);
                amount.value = selectedBot.min_amount;
                modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.classList.add('overflow-hidden');
                setTimeout(() => amount.focus(), 50);
            }

            document.querySelectorAll('.open-bot-modal').forEach(button => button.addEventListener('click', () => openModal(button.dataset.botId)));
            document.getElementById('activation-modal-close').addEventListener('click', closeModal);
            modal.addEventListener('click', event => { if (event.target === modal) closeModal(); });
            document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeModal(); });
            document.getElementById('activation-max').addEventListener('click', () => { if (selectedBot) amount.value = Math.min(selectedBot.max_amount, balance); });

            function filterBots() {
                const query = document.getElementById('bot-search').value.toLowerCase().trim();
                const typeSelect = document.getElementById('bot-type');
                const type = typeSelect ? typeSelect.value : '';
                let visible = 0;
                document.querySelectorAll('.bot-marketplace-card').forEach(card => {
                    const matches = (card.dataset.search || '').includes(query) && (!type || card.dataset.type === type);
                    card.classList.toggle('hidden', !matches);
                    if (matches) visible++;
                });
                document.getElementById('bot-marketplace-grid').classList.toggle('hidden', visible === 0);
                document.getElementById('bot-search-empty').classList.toggle('hidden', visible > 0);
            }
            document.getElementById('bot-search').addEventListener('input', filterBots);
            if (document.getElementById('bot-type')) document.getElementById('bot-type').addEventListener('change', filterBots);

            form.addEventListener('submit', async function(event) {
                event.preventDefault();
                const button = document.getElementById('activation-submit');
                const label = button.querySelector('span:first-child');
                const spinner = button.querySelector('.activation-spinner');
                button.disabled = true; label.textContent = {{ Illuminate\Support\Js::from(__('Activating...')) }}; spinner.classList.remove('hidden');
                try {
                    const response = await fetch({{ Illuminate\Support\Js::from(route('user.trading-bots.activate')) }}, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    const data = await response.json();
                    if (!response.ok || !data.success) throw new Error(data.message || Object.values(data.errors || {}).flat()[0] || {{ Illuminate\Support\Js::from(__('Unable to activate this bot.')) }});
                    if (typeof toastNotification === 'function') toastNotification(data.message, 'success');
                    window.setTimeout(() => { window.location.href = data.redirect || {{ Illuminate\Support\Js::from(route('user.trading-bots.activations')) }}; }, 700);
                } catch (error) {
                    if (typeof toastNotification === 'function') toastNotification(error.message || {{ Illuminate\Support\Js::from(__('Something went wrong. Please try again.')) }}, 'error');
                    button.disabled = false; label.textContent = {{ Illuminate\Support\Js::from(__('Confirm Activation')) }}; spinner.classList.add('hidden');
                }
            });
        });
    </script>
@endpush
