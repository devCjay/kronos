@extends('templates.york.blades.layouts.user')

@section('content')
    @php
        $currency = getSetting('currency');
        $decimalPlaces = (int) getSetting('decimal_places', 2);
        $statusData = match ($withdrawal->status) {
            'pending' => [__('Pending'), 'border-amber-400/20 bg-amber-400/[0.08] text-amber-400', 'bg-amber-400'],
            'completed', 'approved' => [__('Completed'), 'border-emerald-400/20 bg-emerald-400/[0.08] text-emerald-400', 'bg-emerald-400'],
            'failed', 'rejected' => [__('Failed'), 'border-rose-400/20 bg-rose-400/[0.08] text-rose-400', 'bg-rose-400'],
            'partial_payment' => [__('Partial'), 'border-orange-400/20 bg-orange-400/[0.08] text-orange-400', 'bg-orange-400'],
            default => [__(str_replace('_', ' ', $withdrawal->status)), 'border-white/[0.1] bg-white/[0.04] text-slate-300', 'bg-slate-400'],
        };
        $statusTextColor = match ($withdrawal->status) {
            'pending' => 'text-amber-400',
            'completed', 'approved' => 'text-emerald-400',
            'failed', 'rejected' => 'text-rose-400',
            'partial_payment' => 'text-orange-400',
            default => 'text-slate-300',
        };
        $rawDetails = $withdrawal->getAttributes()['structured_data'] ?? null;
        $details = is_array($rawDetails) ? $rawDetails : (is_string($rawDetails) ? json_decode($rawDetails, true) : []);
        $details = is_array($details) ? $details : [];
        $walletAddress = $details['wallet_address'] ?? null;
        $network = $details['network'] ?? ($withdrawal->blockchain->name ?? null);
        $explorerUrl = $withdrawal->explorerTxUrl();
    @endphp

    <div class="relative min-h-screen pb-12">
        <div class="pointer-events-none fixed right-0 top-0 -z-0 h-[38rem] w-[38rem] -translate-y-1/3 translate-x-1/3 rounded-full bg-amber-500/[0.04] blur-[140px]"></div>

        <div class="relative z-10 mx-auto max-w-7xl space-y-4">
            <header class="rounded-2xl border border-white/[0.08] bg-[#111318] p-5 sm:p-6">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <div class="min-w-0">
                        <a href="{{ route('user.withdrawals.index') }}" class="mb-3 inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 transition hover:text-white"><span aria-hidden="true">&larr;</span>{{ __('Withdrawal History') }}</a>
                        <div class="mb-2 flex items-center gap-2 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-400"><span class="h-1.5 w-1.5 rounded-full {{ $statusData[2] }}"></span>{{ __('Payout record') }}</div>
                        <h1 class="font-heading text-2xl font-black tracking-tight text-white sm:text-3xl">{{ __('Withdrawal Details') }}</h1>
                        <div class="mt-2 flex min-w-0 items-center gap-2"><p class="truncate font-mono text-[10px] text-slate-500" title="{{ $withdrawal->transaction_reference }}">{{ $withdrawal->transaction_reference }}</p><button type="button" class="copy-btn shrink-0 text-[9px] font-bold uppercase text-amber-400" data-clipboard-text="{{ $withdrawal->transaction_reference }}">{{ __('Copy') }}</button></div>
                    </div>
                    <span class="inline-flex w-fit rounded-full border px-3 py-1.5 text-[9px] font-black uppercase tracking-wider {{ $statusData[1] }}">{{ $statusData[0] }}</span>
                </div>
            </header>

            <section class="grid grid-cols-1 gap-3 sm:grid-cols-3" aria-label="{{ __('Withdrawal financial summary') }}">
                <article class="rounded-xl border border-white/[0.07] bg-[#111318] p-4"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Amount Requested') }}</p><p class="mt-2 break-all font-mono text-xl font-black text-white">{{ number_format($withdrawal->amount, $decimalPlaces) }} <span class="text-[9px] text-slate-600">{{ $currency }}</span></p></article>
                <article class="rounded-xl border border-white/[0.07] bg-[#111318] p-4"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Processing Fee') }}</p><p class="mt-2 break-all font-mono text-xl font-black text-rose-400">-{{ number_format($withdrawal->fee_amount, $decimalPlaces) }} <span class="text-[9px] text-slate-600">{{ $currency }}</span></p><p class="mt-1 text-[9px] text-slate-600">{{ number_format($withdrawal->fee_percent, 2) }}%</p></article>
                <article class="rounded-xl border border-amber-400/15 bg-amber-400/[0.04] p-4"><p class="text-[9px] font-bold uppercase tracking-wider text-amber-400">{{ __('Estimated Received') }}</p><p class="mt-2 break-all font-mono text-xl font-black text-white">{{ number_format($withdrawal->converted_amount, 8) }} <span class="text-[9px] text-slate-500">{{ $withdrawal->currency }}</span></p><p class="mt-1 text-[9px] text-slate-600">{{ number_format($withdrawal->amount_payable, $decimalPlaces) }} {{ $currency }} {{ __('after fees') }}</p></article>
            </section>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-2">
                    <section class="overflow-hidden rounded-2xl border border-white/[0.08] bg-[#111318]">
                        <div class="border-b border-white/[0.07] p-4 sm:p-5"><h2 class="text-sm font-black text-white">{{ __('Transfer Details') }}</h2><p class="mt-1 text-[10px] text-slate-500">{{ __('Destination and blockchain settlement information') }}</p></div>
                        <dl class="divide-y divide-white/[0.06]">
                            <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:items-center sm:px-5"><dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Asset and Network') }}</dt><dd class="text-xs font-bold text-white">{{ $withdrawal->gatewayName() }}</dd></div>
                            @if ($network)<div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:items-center sm:px-5"><dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Network') }}</dt><dd class="text-xs font-semibold text-slate-300">{{ $network }}</dd></div>@endif
                            @if ($walletAddress)
                                <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:items-center sm:px-5"><dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Destination Wallet') }}</dt><dd class="flex min-w-0 items-center gap-2"><code class="min-w-0 flex-1 break-all rounded-lg bg-black/20 px-3 py-2 text-[10px] text-slate-300">{{ $walletAddress }}</code><button type="button" class="copy-btn flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/[0.08] text-slate-500 transition hover:text-white" data-clipboard-text="{{ $walletAddress }}" aria-label="{{ __('Copy wallet address') }}"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 8V6a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2h-2M6 8h8a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2z"/></svg></button></dd></div>
                            @endif
                            @if ($withdrawal->transaction_hash)
                                <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:items-center sm:px-5"><dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Transaction Hash') }}</dt><dd class="flex min-w-0 items-center gap-2"><code class="min-w-0 flex-1 break-all rounded-lg bg-black/20 px-3 py-2 text-[10px] text-slate-300">{{ $withdrawal->transaction_hash }}</code><button type="button" class="copy-btn flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/[0.08] text-slate-500 transition hover:text-white" data-clipboard-text="{{ $withdrawal->transaction_hash }}" aria-label="{{ __('Copy transaction hash') }}"><svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 8V6a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2h-2M6 8h8a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2z"/></svg></button>@if ($explorerUrl)<a href="{{ $explorerUrl }}" target="_blank" rel="noopener noreferrer" class="flex h-8 shrink-0 items-center rounded-lg border border-amber-400/20 px-2.5 text-[9px] font-bold uppercase text-amber-400">{{ __('Explorer') }}</a>@endif</dd></div>
                            @else
                                <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:items-center sm:px-5"><dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Transaction Hash') }}</dt><dd class="text-xs text-slate-500">{{ $withdrawal->status === 'pending' ? __('Available after the transaction is broadcast') : __('Not available') }}</dd></div>
                            @endif
                            <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:items-center sm:px-5"><dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Exchange Rate') }}</dt><dd class="font-mono text-xs text-slate-300">1 {{ $currency }} = {{ number_format($withdrawal->exchange_rate, 8) }} {{ $withdrawal->currency }}</dd></div>
                        </dl>
                    </section>

                    @php $extraDetails = collect($details)->except(['wallet_address', 'network', 'currency', 'transaction_hash'])->filter(fn ($value) => !is_null($value)); @endphp
                    @if ($extraDetails->isNotEmpty())
                        <section class="rounded-2xl border border-white/[0.08] bg-[#111318] p-4 sm:p-5"><h2 class="text-sm font-black text-white">{{ __('Additional Information') }}</h2><dl class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">@foreach ($extraDetails as $key => $value)<div class="rounded-xl border border-white/[0.06] bg-white/[0.02] p-3"><dt class="text-[9px] font-bold uppercase tracking-wider text-slate-600">{{ __(ucwords(str_replace('_', ' ', $key))) }}</dt><dd class="mt-1 break-all text-xs text-slate-300">{{ is_array($value) ? json_encode($value) : $value }}</dd></div>@endforeach</dl></section>
                    @endif

                    @if ($withdrawal->payment_proof)
                        <section class="rounded-2xl border border-white/[0.08] bg-[#111318] p-4 sm:p-5"><div class="flex items-center justify-between"><div><h2 class="text-sm font-black text-white">{{ __('Payment Proof') }}</h2><p class="mt-1 text-[10px] text-slate-500">{{ __('Attached supporting document') }}</p></div><a href="{{ asset('storage/' . $withdrawal->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/[0.08] px-3 py-2 text-[9px] font-bold uppercase text-slate-300">{{ __('Open Image') }}</a></div><img src="{{ asset('storage/' . $withdrawal->payment_proof) }}" alt="{{ __('Withdrawal payment proof') }}" class="mt-4 max-h-80 w-full rounded-xl border border-white/[0.08] bg-black/20 object-contain"></section>
                    @endif
                </div>

                <aside class="space-y-4">
                    <section class="rounded-2xl border border-white/[0.08] bg-[#111318] p-4 sm:p-5">
                        <h2 class="text-sm font-black text-white">{{ __('Status Timeline') }}</h2>
                        <div class="mt-5 space-y-0">
                            <div class="relative flex gap-3 pb-6"><span class="relative z-10 mt-0.5 h-3 w-3 shrink-0 rounded-full bg-amber-400 ring-4 ring-[#111318]"></span><span class="absolute left-[5px] top-3 h-full w-px bg-white/[0.08]"></span><div><p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Requested') }}</p><p class="mt-1 text-xs font-bold text-white">{{ $withdrawal->created_at->format('M d, Y') }}</p><p class="mt-0.5 text-[10px] text-slate-600">{{ $withdrawal->created_at->format('H:i A') }}</p></div></div>
                            <div class="relative flex gap-3"><span class="relative z-10 mt-0.5 h-3 w-3 shrink-0 rounded-full {{ $statusData[2] }} ring-4 ring-[#111318]"></span><div><p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Last Status Update') }}</p><p class="mt-1 text-xs font-bold {{ $statusTextColor }}">{{ $statusData[0] }}</p><p class="mt-0.5 text-[10px] text-slate-600">{{ $withdrawal->updated_at->format('M d, Y - H:i A') }}</p></div></div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-white/[0.08] bg-[#111318] p-4 sm:p-5"><h2 class="text-sm font-black text-white">{{ __('Need Help?') }}</h2><p class="mt-2 text-[10px] leading-5 text-slate-500">{{ __('Include the withdrawal reference when contacting support so the transaction can be located quickly.') }}</p><a href="{{ route('contact') }}" class="mt-4 inline-flex min-h-10 w-full items-center justify-center rounded-lg border border-white/[0.09] text-[10px] font-black uppercase tracking-wider text-slate-300 transition hover:bg-white/[0.05] hover:text-white">{{ __('Contact Support') }}</a></section>
                </aside>
            </div>
        </div>
    </div>
@endsection
