@extends('templates.york.blades.layouts.front')

@section('title', $page_title . ' - ' . getSetting('name'))
@section('page_title', $page_title)

@php
    $cmsSections = isset($cmsPage) && $cmsPage ? $cmsPage->enabledSections->keyBy('section_key') : collect();
    $cmsHero = $cmsSections->get('hero')?->content ?? [];
    $cmsFeatured = $cmsSections->get('featured_strategies')?->content ?? [];
    $cmsCatalogue = $cmsSections->get('strategy_catalogue')?->content ?? [];
    $cmsCalculator = $cmsSections->get('calculator')?->content ?? [];
    $cmsProcess = $cmsSections->get('process')?->content ?? [];
@endphp

@section('content')
    <style>
        /* Pulse and Floating Dynamic FX */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(0.5deg); }
        }
        .animate-float-slow {
            animation: floatSlow 8s ease-in-out infinite;
        }

        /* Order Pulse Simulation */
        @keyframes orderPulse {
            0% { opacity: 0.15; transform: scale(0.98); }
            50% { opacity: 0.4; transform: scale(1.02); }
            100% { opacity: 0.15; transform: scale(0.98); }
        }
        .animate-order-pulse {
            animation: orderPulse 4s ease-in-out infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .animate-float-slow, .animate-order-pulse, .animate-pulse, .animate-ping { animation: none !important; }
        }
    </style>

    <div class="relative bg-[#0b0e11] isolate overflow-hidden min-h-screen">
        @include('templates.york.blades.pages.partials.cms-hero-media', ['hero' => $cmsHero])
        
        {{-- Ambient Mesh Glow Elements --}}
        <div class="absolute top-10 left-1/4 -translate-x-1/2 w-[650px] h-[650px] bg-amber-500/10 rounded-full blur-[160px] pointer-events-none -z-10 animate-pulse" style="animation-duration: 9s;"></div>
        <div class="absolute top-1/2 right-0 w-[550px] h-[550px] bg-orange-600/10 rounded-full blur-[150px] pointer-events-none -z-10 animate-pulse" style="animation-duration: 12s;"></div>
        <div class="absolute bottom-20 left-10 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[140px] pointer-events-none -z-10"></div>
        <div class="fixed inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:40px_40px] opacity-[0.025] pointer-events-none -z-20"></div>

        {{-- ==================================================================================== --}}
        {{-- SECTION 1: HERO & STRATEGY REVIEW DECK --}}
        {{-- ==================================================================================== --}}
        <section class="relative z-10 pt-12 pb-20 sm:pt-20 sm:pb-28 border-b border-white/[0.06]">
            <div class="max-w-7xl mx-auto px-4 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                    
                    {{-- Left Column: Hero Narrative & Everyday Metric Chips --}}
                    <div class="lg:col-span-7 space-y-8 text-left">
                        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/25 text-amber-400 font-mono text-[11px] font-bold uppercase tracking-widest shadow-[0_0_20px_rgba(247,166,0,0.15)]">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span>{{ $cmsHero['eyebrow'] ?? __('AUTOMATED TRADING') }}</span>
                            <span class="text-slate-600">·</span>
                            <span class="text-slate-300">{{ __('STRATEGY CATALOGUE') }}</span>
                        </div>

                        <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-[1.05]">
                            {{ $cmsHero['title'] ?? __('Automated Crypto & Forex Trading Bots') }}
                        </h1>

                        <p class="text-base sm:text-lg text-slate-300 font-normal leading-relaxed max-w-2xl">
                            {{ $cmsHero['description'] ?? $page_description }}
                        </p>

                        {{-- Metric Chips in Everyday Language --}}
                        @php
                            $configuredAverage = $allBots->count() > 0
                                ? $allBots->avg(fn ($bot) => ((float) $bot->daily_return_min + (float) $bot->daily_return_max) / 2)
                                : null;
                        @endphp
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 font-mono">
                            <div class="p-4 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] backdrop-blur-xl">
                                <span class="text-[10px] text-slate-500 uppercase tracking-widest block mb-1">{{ __('Available Bots') }}</span>
                                <div class="text-2xl font-black text-white">{{ $allBots->count() }} <span class="text-amber-400 text-xs">{{ __('Plans') }}</span></div>
                            </div>
                            <div class="p-4 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] backdrop-blur-xl">
                                <span class="text-[10px] text-slate-500 uppercase tracking-widest block mb-1">{{ __('Configured Avg.') }}</span>
                                <div class="text-2xl font-black text-white">{{ $configuredAverage !== null ? number_format($configuredAverage, 2) . '%' : '—' }}</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] backdrop-blur-xl">
                                <span class="text-[10px] text-slate-500 uppercase tracking-widest block mb-1">{{ __('Market Pairs') }}</span>
                                <div class="text-2xl font-black text-amber-300">{{ !empty($botMarkets) ? $botMarkets->count() : 0 }}</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] backdrop-blur-xl">
                                <span class="text-[10px] text-slate-500 uppercase tracking-widest block mb-1">{{ __('Exchanges') }}</span>
                                <div class="text-2xl font-black text-white">{{ count($botTrading['exchanges'] ?? []) }}</div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <a href="#fleetMatrix" class="px-8 py-4 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-mono font-black text-xs uppercase tracking-widest shadow-[0_0_30px_rgba(247,166,0,0.3)] hover:shadow-[0_0_40px_rgba(247,166,0,0.5)] transition-all transform hover:-translate-y-0.5 active:scale-95 flex items-center gap-2">
                                <span>{{ $cmsHero['primary_cta_label'] ?? __('View All Bots') }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            </a>
                            <a href="#profitCalculator" class="px-6 py-4 rounded-2xl bg-white/[0.03] hover:bg-white/[0.08] border border-white/10 hover:border-amber-500/30 text-white font-mono text-xs uppercase tracking-widest transition-all">
                                {{ __('Explore Projection') }}
                            </a>
                        </div>
                    </div>

                    {{-- Right Column: Illustrative Strategy Review --}}
                    <div class="lg:col-span-5 relative">
                        <div class="relative rounded-3xl p-[1px] bg-gradient-to-b from-amber-500/30 via-white/[0.08] to-orange-500/20 shadow-[0_0_50px_rgba(247,166,0,0.1)]">
                            <div class="bg-[#151a21]/95 rounded-[calc(1.5rem-1px)] p-6 sm:p-7 backdrop-blur-2xl font-mono relative overflow-hidden">
                                
                                {{-- Console Header --}}
                                <div class="flex items-center justify-between pb-4 mb-5 border-b border-white/[0.08]">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-rose-500/70 inline-block"></span>
                                        <span class="w-3 h-3 rounded-full bg-amber-500/70 inline-block"></span>
                                        <span class="w-3 h-3 rounded-full bg-emerald-500/70 inline-block"></span>
                                        <span class="text-xs font-bold text-slate-300 ml-2 uppercase tracking-wider">{{ __('Strategy Review Preview') }}</span>
                                    </div>
                                    <span class="text-[10px] px-2 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20 font-bold">
                                        {{ __('ILLUSTRATIVE') }}
                                    </span>
                                </div>

                                {{-- Strategy evaluation checklist --}}
                                <div class="space-y-2.5 mb-6 text-xs">
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-white/[0.02] border border-white/[0.04]">
                                        <div class="flex items-center gap-2">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/20 text-amber-400">01</span>
                                            <span class="text-white font-bold">{{ __('Choose a strategy') }}</span>
                                        </div>
                                        <span class="text-slate-500 font-bold">{{ __('Compare') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-white/[0.02] border border-white/[0.04]">
                                        <div class="flex items-center gap-2">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/20 text-amber-400">02</span>
                                            <span class="text-white font-bold">{{ __('Review its configured range') }}</span>
                                        </div>
                                        <span class="text-slate-500 font-bold">{{ __('Evaluate') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-white/[0.02] border border-white/[0.04]">
                                        <div class="flex items-center gap-2">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/20 text-amber-400">03</span>
                                            <span class="text-white font-bold">{{ __('Check amount and duration') }}</span>
                                        </div>
                                        <span class="text-slate-500 font-bold">{{ __('Plan') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-white/[0.02] border border-white/[0.04]">
                                        <div class="flex items-center gap-2">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/20 text-amber-400">04</span>
                                            <span class="text-white font-bold">{{ __('Understand trading risk') }}</span>
                                        </div>
                                        <span class="text-slate-500 font-bold">{{ __('Decide') }}</span>
                                    </div>
                                </div>

                                {{-- Mini Live Performance Chart --}}
                                <div class="p-4 rounded-2xl bg-black/40 border border-white/[0.06] mb-5">
                                    <div class="flex justify-between items-center text-[10px] text-slate-400 mb-2">
                                        <span>{{ __('Illustrative strategy curve') }}</span>
                                        <span class="text-amber-400 font-bold">{{ __('Not historical data') }}</span>
                                    </div>
                                    <div class="h-14 w-full">
                                        <svg class="w-full h-full" viewBox="0 0 100 30" preserveAspectRatio="none">
                                            <path d="M0 25 L 15 20 L 30 22 L 45 14 L 60 16 L 75 8 L 90 10 L 100 2" fill="none" stroke="#f7a600" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M0 25 L 15 20 L 30 22 L 45 14 L 60 16 L 75 8 L 90 10 L 100 2 L 100 30 L 0 30 Z" fill="rgba(247,166,0,0.08)"/>
                                        </svg>
                                    </div>
                                </div>

                                {{-- Security & Active Status Footer --}}
                                <div class="flex items-center justify-between text-[9px] text-slate-500">
                                    <span>{{ __('TRADING INVOLVES RISK') }}</span>
                                    <span class="text-amber-400 flex items-center gap-1">
                                        {{ __('REVIEW TERMS') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================================================================================== --}}
        {{-- SECTION 2: FEATURED TOP PERFORMING BOT --}}
        {{-- ==================================================================================== --}}
        @if ($recommendedBots->count() > 0 && (!isset($cmsPage) || !$cmsPage || $cmsSections->has('featured_strategies')))
            @php $flagship = $recommendedBots->first(); @endphp
            <section class="relative py-16 border-b border-white/[0.06] bg-gradient-to-b from-[#151a21]/40 to-transparent">
                <div class="max-w-7xl mx-auto px-4 lg:px-8">
                    <div class="rounded-3xl p-[1px] bg-gradient-to-r from-amber-500/40 via-orange-500/20 to-emerald-500/30 shadow-[0_0_40px_rgba(247,166,0,0.08)]">
                        <div class="bg-[#151a21]/95 rounded-[calc(1.5rem-1px)] p-6 sm:p-10 backdrop-blur-2xl">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                
                                {{-- Flagship Left Info --}}
                                <div class="lg:col-span-8 space-y-4">
                                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                        {{ $cmsFeatured['heading'] ?? __('FEATURED STRATEGY') }}
                                    </div>
                                    
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-16 rounded-2xl bg-black/60 border border-white/10 p-2.5 shrink-0 flex items-center justify-center">
                                            <img src="{{ asset('assets/images/bots/' . $flagship->logo) }}" 
                                                 alt="{{ $flagship->name }}" 
                                                 class="w-full h-full object-contain">
                                        </div>
                                        <div>
                                            <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                                                {{ $flagship->name }}
                                            </h2>
                                            <span class="text-xs font-mono uppercase tracking-widest text-slate-400">
                                                {{ $flagship->type }} {{ __('Automated Strategy') }}
                                            </span>
                                        </div>
                                    </div>

                                    <p class="text-sm text-slate-300 leading-relaxed max-w-2xl">
                                        {{ $flagship->description ?? __('A published automated strategy with configurable amount, duration, markets, and return-range parameters.') }}
                                    </p>

                                    {{-- Flagship Specs Bar in Everyday Language --}}
                                    <div class="flex flex-wrap gap-4 pt-2 font-mono text-xs">
                                        <div class="px-4 py-2 rounded-xl bg-white/[0.03] border border-white/[0.06]">
                                            <span class="text-[9px] text-slate-500 block uppercase">{{ __('Configured Daily Range') }}</span>
                                            <span class="text-amber-300 font-bold text-sm">{{ $flagship->daily_return_min }}% - {{ $flagship->daily_return_max }}% {{ __('Daily') }}</span>
                                        </div>
                                        <div class="px-4 py-2 rounded-xl bg-white/[0.03] border border-white/[0.06]">
                                            <span class="text-[9px] text-slate-500 block uppercase">{{ __('Trading Period') }}</span>
                                            <span class="text-white font-bold text-sm">{{ $flagship->duration }} {{ ucfirst($flagship->duration_type) }}(s)</span>
                                        </div>
                                        <div class="px-4 py-2 rounded-xl bg-white/[0.03] border border-white/[0.06]">
                                            <span class="text-[9px] text-slate-500 block uppercase">{{ __('Min / Max Deposit') }}</span>
                                            <span class="text-white font-bold text-sm">${{ number_format($flagship->min_amount, 0) }} - ${{ number_format($flagship->max_amount, 0) }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Flagship Right CTA --}}
                                <div class="lg:col-span-4 text-center lg:text-right space-y-4">
                                    <div class="p-6 rounded-2xl bg-black/40 border border-white/[0.06] text-center space-y-3">
                                        <span class="text-[10px] font-mono uppercase tracking-widest text-slate-400 block">{{ __('Upper Configured Range') }}</span>
                                        <div class="text-3xl font-mono font-black text-white">
                                            {{ $flagship->daily_return_max }}% <span class="text-xs text-slate-400 font-normal">/ {{ __('day') }}</span>
                                        </div>
                                        <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.login') }}"
                                           class="block w-full py-4 px-6 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-mono font-black text-xs uppercase tracking-widest shadow-[0_0_30px_rgba(247,166,0,0.3)] transition-all focus:outline-none focus:ring-2 focus:ring-amber-300/60">
                                            {{ __('Review This Strategy') }} →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- ==================================================================================== --}}
        {{-- SECTION 3: BOT DIRECTORY & FILTER CONTROLS --}}
        {{-- ==================================================================================== --}}
        <section id="fleetMatrix" @class(['relative py-20 sm:py-28', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('strategy_catalogue')])>
            <div class="max-w-7xl mx-auto px-4 lg:px-8">
                
                {{-- Directory Header & Controls --}}
                <div class="space-y-6 mb-12">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                {{ __('BOT DIRECTORY') }}
                            </div>
                            <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                                {{ $cmsCatalogue['heading'] ?? __('Choose Your Trading Bot') }}
                            </h2>
                        </div>

                        {{-- Total Counter --}}
                        <div class="font-mono text-xs text-slate-400">
                            <span class="text-white font-bold" id="visibleBotCount" aria-live="polite">{{ $allBots->count() }}</span> {{ __('published trading strategies') }}
                        </div>
                    </div>

                    {{-- Interactive Filter Bar --}}
                    <div class="p-3 sm:p-4 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] backdrop-blur-xl flex flex-col lg:flex-row items-center justify-between gap-4">
                        
                        {{-- Search Input --}}
                        <div class="relative w-full lg:w-72">
                            <label for="botSearchInput" class="sr-only">{{ __('Search trading strategies') }}</label>
                            <input type="search"
                                   id="botSearchInput"
                                   placeholder="{{ __('Search by bot name or pair...') }}" 
                                   class="w-full bg-black/50 border border-white/10 rounded-xl px-4 py-2.5 pl-10 text-xs font-mono text-white placeholder-slate-500 focus:border-amber-400 focus:ring-1 focus:ring-amber-400/30 outline-none transition-all">
                            <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>

                        {{-- Category Tabs --}}
                        <div class="flex items-center gap-2 overflow-x-auto w-full lg:w-auto pb-2 lg:pb-0 scrollbar-none font-mono text-xs">
                            <button type="button" class="filter-tab-btn active px-4 py-2 rounded-xl bg-amber-400 text-slate-950 font-bold transition-all whitespace-nowrap cursor-pointer" data-type="all" aria-pressed="true">
                                {{ __('All Categories') }}
                            </button>
                            @foreach ($botTypes as $type)
                                <button type="button" class="filter-tab-btn px-4 py-2 rounded-xl bg-white/[0.03] hover:bg-white/[0.08] text-slate-300 hover:text-white border border-white/[0.06] transition-all whitespace-nowrap capitalize cursor-pointer" data-type="{{ strtolower($type) }}" aria-pressed="false">
                                    {{ __($type) }}
                                </button>
                            @endforeach
                        </div>

                        {{-- Sort Dropdown --}}
                        <div class="flex items-center gap-3 w-full lg:w-auto justify-end font-mono">
                            <label for="botSortSelector" class="text-[10px] uppercase text-slate-500 tracking-wider whitespace-nowrap">{{ __('Sort:') }}</label>
                            <select id="botSortSelector" class="bg-black/50 border border-white/10 rounded-xl px-3 py-2 text-xs font-mono text-white focus:border-amber-400 outline-none cursor-pointer">
                                <option value="featured">{{ __('Featured order') }}</option>
                                <option value="roi_desc">{{ __('Highest configured range') }}</option>
                                <option value="min_asc">{{ __('Lowest Minimum Deposit') }}</option>
                                <option value="name">{{ __('Name (A-Z)') }}</option>
                            </select>
                        </div>
                    </div>

                    {{-- Traded Markets Quick Pills Strip --}}
                    @if (!empty($botMarkets) && count($botMarkets) > 0)
                        <div class="flex items-center gap-2 flex-wrap font-mono text-[11px]">
                            <span class="text-[10px] text-slate-500 uppercase tracking-wider mr-1">{{ __('Filter by Pair:') }}</span>
                            @foreach (array_slice($botMarkets->toArray(), 0, 10) as $market)
                                <button type="button" class="market-pill-btn px-3 py-1 rounded-lg bg-white/[0.02] border border-white/[0.06] text-slate-400 hover:text-amber-300 hover:border-amber-500/30 transition-all cursor-pointer" data-market="{{ $market }}" aria-pressed="false">
                                    {{ $market }}
                                </button>
                            @endforeach
                            <button type="button" id="clearMarketFilters" class="hidden px-2.5 py-1 rounded-lg bg-rose-500/10 border border-rose-500/20 text-rose-400 hover:bg-rose-500/20 transition-all text-[10px] cursor-pointer">
                                {{ __('Clear Filter ✕') }}
                            </button>
                        </div>
                    @endif
                </div>

                {{-- The Fleet Cards Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8" id="botsFleetContainer">
                    @foreach ($allBots as $bot)
                        @include('templates.york.blades.pages.partials.bot_card', ['bot' => $bot])
                    @endforeach
                </div>

                {{-- Empty State --}}
                <div id="noFleetBotsFound" class="hidden text-center py-28 px-4 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] mt-8">
                    <div class="w-16 h-16 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 font-mono">{{ __('No Bots Match Your Search') }}</h3>
                    <p class="text-sm text-slate-400 max-w-md mx-auto mb-6">{{ __('Try adjusting your search keywords, category filter, or selected currency pair.') }}</p>
                    <button type="button" id="resetAllFiltersBtn" class="px-6 py-3 rounded-xl bg-amber-400 text-slate-950 font-mono font-bold text-xs uppercase tracking-widest hover:bg-amber-300 transition-all cursor-pointer">
                        {{ __('Reset All Filters') }}
                    </button>
                </div>
            </div>
        </section>

        {{-- ==================================================================================== --}}
        {{-- SECTION 4: PROFIT CALCULATOR --}}
        {{-- ==================================================================================== --}}
        <section id="profitCalculator" @class(['relative py-20 sm:py-28 border-t border-white/[0.06] bg-[#151a21]/60', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('calculator')])>
            <div class="max-w-7xl mx-auto px-4 lg:px-8">
                <div class="max-w-3xl mx-auto text-center mb-12">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                        {{ __('PROJECTION TOOL') }}
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight">
                        {{ $cmsCalculator['heading'] ?? __('Explore an Illustrative Scenario') }}
                    </h2>
                    <p class="text-sm sm:text-base text-slate-400 mt-3">
                        {{ $cmsCalculator['description'] ?? __('Adjust the inputs to see a mathematical projection. It does not predict or guarantee actual trading results.') }}
                    </p>
                </div>

                <div class="max-w-4xl mx-auto rounded-3xl p-[1px] bg-gradient-to-b from-white/10 via-amber-500/20 to-transparent shadow-2xl">
                    <div class="bg-[#151a21]/95 rounded-[calc(1.5rem-1px)] p-6 sm:p-10 backdrop-blur-2xl font-mono">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                            
                            {{-- Input Controls --}}
                            <div class="space-y-6">
                                <div>
                                    <div class="flex justify-between items-center text-xs mb-2 text-slate-300">
                                        <span>{{ __('Deposit Amount (USD)') }}</span>
                                        <span class="text-amber-400 font-black text-sm" id="calcCapitalDisplay">$5,000</span>
                                    </div>
                                     <input type="range" id="calcCapitalSlider" aria-label="{{ __('Illustrative deposit amount') }}" min="100" max="50000" step="100" value="5000"
                                           class="w-full h-2 bg-black/60 rounded-lg appearance-none cursor-pointer accent-amber-400">
                                    <div class="flex justify-between text-[9px] text-slate-500 mt-1">
                                        <span>$100</span>
                                        <span>$25,000</span>
                                        <span>$50,000+</span>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between items-center text-xs mb-2 text-slate-300">
                                        <span>{{ __('Illustrative Daily Rate') }}</span>
                                        <span class="text-emerald-400 font-black text-sm" id="calcRoiDisplay">2.5%</span>
                                    </div>
                                     <input type="range" id="calcRoiSlider" aria-label="{{ __('Illustrative daily rate') }}" min="0.5" max="5.0" step="0.1" value="2.5"
                                           class="w-full h-2 bg-black/60 rounded-lg appearance-none cursor-pointer accent-emerald-400">
                                    <div class="flex justify-between text-[9px] text-slate-500 mt-1">
                                        <span>0.5%</span>
                                        <span>2.5%</span>
                                        <span>5.0%</span>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between items-center text-xs mb-2 text-slate-300">
                                        <span>{{ __('Trading Duration') }}</span>
                                        <span class="text-orange-400 font-black text-sm" id="calcDurationDisplay">30 Days</span>
                                    </div>
                                    <div class="grid grid-cols-4 gap-2 text-xs">
                                        <button type="button" class="calc-duration-btn py-2 rounded-xl bg-white/[0.03] border border-white/[0.08] text-slate-300 hover:border-amber-400 transition-all cursor-pointer" data-days="7" aria-pressed="false">7D</button>
                                        <button type="button" class="calc-duration-btn py-2 rounded-xl bg-white/[0.03] border border-white/[0.08] text-slate-300 hover:border-amber-400 transition-all cursor-pointer" data-days="14" aria-pressed="false">14D</button>
                                        <button type="button" class="calc-duration-btn active py-2 rounded-xl bg-amber-400 text-slate-950 font-bold border border-amber-400 transition-all cursor-pointer" data-days="30" aria-pressed="true">30D</button>
                                        <button type="button" class="calc-duration-btn py-2 rounded-xl bg-white/[0.03] border border-white/[0.08] text-slate-300 hover:border-amber-400 transition-all cursor-pointer" data-days="60" aria-pressed="false">60D</button>
                                    </div>
                                </div>
                            </div>

                            {{-- Projected Results Box --}}
                            <div class="p-6 sm:p-8 rounded-2xl bg-black/60 border border-white/[0.08] text-center space-y-4 relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 blur-2xl rounded-full pointer-events-none"></div>
                                <span class="text-[10px] text-slate-400 uppercase tracking-widest block">{{ __('Illustrative Projected Change') }}</span>
                                
                                <div class="text-4xl sm:text-5xl font-black text-emerald-400" id="calcProjectedProfit">
                                    +$3,750.00
                                </div>

                                <div class="pt-4 border-t border-white/[0.08] space-y-2 text-xs text-slate-400">
                                    <div class="flex justify-between">
                                        <span>{{ __('Initial Deposit:') }}</span>
                                        <span class="text-white font-bold" id="calcSummaryCapital">$5,000.00</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>{{ __('Daily Change:') }}</span>
                                        <span class="text-amber-300 font-bold" id="calcSummaryDaily">$125.00/day</span>
                                    </div>
                                    <div class="flex justify-between text-sm font-bold pt-2 border-t border-white/[0.04]">
                                        <span class="text-white">{{ __('Illustrative Ending Value:') }}</span>
                                        <span class="text-emerald-400" id="calcSummaryTotal">$8,750.00</span>
                                    </div>
                                </div>

                                <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.login') }}"
                                   class="block w-full py-4 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-black text-xs uppercase tracking-widest shadow-[0_0_25px_rgba(247,166,0,0.25)] transition-all focus:outline-none focus:ring-2 focus:ring-amber-300/60">
                                    {{ __('Review Available Strategies') }} →
                                </a>
                                <p class="text-[10px] leading-relaxed text-slate-500">{{ __('This simple calculation assumes a constant selected rate. Markets fluctuate and actual outcomes may differ, including losses.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================================================================================== --}}
        {{-- SECTION 5: HOW IT WORKS --}}
        {{-- ==================================================================================== --}}
        <section @class(['relative py-20 sm:py-28 border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('process')])>
            <div class="max-w-7xl mx-auto px-4 lg:px-8">
                <div class="max-w-3xl mx-auto text-center mb-16">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-3">
                        {{ __('HOW IT WORKS') }}
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight">
                        {{ $cmsProcess['heading'] ?? __('How Our Automated Trading Bots Work') }}
                    </h2>
                    @if(!empty($cmsProcess['body']))<p class="mt-4 text-sm sm:text-base leading-relaxed text-slate-400">{{ $cmsProcess['body'] }}</p>@endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 font-mono">
                    {{-- Step 1 --}}
                    <div class="p-6 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] relative group hover:border-amber-500/40 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center font-black text-sm mb-4">
                            01
                        </div>
                        <h3 class="text-base font-bold text-white mb-2">{{ __('Market Scanning') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            {{ __('A strategy evaluates configured market inputs according to its published rules and schedule.') }}
                        </p>
                    </div>

                    {{-- Step 2 --}}
                    <div class="p-6 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] relative group hover:border-amber-500/40 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/10 border border-orange-500/20 text-orange-400 flex items-center justify-center font-black text-sm mb-4">
                            02
                        </div>
                        <h3 class="text-base font-bold text-white mb-2">{{ __('Signal Analysis') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            {{ __('The strategy applies its configured conditions to determine when an action may be taken.') }}
                        </p>
                    </div>

                    {{-- Step 3 --}}
                    <div class="p-6 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] relative group hover:border-amber-500/40 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center font-black text-sm mb-4">
                            03
                        </div>
                        <h3 class="text-base font-bold text-white mb-2">{{ __('Automatic Trades') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            {{ __('Automated actions follow the strategy configuration; execution and results can vary with market conditions.') }}
                        </p>
                    </div>

                    {{-- Step 4 --}}
                    <div class="p-6 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] relative group hover:border-amber-500/40 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center font-black text-sm mb-4">
                            04
                        </div>
                        <h3 class="text-base font-bold text-white mb-2">{{ __('Account Records') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            {{ __('Review the plan status and recorded account activity from your authenticated dashboard.') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let activeCategory = 'all';
            let activeMarket = null;
            let currentDuration = 30;

            function filterBots() {
                const query = $('#botSearchInput').val().toLowerCase().trim();
                const container = $('#botsFleetContainer');
                const cards = container.children('.bot-card');
                let visibleCount = 0;

                cards.each(function() {
                    const $card = $(this);
                    const type = $card.data('type') ? $card.data('type').toString().toLowerCase() : '';
                    const name = $card.data('name') ? $card.data('name').toString().toLowerCase() : '';
                    const markets = $card.data('markets') || [];

                    let matchesCategory = (activeCategory === 'all' || type === activeCategory);
                    let matchesMarket = (!activeMarket || markets.includes(activeMarket));
                    let matchesQuery = (!query || name.includes(query) || markets.some(m => m.toLowerCase().includes(query)));

                    if (matchesCategory && matchesMarket && matchesQuery) {
                        $card.removeClass('hidden');
                        visibleCount++;
                    } else {
                        $card.addClass('hidden');
                    }
                });

                $('#visibleBotCount').text(visibleCount);

                if (visibleCount === 0) {
                    $('#noFleetBotsFound').removeClass('hidden');
                } else {
                    $('#noFleetBotsFound').addClass('hidden');
                }
            }

            // Category Tab Clicks
            $('.filter-tab-btn').on('click', function() {
                $('.filter-tab-btn').removeClass('active bg-amber-400 text-slate-950 font-bold')
                    .addClass('bg-white/[0.03] text-slate-300').attr('aria-pressed', 'false');
                $(this).addClass('active bg-amber-400 text-slate-950 font-bold')
                    .removeClass('bg-white/[0.03] text-slate-300').attr('aria-pressed', 'true');
                
                activeCategory = $(this).data('type');
                filterBots();
            });

            // Search Filter
            $('#botSearchInput').on('input', function() {
                filterBots();
            });

            // Market Quick Pills
            $('.market-pill-btn').on('click', function() {
                const market = $(this).data('market');
                if (activeMarket === market) {
                    activeMarket = null;
                    $('.market-pill-btn').removeClass('bg-amber-500/20 text-amber-300 border-amber-500/40').attr('aria-pressed', 'false');
                    $('#clearMarketFilters').addClass('hidden');
                } else {
                    activeMarket = market;
                    $('.market-pill-btn').removeClass('bg-amber-500/20 text-amber-300 border-amber-500/40').attr('aria-pressed', 'false');
                    $(this).addClass('bg-amber-500/20 text-amber-300 border-amber-500/40').attr('aria-pressed', 'true');
                    $('#clearMarketFilters').removeClass('hidden');
                }
                filterBots();
            });

            $('#clearMarketFilters').on('click', function() {
                activeMarket = null;
                $('.market-pill-btn').removeClass('bg-amber-500/20 text-amber-300 border-amber-500/40').attr('aria-pressed', 'false');
                $(this).addClass('hidden');
                filterBots();
            });

            // Reset Button
            $('#resetAllFiltersBtn').on('click', function() {
                $('#botSearchInput').val('');
                activeCategory = 'all';
                activeMarket = null;
                $('.filter-tab-btn[data-type="all"]').click();
                $('#clearMarketFilters').click();
            });

            // Sorting Handler
            $('#botSortSelector').on('change', function() {
                const sortType = $(this).val();
                const container = $('#botsFleetContainer');
                const cards = container.children('.bot-card').get();

                cards.sort(function(a, b) {
                    const $a = $(a);
                    const $b = $(b);

                    if (sortType === 'roi_desc') return $b.data('roi') - $a.data('roi');
                    if (sortType === 'min_asc') return Number($a.data('min')) - Number($b.data('min'));
                    if (sortType === 'name') return ($a.data('name') || '').localeCompare($b.data('name') || '');
                    return $b.data('id') - $a.data('id');
                });

                $.each(cards, function(idx, card) {
                    container.append(card);
                });
            });

            // ================= PROFIT CALCULATOR =================
            function updateCalculator() {
                const capital = parseFloat($('#calcCapitalSlider').val());
                const dailyRoi = parseFloat($('#calcRoiSlider').val());
                const days = currentDuration;

                const dailyProfit = (capital * dailyRoi) / 100;
                const totalProfit = dailyProfit * days;
                const totalMaturity = capital + totalProfit;

                $('#calcCapitalDisplay').text('$' + capital.toLocaleString('en-US'));
                $('#calcRoiDisplay').text(dailyRoi.toFixed(1) + '%');
                $('#calcDurationDisplay').text(days + ' Days');

                $('#calcProjectedProfit').text('+$' + totalProfit.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
                $('#calcSummaryCapital').text('$' + capital.toLocaleString('en-US', { minimumFractionDigits: 2 }));
                $('#calcSummaryDaily').text('$' + dailyProfit.toLocaleString('en-US', { minimumFractionDigits: 2 }) + '/day');
                $('#calcSummaryTotal').text('$' + totalMaturity.toLocaleString('en-US', { minimumFractionDigits: 2 }));
            }

            $('#calcCapitalSlider, #calcRoiSlider').on('input', updateCalculator);

            $('.calc-duration-btn').on('click', function() {
                $('.calc-duration-btn').removeClass('active bg-amber-400 text-slate-950 font-bold border-amber-400')
                    .addClass('bg-white/[0.03] text-slate-300 border-white/[0.08]').attr('aria-pressed', 'false');
                $(this).addClass('active bg-amber-400 text-slate-950 font-bold border-amber-400')
                    .removeClass('bg-white/[0.03] text-slate-300').attr('aria-pressed', 'true');
                
                currentDuration = parseInt($(this).data('days'));
                updateCalculator();
            });

            updateCalculator();
        });
    </script>
@endpush
