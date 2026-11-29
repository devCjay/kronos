<div class="hidden overflow-x-auto md:block">
    <table class="w-full min-w-[850px] text-left"><thead class="border-b border-white/[0.05] bg-black/10 text-[9px] font-bold uppercase tracking-[0.15em] text-slate-600"><tr><th class="px-5 py-3">{{ __('Trading Day') }}</th><th class="px-4 py-3">{{ __('Daily Profit') }}</th><th class="px-4 py-3">{{ __('Daily Return') }}</th><th class="px-4 py-3">{{ __('Trades') }}</th><th class="px-4 py-3">{{ __('Top Pair') }}</th><th class="px-5 py-3 text-right">{{ __('Cumulative Profit') }}</th></tr></thead>
        <tbody class="divide-y divide-white/[0.05]">
            @forelse ($summaries as $day)
                @php $positive = (float) $day->daily_profit >= 0; $date = \Carbon\Carbon::parse($day->date); @endphp
                <tr class="transition hover:bg-white/[0.025]"><td class="px-5 py-3.5"><p class="text-xs font-bold text-white">{{ $date->format('M d, Y') }}</p><p class="mt-0.5 text-[9px] text-slate-600">{{ $date->format('l') }}</p></td><td class="px-4 py-3.5 font-mono text-xs font-black {{ $positive ? 'text-emerald-400' : 'text-rose-400' }}">{{ $positive ? '+' : '' }}{{ showAmount($day->daily_profit) }}</td><td class="px-4 py-3.5"><span class="rounded-full border px-2 py-1 font-mono text-[9px] font-bold {{ $day->daily_profit_percentage >= 0 ? 'border-emerald-400/15 bg-emerald-400/[0.07] text-emerald-400' : 'border-rose-400/15 bg-rose-400/[0.07] text-rose-400' }}">{{ $day->daily_profit_percentage >= 0 ? '+' : '' }}{{ number_format($day->daily_profit_percentage, 2) }}%</span></td><td class="px-4 py-3.5 font-mono text-xs text-slate-300">{{ number_format($day->trade_count) }}</td><td class="px-4 py-3.5 font-mono text-xs font-bold text-amber-400">{{ $day->best_pair }}</td><td class="px-5 py-3.5 text-right"><p class="font-mono text-xs font-bold text-white">{{ showAmount($day->cumulative_profit) }}</p><p class="mt-0.5 font-mono text-[9px] {{ $day->cumulative_profit_percentage >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">{{ $day->cumulative_profit_percentage >= 0 ? '+' : '' }}{{ number_format($day->cumulative_profit_percentage, 2) }}%</p></td></tr>
            @empty
                <tr><td colspan="6" class="px-5 py-14 text-center"><div class="text-sm font-semibold text-slate-400">{{ __('No daily performance found') }}</div><p class="mt-1 text-[10px] text-slate-600">{{ request()->filled('start_date') || request()->filled('end_date') ? __('Try a different date range.') : __('Daily bot activity will appear here when recorded.') }}</p></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="divide-y divide-white/[0.06] md:hidden">
    @forelse ($summaries as $day)
        @php $positive = (float) $day->daily_profit >= 0; $date = \Carbon\Carbon::parse($day->date); @endphp
        <article class="p-4"><div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold text-white">{{ $date->format('M d, Y') }}</p><p class="mt-1 text-[9px] text-slate-600">{{ $date->format('l') }} · {{ number_format($day->trade_count) }} {{ __('trades') }}</p></div><div class="text-right"><p class="font-mono text-xs font-black {{ $positive ? 'text-emerald-400' : 'text-rose-400' }}">{{ $positive ? '+' : '' }}{{ showAmount($day->daily_profit) }}</p><p class="mt-1 font-mono text-[9px] {{ $positive ? 'text-emerald-400' : 'text-rose-400' }}">{{ $day->daily_profit_percentage >= 0 ? '+' : '' }}{{ number_format($day->daily_profit_percentage, 2) }}%</p></div></div><div class="mt-3 grid grid-cols-2 gap-2 border-t border-white/[0.05] pt-3"><div><p class="text-[8px] font-bold uppercase tracking-wider text-slate-700">{{ __('Top Pair') }}</p><p class="mt-1 font-mono text-[10px] font-bold text-amber-400">{{ $day->best_pair }}</p></div><div class="text-right"><p class="text-[8px] font-bold uppercase tracking-wider text-slate-700">{{ __('Cumulative') }}</p><p class="mt-1 font-mono text-[10px] font-bold text-slate-300">{{ showAmount($day->cumulative_profit) }}</p></div></div></article>
    @empty
        <div class="p-12 text-center"><div class="text-sm font-semibold text-slate-400">{{ __('No daily performance found') }}</div><p class="mt-1 text-[10px] text-slate-600">{{ request()->filled('start_date') || request()->filled('end_date') ? __('Try a different date range.') : __('Daily bot activity will appear here when recorded.') }}</p></div>
    @endforelse
</div>

@if ($summaries->hasPages())<div class="daily-pagination border-t border-white/[0.07] p-4 sm:p-5">{{ $summaries->withQueryString()->links('templates.york.blades.partials.pagination') }}</div>@endif
