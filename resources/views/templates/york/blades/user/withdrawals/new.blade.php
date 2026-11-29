@extends('templates.york.blades.layouts.user')

@section('content')
    @php
        $currency = getSetting('currency');
        $currencySymbol = getSetting('currency_symbol', '$');
        $decimalPlaces = (int) getSetting('decimal_places', 2);
        $balance = (float) auth()->user()->balance;
        $minimum = (float) getSetting('min_withdrawal');
        $maximum = (float) getSetting('max_withdrawal');
        $feePercent = (float) getSetting('withdrawal_fee');
    @endphp

    <div class="relative min-h-screen pb-12">
        <div class="pointer-events-none fixed right-0 top-0 -z-0 h-[38rem] w-[38rem] -translate-y-1/3 translate-x-1/3 rounded-full bg-amber-500/[0.04] blur-[140px]"></div>

        <div class="relative z-10 mx-auto max-w-7xl space-y-4">
            <header class="rounded-2xl border border-white/[0.08] bg-[#111318] p-5 sm:p-6">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <div>
                        <a href="{{ route('user.withdrawals.index') }}" class="mb-3 inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 transition hover:text-white"><span aria-hidden="true">&larr;</span>{{ __('Withdrawal History') }}</a>
                        <div class="mb-2 flex items-center gap-2 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-400"><span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(247,166,0,.75)]"></span>{{ __('On-chain payout') }}</div>
                        <h1 class="font-heading text-2xl font-black tracking-tight text-white sm:text-3xl">{{ __('Withdraw Funds') }}</h1>
                        <p class="mt-1.5 max-w-2xl text-xs leading-5 text-slate-400">{{ __('Choose an asset and compatible network, then review the payout before submitting it to your wallet.') }}</p>
                    </div>
                    <div class="rounded-xl border border-amber-400/15 bg-amber-400/[0.06] px-4 py-3 md:min-w-60">
                        <p class="text-[9px] font-bold uppercase tracking-wider text-amber-400">{{ __('Available Balance') }}</p>
                        <p class="mt-1 break-all font-mono text-xl font-black text-white">{{ number_format($balance, $decimalPlaces) }} <span class="text-[9px] text-slate-500">{{ $currency }}</span></p>
                    </div>
                </div>
            </header>

            <section class="grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="{{ __('Withdrawal limits') }}">
                @foreach ([
                    [__('Minimum'), number_format($minimum, $decimalPlaces) . ' ' . $currency, 'text-white'],
                    [__('Maximum'), number_format($maximum, $decimalPlaces) . ' ' . $currency, 'text-white'],
                    [__('Service Fee'), number_format($feePercent, 2) . '%', 'text-amber-400'],
                    [__('Settlement'), getSetting('auto_approve_withdrawal', 'disabled') === 'enabled' ? __('Automatic') : __('Review required'), 'text-emerald-400'],
                ] as [$label, $value, $color])
                    <article class="min-w-0 rounded-xl border border-white/[0.07] bg-[#111318] p-4">
                        <p class="text-[9px] font-bold uppercase tracking-[0.15em] text-slate-500">{{ $label }}</p>
                        <p class="mt-2 break-words text-xs font-black sm:text-sm {{ $color }}">{{ $value }}</p>
                    </article>
                @endforeach
            </section>

            <section class="rounded-2xl border border-white/[0.08] bg-[#111318]">
                <div class="flex flex-col gap-4 border-b border-white/[0.07] p-4 sm:flex-row sm:items-end sm:justify-between sm:p-5">
                    <div><h2 class="text-sm font-black text-white">{{ __('Select Withdrawal Asset') }}</h2><p class="mt-1 text-[10px] text-slate-500">{{ __('Only supported asset and network combinations are displayed.') }}</p></div>
                    <div class="relative w-full sm:w-64"><label for="withdrawal-token-search" class="sr-only">{{ __('Search assets') }}</label><svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg><input id="withdrawal-token-search" type="search" placeholder="{{ __('Search asset or network') }}" class="h-10 w-full rounded-lg border border-white/[0.09] bg-[#0b0e11] pl-9 pr-3 text-xs text-white outline-none placeholder:text-slate-600 focus:border-amber-400/60"></div>
                </div>

                <div id="withdrawal-token-grid" class="grid grid-cols-1 gap-2.5 p-4 sm:grid-cols-2 sm:p-5 lg:grid-cols-3 xl:grid-cols-4">
                    @forelse ($token_blockchain_map as $index => $tokenGroup)
                        @php
                            $token = $tokenGroup['token'];
                            $tokenLogo = !empty($token['logo']) ? asset($token['logo']) : asset('assets/images/tokens/' . strtolower($token['symbol']) . '.png');
                            $searchTerms = strtolower($token['symbol'] . ' ' . $token['name'] . ' ' . collect($tokenGroup['blockchains'])->pluck('blockchain_code')->implode(' ') . ' ' . collect($tokenGroup['blockchains'])->pluck('blockchain_name')->implode(' '));
                        @endphp
                        <button type="button" class="withdrawal-token-card group flex min-w-0 items-center gap-3 rounded-xl border border-white/[0.07] bg-white/[0.02] p-3.5 text-left transition hover:border-amber-400/30 hover:bg-amber-400/[0.03] focus:outline-none focus:ring-2 focus:ring-amber-400/30" data-search="{{ $searchTerms }}" data-token-index="{{ $index }}">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/[0.08] bg-[#0b0e11] p-2">
                                <img src="{{ $tokenLogo }}" alt="" class="h-full w-full object-contain" onerror="this.classList.add('hidden');this.nextElementSibling.classList.remove('hidden')">
                                <span class="hidden text-[9px] font-black text-white">{{ $token['symbol'] }}</span>
                            </span>
                            <span class="min-w-0 flex-1"><span class="block truncate text-xs font-black text-white group-hover:text-amber-400">{{ $token['symbol'] }}</span><span class="mt-0.5 block truncate text-[10px] text-slate-500">{{ $token['name'] }}</span></span>
                            <span class="shrink-0 text-right"><span class="block text-[9px] font-bold text-slate-400">{{ count($tokenGroup['blockchains']) }} {{ count($tokenGroup['blockchains']) === 1 ? __('network') : __('networks') }}</span><span class="mt-1 block text-amber-400" aria-hidden="true">&rarr;</span></span>
                        </button>
                    @empty
                        <div class="col-span-full py-12 text-center"><p class="text-sm font-semibold text-slate-400">{{ __('No withdrawal assets are available') }}</p><p class="mt-1 text-[10px] text-slate-600">{{ __('Please check again later or contact support.') }}</p></div>
                    @endforelse
                </div>

                <div id="withdrawal-search-empty" class="hidden p-12 text-center"><p class="text-sm font-semibold text-slate-400">{{ __('No matching assets') }}</p><p class="mt-1 text-[10px] text-slate-600">{{ __('Try another token symbol or network name.') }}</p></div>
            </section>
        </div>
    </div>

    <div id="withdrawal-modal" class="fixed inset-0 z-50 hidden items-end justify-center bg-black/80 p-0 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="withdrawal-modal-title">
        <div class="flex max-h-[94vh] w-full max-w-lg flex-col overflow-hidden rounded-t-2xl border border-white/[0.1] bg-[#111318] shadow-2xl sm:rounded-2xl">
            <div class="flex items-center justify-between border-b border-white/[0.07] p-4 sm:p-5">
                <div><p class="text-[9px] font-bold uppercase tracking-wider text-amber-400">{{ __('New Withdrawal') }}</p><h2 id="withdrawal-modal-title" class="mt-1 text-lg font-black text-white">{{ __('Withdraw Asset') }}</h2></div>
                <button id="withdrawal-modal-close" type="button" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-white/[0.08] text-slate-500 transition hover:bg-white/[0.05] hover:text-white" aria-label="{{ __('Close') }}"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg></button>
            </div>

            <form action="{{ route('user.withdrawals.new-validate') }}" method="POST" class="ajax-form overflow-y-auto p-4 sm:p-5" data-action="redirect" id="withdrawal-form">
                @csrf
                <input type="hidden" name="token_id" id="withdrawal-token-id">
                <input type="hidden" name="blockchain_id" id="withdrawal-blockchain-id">

                <div>
                    <label class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Select Network') }}</label>
                    <div id="withdrawal-network-list" class="mt-2 grid grid-cols-2 gap-2"></div>
                </div>

                <div class="mt-5">
                    <label for="withdrawal-wallet" class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Destination Wallet') }}</label>
                    <input id="withdrawal-wallet" type="text" name="wallet_address" required autocomplete="off" spellcheck="false" placeholder="{{ __('Paste the receiving wallet address') }}" class="mt-2 h-11 w-full rounded-xl border border-white/[0.09] bg-[#0b0e11] px-3 font-mono text-xs text-white outline-none placeholder:text-slate-600 focus:border-amber-400/60">
                    <p id="withdrawal-network-warning" class="mt-2 text-[10px] leading-4 text-amber-300/80">{{ __('The wallet must support the selected network. Blockchain transfers cannot be reversed.') }}</p>
                </div>

                <div class="mt-5">
                    <div class="flex items-center justify-between gap-3"><label for="withdrawal-amount" class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Amount') }}</label><span class="text-[9px] text-slate-500">{{ __('Available') }}: <strong class="font-mono text-slate-300">{{ number_format($balance, $decimalPlaces) }} {{ $currency }}</strong></span></div>
                    <div class="relative mt-2"><span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-amber-400">{{ $currencySymbol }}</span><input id="withdrawal-amount" type="number" name="amount" min="{{ $minimum }}" max="{{ min($maximum, $balance) }}" step="any" required inputmode="decimal" placeholder="0.00" class="h-12 w-full rounded-xl border border-white/[0.09] bg-[#0b0e11] pl-9 pr-16 font-mono text-base font-bold text-white outline-none placeholder:text-slate-700 focus:border-amber-400/60"><button id="withdrawal-max" type="button" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md bg-amber-400/[0.1] px-2 py-1 text-[9px] font-black text-amber-400">{{ __('MAX') }}</button></div>
                    <div class="mt-2 flex justify-between text-[9px] text-slate-600"><span>{{ __('Minimum') }} {{ number_format($minimum, $decimalPlaces) }} {{ $currency }}</span><span>{{ __('Maximum') }} {{ number_format($maximum, $decimalPlaces) }} {{ $currency }}</span></div>
                </div>

                <div class="mt-5 rounded-xl border border-white/[0.07] bg-black/20 p-4">
                    <div class="flex items-center justify-between text-[10px]"><span class="text-slate-500">{{ __('Service fee') }} ({{ number_format($feePercent, 2) }}%)</span><span id="withdrawal-fee-preview" class="font-mono font-bold text-slate-300">0.00 {{ $currency }}</span></div>
                    <div class="mt-3 flex items-center justify-between text-[10px]"><span class="text-slate-500">{{ __('Net withdrawal') }}</span><span id="withdrawal-net-preview" class="font-mono font-bold text-white">0.00 {{ $currency }}</span></div>
                    <div class="mt-3 flex items-center justify-between border-t border-white/[0.06] pt-3"><span class="text-[10px] font-bold text-slate-400">{{ __('Estimated amount received') }}</span><span id="withdrawal-token-preview" class="font-mono text-sm font-black text-amber-400">--</span></div>
                    <p id="withdrawal-rate-preview" class="mt-1 text-right text-[9px] text-slate-600">{{ __('Enter an amount for a live estimate') }}</p>
                </div>

                <button type="submit" data-loading-text="{{ __('Submitting...') }}" class="mt-5 min-h-11 w-full cursor-pointer rounded-xl bg-amber-400 px-5 text-xs font-black uppercase tracking-wider text-black transition hover:bg-amber-300 disabled:cursor-not-allowed disabled:opacity-50">{{ __('Review and Submit Withdrawal') }}</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tokenGroups = {{ Illuminate\Support\Js::from($token_blockchain_map) }};
            const modal = document.getElementById('withdrawal-modal');
            const form = document.getElementById('withdrawal-form');
            const amountInput = document.getElementById('withdrawal-amount');
            const tokenIdInput = document.getElementById('withdrawal-token-id');
            const blockchainIdInput = document.getElementById('withdrawal-blockchain-id');
            const networkList = document.getElementById('withdrawal-network-list');
            const title = document.getElementById('withdrawal-modal-title');
            const feePreview = document.getElementById('withdrawal-fee-preview');
            const netPreview = document.getElementById('withdrawal-net-preview');
            const tokenPreview = document.getElementById('withdrawal-token-preview');
            const ratePreview = document.getElementById('withdrawal-rate-preview');
            const currency = {{ Illuminate\Support\Js::from($currency) }};
            const balance = {{ $balance }};
            const maximum = {{ $maximum }};
            const feePercent = {{ $feePercent }};
            let selectedSymbol = '';
            let rateTimer;

            function selectNetwork(network, button) {
                blockchainIdInput.value = network.blockchain_id;
                const networkToken = (network.blockchain_tokens || []).find(token => String(token.symbol).toUpperCase() === String(selectedSymbol).toUpperCase());
                tokenIdInput.value = networkToken ? networkToken.id : '';
                networkList.querySelectorAll('button').forEach(item => item.className = 'rounded-lg border border-white/[0.08] bg-white/[0.02] p-3 text-left transition hover:bg-white/[0.05]');
                button.className = 'rounded-lg border border-amber-400/40 bg-amber-400/[0.08] p-3 text-left ring-1 ring-amber-400/20';
            }

            function openModal(index) {
                const group = tokenGroups[index];
                if (!group || !group.token || !group.blockchains.length) return;
                selectedSymbol = group.token.symbol;
                title.textContent = {{ Illuminate\Support\Js::from(__('Withdraw')) }} + ' ' + selectedSymbol;
                networkList.innerHTML = '';

                group.blockchains.forEach((network, networkIndex) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'rounded-lg border border-white/[0.08] bg-white/[0.02] p-3 text-left transition hover:bg-white/[0.05]';
                    const name = network.blockchain_network || network.blockchain_name || '';
                    const code = network.blockchain_code || '';
                    button.innerHTML = '<span class="block text-[10px] font-black text-white"></span><span class="mt-1 block text-[9px] text-slate-500"></span>';
                    button.children[0].textContent = name;
                    button.children[1].textContent = code;
                    button.addEventListener('click', () => { selectNetwork(network, button); updateRate(); });
                    networkList.appendChild(button);
                });

                const firstNetworkButton = networkList.querySelector('button');
                if (firstNetworkButton) selectNetwork(group.blockchains[0], firstNetworkButton);

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                setTimeout(() => document.getElementById('withdrawal-wallet').focus(), 50);
                updateRate();
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }

            async function updateRate() {
                const amount = Number(amountInput.value || 0);
                const fee = Math.max(0, amount * feePercent / 100);
                const net = Math.max(0, amount - fee);
                feePreview.textContent = fee.toFixed({{ $decimalPlaces }}) + ' ' + currency;
                netPreview.textContent = net.toFixed({{ $decimalPlaces }}) + ' ' + currency;
                tokenPreview.textContent = amount > 0 ? {{ Illuminate\Support\Js::from(__('Calculating...')) }} : '--';
                ratePreview.textContent = amount > 0 ? {{ Illuminate\Support\Js::from(__('Fetching current conversion rate')) }} : {{ Illuminate\Support\Js::from(__('Enter an amount for a live estimate')) }};
                if (amount <= 0 || !tokenIdInput.value) return;

                try {
                    const params = new URLSearchParams({ blockchain_token_id: tokenIdInput.value, amount: amount });
                    const response = await fetch({{ Illuminate\Support\Js::from(route('user.withdrawals.get-rate')) }} + '?' + params, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    if (!response.ok) throw new Error('rate');
                    const data = await response.json();
                    tokenPreview.textContent = Number(data.converted_amount || 0).toLocaleString(undefined, { maximumFractionDigits: 8 }) + ' ' + data.symbol;
                    ratePreview.textContent = '1 ' + currency + ' = ' + Number(data.exchange_rate || 0).toLocaleString(undefined, { maximumFractionDigits: 8 }) + ' ' + data.symbol;
                } catch (error) {
                    tokenPreview.textContent = '-- ' + selectedSymbol;
                    ratePreview.textContent = {{ Illuminate\Support\Js::from(__('Rate unavailable. Final value will be calculated on submission.')) }};
                }
            }

            document.querySelectorAll('.withdrawal-token-card').forEach(card => card.addEventListener('click', () => openModal(Number(card.dataset.tokenIndex))));
            document.getElementById('withdrawal-modal-close').addEventListener('click', closeModal);
            modal.addEventListener('click', event => { if (event.target === modal) closeModal(); });
            document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeModal(); });
            document.getElementById('withdrawal-max').addEventListener('click', () => { amountInput.value = Math.min(balance, maximum); updateRate(); });
            amountInput.addEventListener('input', () => { clearTimeout(rateTimer); rateTimer = setTimeout(updateRate, 350); });

            document.getElementById('withdrawal-token-search').addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                let visible = 0;
                document.querySelectorAll('.withdrawal-token-card').forEach(card => {
                    const matches = (card.dataset.search || '').includes(query);
                    card.classList.toggle('hidden', !matches);
                    if (matches) visible++;
                });
                document.getElementById('withdrawal-search-empty').classList.toggle('hidden', visible > 0);
                document.getElementById('withdrawal-token-grid').classList.toggle('hidden', visible === 0);
            });

            form.addEventListener('submit', function(event) {
                if (!tokenIdInput.value || !blockchainIdInput.value) {
                    event.preventDefault();
                    if (typeof toastNotification === 'function') toastNotification({{ Illuminate\Support\Js::from(__('Select an asset and network.')) }}, 'error');
                }
            });
        });
    </script>
@endpush
