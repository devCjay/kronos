@extends('templates.york.blades.layouts.front')

@php
    $cmsSections = isset($cmsPage) && $cmsPage ? $cmsPage->enabledSections->keyBy('section_key') : collect();
    $cmsHero = $cmsSections->get('hero')?->content ?? [];
    $cmsMarket = $cmsSections->get('market_snapshot')?->content ?? [];
    $cmsVenues = $cmsSections->get('exchange_venues')?->content ?? [];
    $cmsBots = $cmsSections->get('trading_bots')?->content ?? [];
    $cmsProjection = $cmsSections->get('projection_calculator')?->content ?? [];
    $cmsBenefits = $cmsSections->get('platform_benefits')?->content ?? [];
    $cmsHow = $cmsSections->get('how_it_works')?->content ?? [];
    $cmsActivity = $cmsSections->get('account_activity')?->content ?? [];
    $cmsNetworks = $cmsSections->get('blockchain_networks')?->content ?? [];
    $cmsCompliance = $cmsSections->get('compliance')?->content ?? [];
    $cmsTeam = $cmsSections->get('team')?->content ?? [];
    $cmsReviews = $cmsSections->get('reviews')?->content ?? [];
    $cmsFaq = $cmsSections->get('faq')?->content ?? [];
    $cmsFinalCta = $cmsSections->get('final_cta')?->content ?? [];
@endphp

@section('content')
    <div id="home-page-stack" class="home-page-stack">
    {{-- ════════════════════════════════════════════════════════════════════════════════
         HERO DECK: ALGORITHMIC COMMAND CENTER & KINETIC TERMINAL
    ════════════════════════════════════════════════════════════════════════════════ --}}
    <section class="home-hero relative min-h-[100dvh] pt-28 sm:pt-32 pb-20 sm:pb-28 flex flex-col justify-between overflow-hidden bg-[#0b0e11] isolate">
        @include('templates.york.blades.pages.partials.cms-hero-media', ['hero' => $cmsHero])
        {{-- SVG Laser Dash Tracers Overlay (Effects 1 & 2: Moon Arc Edge Tracer + Data Pipeline Circuit) --}}
        <div class="home-hero-circuits absolute inset-0 pointer-events-none -z-10">
            <svg class="w-full h-full" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    {{-- Cyan Laser Beam Gradient --}}
                    <linearGradient id="amber-laser-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="rgba(247, 166, 0, 0)"/>
                        <stop offset="70%" stop-color="rgba(247, 166, 0, 0.6)"/>
                        <stop offset="100%" stop-color="#f7a600"/>
                    </linearGradient>

                    {{-- Gold Laser Beam Gradient --}}
                    <linearGradient id="gold-laser-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="rgba(226, 177, 60, 0)"/>
                        <stop offset="70%" stop-color="rgba(226, 177, 60, 0.6)"/>
                        <stop offset="100%" stop-color="#f7a600"/>
                    </linearGradient>

                    {{-- Laser Glow Filter --}}
                    <filter id="laser-glow" x="-20%" y="-20%" width="140%" height="140%">
                        <feGaussianBlur stdDeviation="3" result="blur"/>
                        <feMerge>
                            <feMergeNode in="blur"/>
                            <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                    </filter>
                </defs>

                {{-- Effect 2: Data Pipeline Connections (Left Content -> Right Terminal) --}}
                <path d="M 520 280 L 680 280 Q 740 280 740 330 L 740 410 Q 740 440 790 440 L 920 440" 
                      stroke="url(#amber-laser-grad)" stroke-width="1.5" fill="none"
                      class="circuit-laser-beam-1" style="filter: url(#laser-glow);"/>
                <path d="M 520 380 L 640 380 Q 700 380 700 420 L 700 480 Q 700 510 750 510 L 920 510" 
                      stroke="url(#gold-laser-grad)" stroke-width="1.5" fill="none"
                      class="circuit-laser-beam-2" style="filter: url(#laser-glow);"/>
            </svg>
        </div>

        {{-- Full-Screen Upside-Down Moon Arc Backdrop --}}
        <div class="home-hero-moon absolute inset-x-0 bottom-0 pointer-events-none -z-10 flex justify-center overflow-hidden">
            <div class="relative w-[150vw] sm:w-[130vw] md:w-[120vw] h-[300px] sm:h-[360px] bg-white/[0.015] border-t border-white/10 rounded-[50%_50%_0_0/100%_100%_0_0] shadow-[0_-20px_60px_rgba(247,166,0,0.08),inset_0_2px_0_rgba(255,255,255,0.12)] backdrop-blur-md flex flex-col justify-center items-center">
                
                {{-- SVG Laser Beam Tracing the Moon Arc Curve --}}
                <svg class="absolute inset-0 w-full h-full pointer-events-none overflow-visible" viewBox="0 0 1000 300" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="moon-arc-laser-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="rgba(247, 166, 0, 0)"/>
                            <stop offset="70%" stop-color="rgba(247, 166, 0, 0.7)"/>
                            <stop offset="100%" stop-color="#f7a600"/>
                        </linearGradient>
                        <filter id="arc-glow" x="-20%" y="-20%" width="140%" height="140%">
                            <feGaussianBlur stdDeviation="3" result="blur"/>
                            <feMerge>
                                <feMergeNode in="blur"/>
                                <feMergeNode in="SourceGraphic"/>
                            </feMerge>
                        </filter>
                    </defs>
                    <path d="M 0 300 Q 500 -20 1000 300" stroke="url(#moon-arc-laser-grad)" stroke-width="3" fill="none"
                          class="moon-arc-laser-path" style="filter: url(#arc-glow);"/>
                </svg>
                
                {{-- Glowing Arc Top Edge Accent --}}
                <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#f7a600]/60 to-transparent"></div>
                
                {{-- Concept 2: The SUPPORTED BLOCKCHAINS --}}
                <div class="hidden">
                    
                    {{-- Central Quantum Core Status Badge --}}
                    <div class="relative flex items-center justify-center mb-4">
                        <div class="absolute -inset-2 rounded-full bg-gradient-to-r from-amber-500/20 via-orange-500/30 to-orange-500/20 blur-xl fusion-core-pulse"></div>
                        <div class="relative inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#151a21]/90 border border-amber-500/40 text-[10px] font-mono font-bold text-amber-400 uppercase tracking-widest shadow-[0_0_20px_rgba(247,166,0,0.25)]">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-400"></span>
                            </span>
                            SUPPORTED BLOCKCHAINS · ON-CHAIN SETTLEMENT
                        </div>
                    </div>

                    {{-- Energy Rails Container --}}
                    <div class="relative w-full max-w-5xl flex items-center justify-center py-2">
                        
                        {{-- Horizontal Energy Beams behind capsules --}}
                        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-px bg-gradient-to-r from-transparent via-amber-400/40 to-transparent pointer-events-none"></div>
                        <div class="absolute inset-x-12 top-1/2 -translate-y-1/2 h-8 bg-amber-500/5 blur-xl pointer-events-none"></div>

                        {{-- Liquid Glass Quantum Token Capsules Deck --}}
                        <div class="relative z-10 flex flex-wrap items-center justify-center gap-2 sm:gap-3">
                            @foreach ($heroBlockchains as $chain)
                                @php
                                    $chainLogo = !empty($chain->logo) 
                                        ? asset($chain->logo) 
                                        : asset('assets/images/tokens/' . strtolower($chain->code) . '.png');
                                    $chainName = strtoupper($chain->name);
                                    $chainSymbol = strtoupper($chain->symbol ?? $chain->code);
                                @endphp
                                <div class="group relative flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-[#151a21]/95 border border-amber-500/20 hover:border-amber-400/60 hover:bg-amber-500/10 backdrop-blur-2xl shadow-[0_0_15px_rgba(247,166,0,0.1)] hover:shadow-[0_0_25px_rgba(247,166,0,0.35)] transition-all duration-300 transform hover:-translate-y-1 hover:scale-105 cursor-pointer select-none">
                                    <img src="{{ $chainLogo }}" 
                                         alt="{{ $chainName }}" 
                                         loading="lazy" 
                                         onerror="this.src='{{ asset('assets/images/tokens/' . strtolower($chainSymbol) . '.png') }}'"
                                         class="w-6 h-6 object-contain rounded-full shadow-[0_0_10px_rgba(247,166,0,0.3)] group-hover:scale-110 transition-transform duration-300">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-white tracking-wide group-hover:text-amber-300 transition-colors">{{ $chainName }}</span>
                                        <span class="text-[9px] font-mono font-bold text-amber-400/90 group-hover:text-amber-300 transition-colors">({{ $chainSymbol }})</span>
                                    </div>
                                    <div class="w-1.5 h-1.5 rounded-full bg-amber-500/40 group-hover:bg-amber-400 group-hover:shadow-[0_0_8px_#f7a600] transition-all duration-300"></div>
                                </div>
                            @endforeach
                        </div>

                    </div>

                </div>
            </div>
        </div>

        {{-- Vibrant Ambient Background Color Blobs --}}
        <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-[#f7a600]/35 to-amber-500/20 rounded-full blur-[120px] pointer-events-none -z-20 animate-pulse" style="animation-duration: 8s;"></div>
        <div class="absolute top-1/3 right-1/4 w-[600px] h-[600px] bg-gradient-to-br from-orange-600/30 via-orange-600/20 to-transparent rounded-full blur-[140px] pointer-events-none -z-20 animate-pulse" style="animation-duration: 12s;"></div>
        <div class="absolute bottom-10 left-1/3 w-[450px] h-[450px] bg-emerald-500/20 rounded-full blur-[130px] pointer-events-none -z-20"></div>
        <div class="fixed inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:32px_32px] opacity-[0.03] pointer-events-none -z-20"></div>

        <div class="max-w-7xl mx-auto px-4 lg:px-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                
                {{-- Left Asymmetric Content Deck --}}
                <div class="lg:col-span-7 space-y-8">
                    
                    {{-- Live Telemetry Status Pill (Dashboard Accent Primary Gold) --}}
                    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-[#f7a600]/10 border border-[#f7a600]/20 backdrop-blur-xl">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#f7a600] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#f7a600]"></span>
                        </span>
                        <span class="text-xs font-mono font-bold text-[#f7a600] tracking-wider uppercase">
                            {{ __('AI Trading Bots · Always-On Strategy Access') }}
                        </span>
                    </div>

                    {{-- Main Headline --}}
                    <div>
                        <h1 class="home-hero-title text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.08]">
                            <span class="text-white">
                                {{ $cmsHero['title'] ?? __('Automate Your Trading.') }}
                            </span> <br>
                            <span class="inline-flex items-baseline text-white"
                                  data-phrase="{{ $cmsHero['highlighted_title'] ?? __('Grow Your Portfolio.') }}"
                                  aria-label="{{ $cmsHero['highlighted_title'] ?? __('Grow Your Portfolio.') }}"
                                  x-data="{
                                    text: '',
                                    phrase: '',
                                    animating: true,
                                    type(index = 0) {
                                        if (index < this.phrase.length) {
                                            this.text = this.phrase.slice(0, index + 1);
                                            setTimeout(() => this.type(index + 1), 125);
                                        } else {
                                            setTimeout(() => this.erase(this.phrase.length), 1800);
                                        }
                                    },
                                    erase(index) {
                                        if (index > 0) {
                                            this.text = this.phrase.slice(0, index - 1);
                                            setTimeout(() => this.erase(index - 1), 85);
                                        } else {
                                            setTimeout(() => this.type(), 650);
                                        }
                                    }
                                  }"
                                  x-init="
                                    phrase = $el.dataset.phrase;
                                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                        text = phrase;
                                        animating = false;
                                    } else {
                                        setTimeout(() => type(), 500);
                                    }
                                  ">
                                <span aria-hidden="true" x-text="text">{{ $cmsHero['highlighted_title'] ?? __('Grow Your Portfolio.') }}</span>
                                <span aria-hidden="true"
                                      class="ml-1 inline-block h-[0.9em] w-[3px] rounded-full bg-amber-400 align-[-0.05em] shadow-[0_0_12px_rgba(247,166,0,0.9)]"
                                      :class="animating ? 'animate-pulse opacity-100' : 'opacity-0'">
                                </span>
                            </span>
                        </h1>
                    </div>

                    {{-- Subheadline --}}
                    <p class="text-base sm:text-lg text-slate-400 font-body leading-relaxed max-w-[54ch]">
                        {{ $cmsHero['description'] ?? __('Choose an automated trading strategy, allocate your preferred balance, and monitor recorded performance from one secure crypto dashboard.') }}
                    </p>

                    {{-- Action CTA Group matching Dashboard Quick Action Buttons --}}
                    <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:flex-wrap sm:items-center">
                        <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}"
                           class="group flex min-h-12 w-full items-center justify-center gap-2.5 rounded-xl bg-amber-400 px-7 py-3.5 text-black shadow-[0_0_28px_rgba(247,166,0,.25)] transition-all hover:bg-amber-300 hover:shadow-[0_0_36px_rgba(247,166,0,.38)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 sm:w-auto">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="text-xs font-black uppercase tracking-widest">{{ auth()->check() ? __('Open Bot Marketplace') : __('Create Free Account') }}</span>
                        </a>
                        <a href="{{ route('trading-bots') }}"
                           class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl border border-white/[0.1] bg-white/[0.03] px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-300 transition hover:border-amber-400/30 hover:bg-amber-400/[0.05] hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 sm:w-auto">
                            {{ __('Explore Strategies') }}
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    {{-- Supported blockchains, positioned directly after the hero actions --}}
                    {{-- Temporarily disabled
                    <div class="relative pt-2">
                        <div class="relative inline-flex max-w-full items-center gap-2 px-3 sm:px-4 py-1.5 rounded-full bg-[#151a21]/90 border border-amber-500/40 text-[8px] sm:text-[10px] font-mono font-bold text-amber-400 uppercase tracking-[0.12em] sm:tracking-widest shadow-[0_0_20px_rgba(247,166,0,0.2)]">
                            <span class="relative flex h-2 w-2 shrink-0">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-400"></span>
                            </span>
                            <span class="leading-relaxed">SUPPORTED BLOCKCHAINS · ON-CHAIN SETTLEMENT</span>
                        </div>

                        <div class="relative mt-3 flex flex-wrap items-center gap-2">
                            <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-px bg-gradient-to-r from-amber-400/35 to-transparent pointer-events-none"></div>
                            @foreach ($heroBlockchains as $chain)
                                @php
                                    $chainLogo = !empty($chain->logo)
                                        ? asset($chain->logo)
                                        : asset('assets/images/tokens/' . strtolower($chain->code) . '.png');
                                    $chainName = strtoupper($chain->name);
                                    $chainSymbol = strtoupper($chain->symbol ?? $chain->code);
                                @endphp
                                <div class="group relative z-10 flex items-center gap-2 px-2.5 sm:px-3 py-1.5 rounded-xl bg-[#151a21]/95 border border-amber-500/20 hover:border-amber-400/60 hover:bg-amber-500/10 backdrop-blur-2xl shadow-[0_0_12px_rgba(247,166,0,0.08)] transition-all duration-300 select-none">
                                    <img src="{{ $chainLogo }}"
                                         alt="{{ $chainName }}"
                                         loading="lazy"
                                         onerror="this.src='{{ asset('assets/images/tokens/' . strtolower($chainSymbol) . '.png') }}'"
                                         class="w-5 h-5 object-contain rounded-full shadow-[0_0_8px_rgba(247,166,0,0.25)]">
                                    <span class="text-[10px] sm:text-xs font-bold text-white tracking-wide group-hover:text-amber-300 transition-colors">{{ $chainName }}</span>
                                    <span class="hidden sm:inline text-[9px] font-mono font-bold text-amber-400/90">({{ $chainSymbol }})</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    --}}

                    {{-- Product trust signals: feature statements, not unverified performance claims --}}
                    <div class="grid grid-cols-1 gap-2 border-t border-white/[0.08] pt-6 sm:grid-cols-3 sm:gap-3" aria-label="{{ __('Platform capabilities') }}">
                        <div class="rounded-xl border border-white/[0.07] bg-white/[0.025] p-3.5">
                            <div class="font-mono text-[9px] font-black uppercase tracking-wider text-amber-400">{{ __('Automated') }}</div>
                            <div class="mt-1 text-xs font-bold text-white">{{ __('Strategy execution') }}</div>
                        </div>
                        <div class="rounded-xl border border-white/[0.07] bg-white/[0.025] p-3.5">
                            <div class="font-mono text-[9px] font-black uppercase tracking-wider text-emerald-400">{{ __('On-chain') }}</div>
                            <div class="mt-1 text-xs font-bold text-white">{{ __('Crypto settlement') }}</div>
                        </div>
                        <div class="rounded-xl border border-white/[0.07] bg-white/[0.025] p-3.5">
                            <div class="font-mono text-[9px] font-black uppercase tracking-wider text-slate-400">{{ __('Transparent') }}</div>
                            <div class="mt-1 text-xs font-bold text-white">{{ __('Activity records') }}</div>
                        </div>
                    </div>
                </div>

                {{-- Right Bleeding Multi-Layer Algorithmic Console Stack (Offset into Right Edge - Concept 1) --}}
                <div class="home-hero-terminal lg:col-span-5 relative w-full lg:w-[130%] lg:-mr-[30%] lg:[mask-image:linear-gradient(to_right,#000_75%,transparent_98%)] select-none">
                    
                    {{-- Stack Container --}}
                    <div class="relative space-y-4">
                        
                        {{-- Main Layer: AI Bot Execution Workspace --}}
                        <div class="relative group double-bezel-outer p-1 overflow-hidden shadow-2xl backdrop-blur-2xl">
                            <div class="absolute top-0 right-0 -mt-12 -mr-12 w-48 h-48 bg-[#f7a600]/10 rounded-full blur-3xl pointer-events-none z-0"></div>
                            <div class="absolute bottom-0 left-0 -mb-12 -ml-12 w-48 h-48 bg-orange-600/10 rounded-full blur-3xl pointer-events-none z-0"></div>

                            <div class="relative z-10 double-bezel-inner p-5 flex flex-col h-full justify-between overflow-hidden">
                                
                                {{-- Window Header --}}
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 border-b border-white/[0.08]">
                                    <div class="flex items-center gap-2">
                                        <div class="w-3 h-3 rounded-full bg-rose-500/80"></div>
                                        <div class="w-3 h-3 rounded-full bg-amber-500/80"></div>
                                        <div class="w-3 h-3 rounded-full bg-emerald-500/80"></div>
                                        <span class="hidden sm:inline text-xs font-mono text-slate-400 ml-2">TRADING_BOT_INTERFACE // PREVIEW</span>
                                    </div>
                                    <span class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-mono text-[9px] font-bold uppercase tracking-widest flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                        {{ __('INTERFACE PREVIEW') }}
                                    </span>
                                </div>

                                {{-- Upper Metric Deck --}}
                                <div class="grid grid-cols-2 gap-3 mt-4">
                                    <div class="bg-white/[0.02] border border-white/[0.06] rounded-xl p-3">
                                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">{{ __('Sample Allocation') }}</span>
                                        <div class="text-base font-bold text-white tracking-wide mt-0.5">$24,850.00</div>
                                    </div>
                                    <div class="bg-white/[0.02] border border-white/[0.06] rounded-xl p-3">
                                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">{{ __('Illustrative P&L') }}</span>
                                        <div class="text-base font-bold text-emerald-400 tracking-wide mt-0.5">+$3,842.10 (+15.4%)</div>
                                    </div>
                                </div>

                                {{-- Active Bot Card --}}
                                <div class="mt-3.5 space-y-3">
                                    <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-[#f7a600]/10 border border-[#f7a600]/20 flex items-center justify-center text-[#f7a600] font-bold text-sm">
                                                ⚡
                                            </div>
                                            <div>
                                                <h4 class="text-xs font-bold text-white">Apex Scalper Pro v4</h4>
                                                <p class="text-[10px] text-slate-400 font-mono">BTC/USDT · Automated Scalping</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-xs font-black font-mono text-emerald-400">+2.84%</div>
                                            <div class="text-[9px] text-slate-400 font-mono">{{ __('Sample return') }}</div>
                                        </div>
                                    </div>

                                    {{-- Live Order Log Feed --}}
                                    <div class="p-3 rounded-xl bg-black/60 border border-white/[0.05] space-y-1.5 font-mono text-[10px]">
                                        <div class="flex items-center justify-between text-slate-400">
                                            <span class="text-emerald-400">[SIMULATION] BUY BTC/USDT @ $94,280</span>
                                            <span class="text-slate-500">Just now</span>
                                        </div>
                                        <div class="flex items-center justify-between text-slate-400">
                                            <span class="text-emerald-400">[SIMULATION] SOL/USDT target +2.15%</span>
                                            <span class="text-slate-500">1m ago</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ==================================================================================== --}}
    {{-- SUPPORTED STRATEGY VENUES --}}
    {{-- ==================================================================================== --}}
    <section aria-labelledby="strategy-venues-title" @class(['strategy-venues-section relative py-14 sm:py-20 border-y border-white/[0.06] bg-gradient-to-b from-[#0b0e11] via-[#12161c] to-[#0b0e11] overflow-hidden isolate', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('exchange_venues')])>
        {{-- Ambient Corner Glows --}}
        <div class="absolute -top-24 left-1/4 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute -bottom-24 right-1/4 w-80 h-80 bg-[#f7a600]/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 sm:mb-10">
            <h2 id="strategy-venues-title" class="sr-only">{{ $cmsVenues['heading'] ?? __('Supported strategy venues') }}</h2>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.03] border border-white/10 backdrop-blur-xl">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                        </span>
                        <span class="text-[10px] font-mono font-bold text-slate-300 uppercase tracking-[0.2em]">
                            {{ __('STRATEGY MARKET COVERAGE') }}
                        </span>
                    </div>
                    <span class="text-xs font-mono font-bold text-slate-500">
                        {{ count($botTrading['exchanges'] ?? []) }} {{ __('venues represented') }}
                    </span>
                </div>

                <div class="hidden sm:flex items-center gap-2 text-[11px] font-mono text-slate-400">
                    <span class="text-amber-400 font-bold">●</span> {{ __('Availability varies by strategy') }}
                </div>
            </div>
        </div>

        {{-- Marquee Track with Left/Right Fading Masks --}}
        <div class="relative w-full overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)] york-marquee-wrapper group/marquee" tabindex="0" aria-label="{{ __('Supported strategy venues') }}">
            <div class="strategy-venue-marquee flex gap-3 sm:gap-5 items-center whitespace-nowrap py-2">
                @php
                    $exchangesList = !empty($botTrading['exchanges']) ? $botTrading['exchanges'] : [
                        'Binance', 'Bybit', 'OKX', 'Kraken', 'KuCoin', 'Bitget', 'Gate.io', 'Deribit', 'Huobi'
                    ];
                    // Duplicate 3 times for seamless infinite loop
                    $loopList = array_merge($exchangesList, $exchangesList, $exchangesList);
                @endphp

                @foreach ($loopList as $index => $exchange)
                    @php
                        $cleanCode = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $exchange));
                        if ($cleanCode === 'gateio' || $cleanCode === 'gate') {
                            $logoFile = 'gateio.svg';
                        } else {
                            $logoFile = $cleanCode . '.svg';
                        }
                        $logoPath = public_path('assets/images/exchanges/' . $logoFile);
                        $hasLogo = file_exists($logoPath);
                    @endphp

                    <div class="strategy-venue-card inline-flex items-center gap-3 min-w-[180px] px-4 sm:px-5 py-3.5 rounded-2xl bg-white/[0.025] hover:bg-white/[0.05] border border-white/[0.07] hover:border-amber-500/30 backdrop-blur-xl shadow-lg hover:shadow-[0_0_22px_rgba(247,166,0,0.1)] transition-all duration-300 shrink-0 select-none group">
                        <div class="strategy-venue-logo w-8 h-8 rounded-xl bg-white/[0.04] border border-white/10 flex items-center justify-center p-1.5 overflow-hidden group-hover:border-amber-500/30 group-hover:bg-amber-500/10 transition-colors">
                            @if ($hasLogo)
                                <img src="{{ asset('assets/images/exchanges/' . $logoFile) }}" 
                                     alt="{{ $exchange }}" 
                                     class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-300">
                            @else
                                <span class="text-[10px] font-mono font-black text-slate-300 group-hover:text-amber-400">
                                    {{ strtoupper(substr($exchange, 0, 2)) }}
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-col">
                            <div class="flex items-center gap-1.5">
                                <span class="text-xs font-bold text-white group-hover:text-amber-300 tracking-wide transition-colors">
                                    {{ $exchange }}
                                </span>
                            </div>
                            <span class="text-[9px] font-mono text-slate-500 group-hover:text-slate-400 transition-colors">
                                {{ __('Strategy venue') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <style>
            @keyframes yorkMarquee {
                0% { transform: translateX(0); }
                100% { transform: translateX(-33.333333%); }
            }
            .strategy-venue-marquee {
                display: flex;
                width: max-content;
                animation: yorkMarquee 55s linear infinite;
                will-change: transform;
            }
            .york-marquee-wrapper:hover .strategy-venue-marquee,
            .york-marquee-wrapper:focus-within .strategy-venue-marquee {
                animation-play-state: paused !important;
            }
            @media (prefers-reduced-motion: reduce) {
                .strategy-venue-marquee {
                    animation: none !important;
                    transform: none !important;
                }
                .york-marquee-wrapper {
                    overflow-x: auto;
                    mask-image: none;
                    -webkit-mask-image: none;
                }
            }
            @media (max-width: 639px) {
                .animate-york-marquee { animation: none; }
            }
            @media (prefers-reduced-motion: reduce) {
                .animate-york-marquee { animation: none; }
            }
        </style>
    </section>

    {{-- ==================================================================================== --}}
    {{-- SECTION 2: PRODUCT PILLAR 1 — AUTONOMOUS AI BOT FLEET (BENTO GRID 2.0) --}}
    {{-- ==================================================================================== --}}
    <section @class(['relative py-24 sm:py-32 bg-[#0b0e11] isolate overflow-hidden', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('trading_bots')])>
        {{-- Ambient Layered Glow Blobs --}}
        <div class="absolute top-1/4 left-0 -translate-y-1/2 w-[600px] h-[600px] bg-amber-500/10 rounded-full blur-[150px] pointer-events-none -z-10 animate-pulse" style="animation-duration: 9s;"></div>
        <div class="absolute bottom-10 right-0 w-[500px] h-[500px] bg-orange-600/15 rounded-full blur-[140px] pointer-events-none -z-10 animate-pulse" style="animation-duration: 12s;"></div>
        <div class="absolute top-1/2 right-1/3 w-[350px] h-[350px] bg-emerald-500/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full" x-data="{ activeFilter: 'all' }">
            
            {{-- Section Header & Filter Tabs --}}
            <div class="max-w-4xl mx-auto text-center mb-16 sm:mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-5 shadow-[0_0_20px_rgba(247,166,0,0.15)]">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    {{ __('AUTOMATED TRADING BOTS') }}
                </div>
                <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-[1.08] mb-6">
                    {{ $cmsBots['heading'] ?? __('Automation built around your strategy') }}
                </h2>
                <p class="text-base sm:text-lg text-slate-400 font-body leading-relaxed max-w-2xl mx-auto mb-10">
                    {{ $cmsBots['description'] ?? __('Explore rule-based bot strategies, compare their market focus and choose an approach that fits your goals. Trading involves risk, and strategy results can vary with market conditions.') }}
                </p>

                {{-- Interactive Filter Pill Bar --}}
                <div class="grid grid-cols-1 sm:inline-flex w-full sm:w-auto items-center justify-center gap-2 p-1.5 rounded-2xl bg-[#151a21] border border-white/[0.08] backdrop-blur-xl shadow-2xl">
                    <button type="button" @click="activeFilter = 'all'" :aria-pressed="activeFilter === 'all' ? 'true' : 'false'"
                            :class="activeFilter === 'all' ? 'bg-[#f7a600] text-[#0b0e11] font-black shadow-[0_0_20px_rgba(247,166,0,0.4)]' : 'text-slate-400 hover:text-white font-bold'"
                            class="px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-all duration-300">
                        {{ __('All Trading Bots') }}
                    </button>
                    <button type="button" @click="activeFilter = 'crypto'" :aria-pressed="activeFilter === 'crypto' ? 'true' : 'false'"
                            :class="activeFilter === 'crypto' ? 'bg-[#f7a600] text-[#0b0e11] font-black shadow-[0_0_20px_rgba(247,166,0,0.4)]' : 'text-slate-400 hover:text-white font-bold'"
                            class="px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-all duration-300">
                        {{ __('Crypto Bots') }}
                    </button>
                    <button type="button" @click="activeFilter = 'forex'" :aria-pressed="activeFilter === 'forex' ? 'true' : 'false'"
                            :class="activeFilter === 'forex' ? 'bg-[#f7a600] text-[#0b0e11] font-black shadow-[0_0_20px_rgba(247,166,0,0.4)]' : 'text-slate-400 hover:text-white font-bold'"
                            class="px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-all duration-300">
                        {{ __('Forex & Commodities') }}
                    </button>
                </div>
            </div>

            {{-- Market snapshot cards; controller data may fall back to illustrative values --}}
            @if(!isset($cmsPage) || !$cmsPage || $cmsSections->has('market_snapshot'))
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-4 mb-4">
                <p class="text-[10px] sm:text-xs font-mono font-bold uppercase tracking-[0.18em] text-slate-500">{{ $cmsMarket['heading'] ?? __('Market snapshot') }}</p>
                <p class="text-[10px] text-slate-600">{{ __('Reference data · prices may be delayed') }}</p>
            </div>
            <div class="grid grid-cols-1 min-[430px]:grid-cols-2 md:grid-cols-4 gap-4 mb-12">
                @php
                    $displayCards = !empty($marketStats) ? $marketStats : [
                        'BTCUSDT' => ['symbol' => 'BTCUSDT', 'base' => 'BTC', 'name' => 'BTC/USDT', 'price' => 96450.00, 'formatted_price' => '$96,450.00', 'change' => 3.42, 'formatted_change' => '+3.42%', 'is_positive' => true, 'volume' => '$28.4B', 'logo' => asset('assets/images/tokens/btc.png')],
                        'ETHUSDT' => ['symbol' => 'ETHUSDT', 'base' => 'ETH', 'name' => 'ETH/USDT', 'price' => 3620.50, 'formatted_price' => '$3,620.50', 'change' => 4.18, 'formatted_change' => '+4.18%', 'is_positive' => true, 'volume' => '$14.2B', 'logo' => asset('assets/images/tokens/eth.png')],
                        'SOLUSDT' => ['symbol' => 'SOLUSDT', 'base' => 'SOL', 'name' => 'SOL/USDT', 'price' => 214.80, 'formatted_price' => '$214.80', 'change' => 8.65, 'formatted_change' => '+8.65%', 'is_positive' => true, 'volume' => '$8.9B', 'logo' => asset('assets/images/tokens/sol.png')],
                        'BNBUSDT' => ['symbol' => 'BNBUSDT', 'base' => 'BNB', 'name' => 'BNB/USDT', 'price' => 685.20, 'formatted_price' => '$685.20', 'change' => 1.95, 'formatted_change' => '+1.95%', 'is_positive' => true, 'volume' => '$4.1B', 'logo' => asset('assets/images/tokens/bnb.png')],
                    ];
                @endphp

                @foreach ($displayCards as $card)
                    @php
                        $isPos = $card['is_positive'] ?? true;
                        $strokeColor = $isPos ? '#10b981' : '#f43f5e';
                        $pillBg = $isPos ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border-rose-500/20';
                    @endphp
                    <div class="p-4 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-400/40 backdrop-blur-xl transition-all duration-300 group shadow-lg">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <img src="{{ $card['logo'] }}" 
                                     alt="{{ $card['base'] }}" 
                                     loading="lazy" 
                                     onerror="this.src='{{ asset('assets/images/tokens/' . strtolower($card['base']) . '.png') }}'" 
                                     class="w-5 h-5 object-contain rounded-full">
                                <span class="text-xs font-bold text-white tracking-wide">{{ $card['name'] }}</span>
                            </div>
                            <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded border {{ $pillBg }}">
                                {{ $card['formatted_change'] }}
                            </span>
                        </div>
                        <div class="flex items-baseline justify-between font-mono">
                            <span class="text-base font-black text-white">{{ $card['formatted_price'] }}</span>
                            <span class="text-[9px] text-slate-500">24h Vol: {{ $card['volume'] }}</span>
                        </div>
                        <div class="h-8 w-full mt-2">
                            <svg class="w-full h-full" viewBox="0 0 100 30" preserveAspectRatio="none">
                                @if ($isPos)
                                    <path d="M0 25 L 20 20 L 40 22 L 60 10 L 80 12 L 100 5" fill="none" stroke="{{ $strokeColor }}" stroke-width="2" stroke-linecap="round"/>
                                @else
                                    <path d="M0 5 L 20 12 L 40 10 L 60 22 L 80 20 L 100 26" fill="none" stroke="{{ $strokeColor }}" stroke-width="2" stroke-linecap="round"/>
                                @endif
                            </svg>
                        </div>
                    </div>
                @endforeach
            </div>

            @endif
            {{-- Strategy catalogue --}}
            @if ($featuredBots->count() > 0)
                <div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-mono font-bold uppercase tracking-[0.2em] text-amber-400">{{ __('Featured strategies') }}</p>
                        <h3 class="mt-2 text-xl sm:text-2xl font-black text-white">{{ __('Compare before you activate') }}</h3>
                    </div>
                    <p class="max-w-md text-xs leading-relaxed text-slate-500 sm:text-right">{{ __('Displayed return ranges are configured plan parameters, not guaranteed results. Review all terms and risks before activating a bot.') }}</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6">
                    @foreach ($featuredBots as $index => $bot)
                        @php
                            $minRoi = number_format($bot->daily_return_min, 2);
                            $maxRoi = number_format($bot->daily_return_max, 2);
                            $minCapital = number_format($bot->min_amount, 2);
                            $durationDays = $bot->duration;
                            $pairsList = is_array($bot->traded_pairs) ? implode(', ', array_slice($bot->traded_pairs, 0, 3)) : ($bot->traded_pairs ?? 'BTC/USDT, ETH/USDT');
                            $typeBadge = strtoupper($bot->type ?? 'TRADING BOT');
                            $botCategory = strtolower($bot->type ?? 'crypto');
                            $botLogoUrl = !empty($bot->logo) 
                                ? (str_contains($bot->logo, '/') ? asset($bot->logo) : asset('assets/images/bots/' . $bot->logo)) 
                                : asset('assets/images/bots/bot-1.png');
                            $isFeatured = ($index === 0);
                        @endphp

                        @if ($isFeatured)
                            {{-- Wide Command Center Console Card (Spans 2 Columns) --}}
                            <div x-show="activeFilter === 'all' || activeFilter === '{{ $botCategory }}'"
                                 x-transition:enter="transition ease-out duration-300 transform" 
                                 x-transition:enter-start="opacity-0 scale-95" 
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="lg:col-span-2 group relative flex flex-col justify-between rounded-2xl bg-[#151a21]/95 border border-white/[0.1] hover:border-amber-400/40 p-5 sm:p-7 backdrop-blur-2xl shadow-[0_10px_40px_rgba(0,0,0,0.55)] transition-all duration-300 hover:shadow-[0_0_36px_rgba(247,166,0,0.12)]">
                                
                                {{-- Cybernetic Corner Reticles --}}
                                <div class="absolute top-3 left-3 text-slate-600 font-mono text-[9px] pointer-events-none select-none">+</div>
                                <div class="absolute top-3 right-3 text-slate-600 font-mono text-[9px] pointer-events-none select-none">+</div>
                                <div class="absolute bottom-3 left-3 text-slate-600 font-mono text-[9px] pointer-events-none select-none">+</div>
                                <div class="absolute bottom-3 right-3 text-slate-600 font-mono text-[9px] pointer-events-none select-none">+</div>

                                <div>
                                    {{-- Header Bar --}}
                                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-4 border-b border-white/[0.06]">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_10px_#10b981]"></span>
                                            <span class="px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-wider">
                                                {{ __('FEATURED BOT · ') }} {{ $typeBadge }}
                                            </span>
                                        </div>
                                        <span class="px-3 py-1 rounded-full bg-white/[0.03] border border-white/[0.08] text-slate-300 font-mono text-xs">
                                            {{ __('DURATION:') }} <strong class="text-white">{{ $durationDays }} {{ __('DAYS') }}</strong>
                                        </span>
                                    </div>

                                    {{-- Grid Body: Left Params + Right Live Telemetry Curve HUD --}}
                                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-center mb-8">
                                        
                                        {{-- Left Info Block --}}
                                        <div class="md:col-span-6 space-y-5">
                                            <div class="flex items-center gap-4">
                                                <div class="w-14 h-14 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center p-1.5 shadow-[0_0_20px_rgba(247,166,0,0.2)] shrink-0 overflow-hidden">
                                                    <img src="{{ $botLogoUrl }}" 
                                                         alt="{{ $bot->name }}" 
                                                         loading="lazy" 
                                                         onerror="this.src='{{ asset('assets/images/bots/bot-1.png') }}'"
                                                         class="w-full h-full object-cover rounded-xl">
                                                </div>
                                                <div>
                                                    <h3 class="text-2xl font-black text-white group-hover:text-amber-300 transition-colors tracking-tight">{{ $bot->name }}</h3>
                                                    <p class="text-xs font-mono text-amber-400/90 mt-1 flex items-center gap-1.5">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                                        {{ $pairsList }}
                                                    </p>
                                                </div>
                                            </div>

                                            {{-- Yield Box --}}
                                            <div class="p-5 rounded-2xl bg-gradient-to-br from-white/[0.03] to-white/[0.01] border border-white/[0.08] shadow-inner">
                                                <span class="text-[10px] font-mono font-bold uppercase text-slate-400 tracking-wider block mb-1">
                                                    {{ __('Configured Daily Range') }}
                                                </span>
                                                <div class="flex items-baseline gap-2">
                                                    <span class="text-3xl sm:text-4xl font-black font-mono text-white tracking-tight">
                                                        +{{ $minRoi }}% – {{ $maxRoi }}%
                                                    </span>
                                                    <span class="text-xs font-mono text-slate-400 uppercase font-bold">{{ __('per day') }}</span>
                                                </div>
                                            </div>

                                            {{-- Metadata Table --}}
                                            <div class="space-y-3 font-mono text-xs">
                                                <div class="flex justify-between items-center pb-2 border-b border-white/[0.05]">
                                                    <span class="text-slate-400">{{ __('Minimum Deposit') }}</span>
                                                    <span class="font-bold text-white">${{ $minCapital }}</span>
                                                </div>
                                                <div class="flex justify-between items-center pb-2 border-b border-white/[0.05]">
                                                    <span class="text-slate-400">{{ __('Capital Returned') }}</span>
                                                    <span class="font-bold text-emerald-400">{{ $bot->is_capital_returned ? __('Yes (When Plan Completes)') : __('Included in Daily Return') }}</span>
                                                </div>
                                                <div class="flex justify-between items-center">
                                                    <span class="text-slate-400">{{ __('Order Execution') }}</span>
                                                    <span class="font-bold text-slate-200">{{ __('Automated by strategy rules') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Right Telemetry & Live Sparkline HUD --}}
                                        <div class="md:col-span-6 p-5 rounded-2xl bg-black/60 border border-white/[0.08] space-y-4">
                                            <div class="flex items-center justify-between pb-2 border-b border-white/[0.08]">
                                                <span class="text-[10px] font-mono text-slate-400 uppercase font-bold tracking-widest flex items-center gap-1.5">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                                                    {{ __('STRATEGY PERFORMANCE PREVIEW') }}
                                                </span>
                                                <span class="text-[10px] font-mono text-amber-400 font-bold">{{ __('Illustrative chart') }}</span>
                                            </div>

                                            {{-- Animated SVG Performance Curve --}}
                                            <div class="relative h-28 w-full overflow-hidden rounded-xl bg-gradient-to-b from-amber-500/10 via-transparent to-transparent border border-amber-500/20 p-2">
                                                <svg class="w-full h-full overflow-visible" viewBox="0 0 300 80" preserveAspectRatio="none">
                                                    <defs>
                                                        <linearGradient id="featured-yield-grad-{{ $bot->id }}" x1="0" y1="0" x2="0" y2="1">
                                                            <stop offset="0%" stop-color="#10b981" stop-opacity="0.4"/>
                                                            <stop offset="100%" stop-color="#10b981" stop-opacity="0.0"/>
                                                        </linearGradient>
                                                    </defs>
                                                    <path d="M0 65 Q 40 55, 80 40 T 160 30 T 240 15 T 300 8 L 300 80 L 0 80 Z" fill="url(#featured-yield-grad-{{ $bot->id }})" />
                                                    <path d="M0 65 Q 40 55, 80 40 T 160 30 T 240 15 T 300 8" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" />
                                                    <circle cx="300" cy="8" r="4" fill="#f7a600" class="animate-pulse" />
                                                </svg>
                                            </div>

                                            {{-- Illustrative strategy activity --}}
                                            <div class="space-y-2 font-mono text-[10px] text-slate-400">
                                                <div class="flex items-center justify-between p-2 rounded-lg bg-white/[0.02] border border-white/[0.04]">
                                                    <span class="text-slate-300 font-bold">[SIMULATION] ENTRY CONDITION</span>
                                                    <span class="text-slate-500">{{ __('Example') }}</span>
                                                </div>
                                                <div class="flex items-center justify-between p-2 rounded-lg bg-white/[0.02] border border-white/[0.04]">
                                                    <span class="text-amber-400 font-bold">[SIMULATION] EXIT CONDITION</span>
                                                    <span class="text-slate-500">{{ __('Example') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                {{-- Review CTA --}}
                                <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}" 
                                   class="w-full pl-8 pr-2.5 py-2.5 rounded-full bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-between shadow-[0_0_35px_rgba(247,166,0,0.4)] hover:shadow-[0_0_50px_rgba(247,166,0,0.7)] group">
                                    <span>{{ __('Review Featured Strategy') }}</span>
                                    <span class="w-10 h-10 rounded-full bg-[#0b0e11]/20 flex items-center justify-center group-hover:translate-x-1 group-hover:-translate-y-[1px] transition-transform">
                                        <svg class="w-4 h-4 text-[#0b0e11]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        @else
                            {{-- Standard Compact Cards (1 Column for all other database bots) --}}
                            <div x-show="activeFilter === 'all' || activeFilter === '{{ $botCategory }}'"
                                 x-transition:enter="transition ease-out duration-300 transform" 
                                 x-transition:enter-start="opacity-0 scale-95" 
                                 x-transition:enter-end="opacity-100 scale-100"
                                  class="group relative flex flex-col justify-between rounded-2xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-400/35 p-5 sm:p-6 backdrop-blur-xl shadow-xl transition-all duration-300 hover:shadow-[0_0_28px_rgba(247,166,0,0.1)]">
                                <div>
                                    <div class="flex items-center justify-between gap-3 mb-6">
                                        <span class="px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[9px] font-bold uppercase tracking-wider">
                                            {{ $typeBadge }}
                                        </span>
                                        <span class="text-[10px] font-mono text-slate-400">
                                            {{ __('Duration:') }} {{ $durationDays }} {{ __('Days') }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-3.5 mb-5">
                                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 font-bold text-lg shrink-0 shadow-inner overflow-hidden p-1">
                                            <img src="{{ $botLogoUrl }}" 
                                                 alt="{{ $bot->name }}" 
                                                 loading="lazy" 
                                                 onerror="this.src='{{ asset('assets/images/bots/bot-1.png') }}'"
                                                 class="w-full h-full object-cover rounded-xl">
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-white group-hover:text-amber-300 transition-colors">{{ $bot->name }}</h3>
                                            <p class="text-xs font-mono text-slate-400 mt-0.5">{{ $pairsList }}</p>
                                        </div>
                                    </div>

                                    <div class="p-4 rounded-2xl bg-white/[0.02] border border-white/[0.05] mb-6">
                                        <span class="text-[10px] font-mono font-bold uppercase text-slate-400 tracking-wider block mb-1">
                                            {{ __('Configured Daily Range') }}
                                        </span>
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-2xl sm:text-3xl font-black font-mono text-white tracking-tight">{{ $minRoi }}% – {{ $maxRoi }}%</span>
                                            <span class="text-xs font-mono text-slate-400">{{ __('daily') }}</span>
                                        </div>
                                    </div>

                                    <div class="space-y-2.5 mb-8 font-mono text-xs text-slate-400">
                                        <div class="flex justify-between items-center pb-2 border-b border-white/[0.04]">
                                            <span>{{ __('Minimum Deposit') }}</span>
                                            <span class="font-bold text-white">${{ $minCapital }}</span>
                                        </div>
                                        <div class="flex justify-between items-center pb-2 border-b border-white/[0.04]">
                                            <span>{{ __('Capital Returned') }}</span>
                                            <span class="font-bold text-emerald-400">{{ $bot->is_capital_returned ? __('Yes (When Plan Completes)') : __('Included in Daily Return') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span>{{ __('Trading Hours') }}</span>
                                            <span class="font-bold text-slate-200">{{ __('24/7 Automated') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}" 
                                   class="w-full py-3.5 px-4 rounded-xl bg-white/[0.03] hover:bg-[#f7a600] border border-white/[0.1] hover:border-[#f7a600] text-white hover:text-[#0b0e11] font-bold text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-2 group/btn shadow-md hover:shadow-[0_0_25px_rgba(247,166,0,0.4)]">
                                    <span>{{ __('Review Strategy') }}</span>
                                    <svg class="w-4 h-4 text-slate-400 group-hover/btn:text-[#0b0e11] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-white/[0.08] bg-[#151a21]/80 px-5 py-12 sm:px-8 sm:py-16 text-center shadow-2xl">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl border border-amber-500/20 bg-amber-500/10 text-amber-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V9m5 10V5m5 14v-7m5 7V3"/>
                        </svg>
                    </div>
                    <h3 class="mt-5 text-xl font-black text-white">{{ __('No public strategies are available yet') }}</h3>
                    <p class="mx-auto mt-2 max-w-lg text-sm leading-relaxed text-slate-400">{{ __('New strategies will appear here after they have been configured and published by the platform team.') }}</p>
                    <a href="{{ route('home') }}#faq" class="mt-6 inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] px-5 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:border-amber-500/30 hover:text-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                        {{ __('Learn how trading bots work') }}
                    </a>
                </div>

                @if (false)
                {{-- Default Curated High-End Bento Grid 2.0 Deck --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                    
                    {{-- Wide Featured Command Center Console Card (Spans 2 Columns) --}}
                    <div x-show="activeFilter === 'all' || activeFilter === 'scalping'" 
                         x-transition:enter="transition ease-out duration-300 transform" 
                         x-transition:enter-start="opacity-0 scale-95" 
                         x-transition:enter-end="opacity-100 scale-100"
                         class="lg:col-span-2 group relative flex flex-col justify-between rounded-3xl bg-[#151a21]/95 border border-white/[0.1] hover:border-amber-400/50 p-7 sm:p-9 backdrop-blur-2xl shadow-[0_10px_40px_rgba(0,0,0,0.8)] transition-all duration-500 hover:-translate-y-1.5 hover:shadow-[0_0_50px_rgba(247,166,0,0.2)]">
                        
                        {{-- Cybernetic Corner Reticles --}}
                        <div class="absolute top-3 left-3 text-slate-600 font-mono text-[9px] pointer-events-none select-none">+</div>
                        <div class="absolute top-3 right-3 text-slate-600 font-mono text-[9px] pointer-events-none select-none">+</div>
                        <div class="absolute bottom-3 left-3 text-slate-600 font-mono text-[9px] pointer-events-none select-none">+</div>
                        <div class="absolute bottom-3 right-3 text-slate-600 font-mono text-[9px] pointer-events-none select-none">+</div>

                        <div>
                            {{-- Header Bar --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-4 border-b border-white/[0.06]">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_10px_#10b981]"></span>
                                    <span class="px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-wider">
                                        {{ __('FEATURED BOT · FAST SCALPING') }}
                                    </span>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-white/[0.03] border border-white/[0.08] text-slate-300 font-mono text-xs">
                                    {{ __('DURATION:') }} <strong class="text-white">30 {{ __('DAYS') }}</strong>
                                </span>
                            </div>

                            {{-- Grid Body: Left Params + Right Live Telemetry Curve HUD --}}
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-center mb-8">
                                
                                {{-- Left Info Block --}}
                                <div class="md:col-span-6 space-y-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center p-1.5 shadow-[0_0_20px_rgba(247,166,0,0.2)] shrink-0 overflow-hidden">
                                            <img src="{{ asset('assets/images/bots/bot-1.png') }}" alt="Apex Scalper Pro" loading="lazy" class="w-full h-full object-cover rounded-xl">
                                        </div>
                                        <div>
                                            <h3 class="text-2xl font-black text-white group-hover:text-amber-300 transition-colors tracking-tight">Apex Scalper Pro v4</h3>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="px-2 py-0.5 rounded bg-white/[0.04] text-[10px] font-mono text-amber-400 border border-white/[0.06]">BTC/USDT</span>
                                                <span class="px-2 py-0.5 rounded bg-white/[0.04] text-[10px] font-mono text-amber-400 border border-white/[0.06]">ETH/USDT</span>
                                                <span class="px-2 py-0.5 rounded bg-white/[0.04] text-[10px] font-mono text-amber-400 border border-white/[0.06]">SOL/USDT</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Yield Box --}}
                                    <div class="p-5 rounded-2xl bg-gradient-to-br from-white/[0.03] to-white/[0.01] border border-white/[0.08] shadow-inner">
                                        <span class="text-[10px] font-mono font-bold uppercase text-slate-400 tracking-wider block mb-1">
                                            {{ __('Target Daily Return') }}
                                        </span>
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-4xl sm:text-5xl font-black font-mono text-emerald-400 tracking-tight drop-shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                                                +1.80% – 3.20%
                                            </span>
                                            <span class="text-xs font-mono text-slate-400 uppercase font-bold">{{ __('Daily Return') }}</span>
                                        </div>
                                    </div>

                                    {{-- Metadata Table --}}
                                    <div class="space-y-3 font-mono text-xs">
                                        <div class="flex justify-between items-center pb-2 border-b border-white/[0.05]">
                                            <span class="text-slate-400">{{ __('Minimum Deposit') }}</span>
                                            <span class="font-bold text-white">$100.00</span>
                                        </div>
                                        <div class="flex justify-between items-center pb-2 border-b border-white/[0.05]">
                                            <span class="text-slate-400">{{ __('Capital Returned') }}</span>
                                            <span class="font-bold text-emerald-400">{{ __('Yes (When Plan Completes)') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-slate-400">{{ __('Trading Strategy') }}</span>
                                            <span class="font-bold text-amber-400">{{ __('Fast Short-Term Scalping') }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Right Telemetry & Live Sparkline HUD --}}
                                <div class="md:col-span-6 p-5 rounded-2xl bg-black/60 border border-white/[0.08] space-y-4">
                                    <div class="flex items-center justify-between pb-2 border-b border-white/[0.08]">
                                        <span class="text-[10px] font-mono text-slate-400 uppercase font-bold tracking-widest flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                                            {{ __('STRATEGY PERFORMANCE PREVIEW') }}
                                        </span>
                                        <span class="text-[10px] font-mono text-amber-400 font-bold">{{ __('Illustrative chart') }}</span>
                                    </div>

                                    {{-- Animated SVG Performance Curve --}}
                                    <div class="relative h-28 w-full overflow-hidden rounded-xl bg-gradient-to-b from-amber-500/10 via-transparent to-transparent border border-amber-500/20 p-2">
                                        <svg class="w-full h-full overflow-visible" viewBox="0 0 300 80" preserveAspectRatio="none">
                                            <defs>
                                                <linearGradient id="curated-yield-grad" x1="0" y1="0" x2="0" y2="1">
                                                    <stop offset="0%" stop-color="#10b981" stop-opacity="0.4"/>
                                                    <stop offset="100%" stop-color="#10b981" stop-opacity="0.0"/>
                                                </linearGradient>
                                            </defs>
                                            <path d="M0 65 Q 40 55, 80 40 T 160 30 T 240 15 T 300 8 L 300 80 L 0 80 Z" fill="url(#curated-yield-grad)" />
                                            <path d="M0 65 Q 40 55, 80 40 T 160 30 T 240 15 T 300 8" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" />
                                            <circle cx="300" cy="8" r="4" fill="#f7a600" class="animate-pulse" />
                                        </svg>
                                    </div>

                                    {{-- Live Execution Micro-Feed --}}
                                    <div class="space-y-2 font-mono text-[10px] text-slate-400">
                                        <div class="flex items-center justify-between p-2 rounded-lg bg-white/[0.02] border border-white/[0.04]">
                                            <span class="text-emerald-400 font-bold">[FILL] BUY BTC @ $94,280</span>
                                            <span class="text-slate-500">0.04s ago</span>
                                        </div>
                                        <div class="flex items-center justify-between p-2 rounded-lg bg-white/[0.02] border border-white/[0.04]">
                                            <span class="text-amber-400 font-bold">[PROFIT] SOL/USDT +2.18%</span>
                                            <span class="text-slate-500">1.2s ago</span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {{-- Action CTA --}}
                            <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}" 
                               class="w-full py-4 px-6 rounded-2xl bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-3 shadow-[0_0_30px_rgba(247,166,0,0.4)] hover:shadow-[0_0_45px_rgba(247,166,0,0.7)] transform hover:-translate-y-0.5">
                                <span>{{ __('Start Apex Scalper Bot') }}</span>
                                <svg class="w-4 h-4 text-[#0b0e11]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    {{-- Card 2: Grid Matrix Alpha (1 Column) --}}
                    <div x-show="activeFilter === 'all' || activeFilter === 'grid'"
                         x-transition:enter="transition ease-out duration-300 transform" 
                         x-transition:enter-start="opacity-0 scale-95" 
                         x-transition:enter-end="opacity-100 scale-100"
                         class="group relative flex flex-col justify-between rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-400/40 p-6 sm:p-8 backdrop-blur-xl shadow-2xl transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_0_35px_rgba(247,166,0,0.15)]">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <span class="px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[9px] font-bold uppercase tracking-wider">
                                    {{ __('GRID TRADING') }}
                                </span>
                                <span class="text-[10px] font-mono text-slate-400">
                                    {{ __('Duration:') }} 15 {{ __('Days') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3.5 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center p-1.5 shadow-inner overflow-hidden shrink-0">
                                    <img src="{{ asset('assets/images/bots/bot-2.png') }}" alt="Grid Matrix Alpha" loading="lazy" class="w-full h-full object-cover rounded-xl">
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white group-hover:text-amber-300 transition-colors">Grid Matrix Alpha</h3>
                                    <p class="text-xs font-mono text-slate-400 mt-0.5">BNB/USDT · AVAX/USDT · POL/USDT</p>
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-white/[0.02] border border-white/[0.05] mb-6">
                                <span class="text-[10px] font-mono font-bold uppercase text-slate-400 tracking-wider block mb-1">
                                    {{ __('Target Daily Return') }}
                                </span>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-3xl font-black font-mono text-emerald-400 tracking-tight">+0.90% – 1.60%</span>
                                    <span class="text-xs font-mono text-slate-400">{{ __('daily') }}</span>
                                </div>
                            </div>

                            <div class="space-y-2.5 mb-8 font-mono text-xs text-slate-400">
                                <div class="flex justify-between items-center pb-2 border-b border-white/[0.04]">
                                    <span>{{ __('Minimum Deposit') }}</span>
                                    <span class="font-bold text-white">$50.00</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-white/[0.04]">
                                    <span>{{ __('Capital Returned') }}</span>
                                    <span class="font-bold text-emerald-400">{{ __('Yes (When Plan Completes)') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>{{ __('Trading Strategy') }}</span>
                                    <span class="font-bold text-slate-200">{{ __('Price Range Grid Trading') }}</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}" 
                           class="w-full py-3.5 px-4 rounded-xl bg-white/[0.03] hover:bg-[#f7a600] border border-white/[0.1] hover:border-[#f7a600] text-white hover:text-[#0b0e11] font-bold text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-2 group/btn shadow-md hover:shadow-[0_0_25px_rgba(247,166,0,0.4)]">
                            <span>{{ __('Start Grid Bot') }}</span>
                            <svg class="w-4 h-4 text-slate-400 group-hover/btn:text-[#0b0e11] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>

                    {{-- Card 3: Sentinel Yield Vault (1 Column) --}}
                    <div x-show="activeFilter === 'all' || activeFilter === 'neutral'"
                         x-transition:enter="transition ease-out duration-300 transform" 
                         x-transition:enter-start="opacity-0 scale-95" 
                         x-transition:enter-end="opacity-100 scale-100"
                         class="group relative flex flex-col justify-between rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-400/40 p-6 sm:p-8 backdrop-blur-xl shadow-2xl transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_0_35px_rgba(247,166,0,0.15)]">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-6">
                                <span class="px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[9px] font-bold uppercase tracking-wider">
                                    {{ __('BALANCED ARBITRAGE') }}
                                </span>
                                <span class="text-[10px] font-mono text-slate-400">
                                    {{ __('Duration:') }} 7 {{ __('Days') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3.5 mb-5">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center p-1.5 shadow-inner overflow-hidden shrink-0">
                                    <img src="{{ asset('assets/images/bots/bot-3.png') }}" alt="Sentinel Yield Vault" loading="lazy" class="w-full h-full object-cover rounded-xl">
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white group-hover:text-amber-300 transition-colors">Sentinel Yield Vault</h3>
                                    <p class="text-xs font-mono text-slate-400 mt-0.5">USDT · USDC · EUR/USD</p>
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-white/[0.02] border border-white/[0.05] mb-6">
                                <span class="text-[10px] font-mono font-bold uppercase text-slate-400 tracking-wider block mb-1">
                                    {{ __('Target Daily Return') }}
                                </span>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-3xl font-black font-mono text-emerald-400 tracking-tight">+0.50% – 0.95%</span>
                                    <span class="text-xs font-mono text-slate-400">{{ __('daily') }}</span>
                                </div>
                            </div>

                            <div class="space-y-2.5 mb-8 font-mono text-xs text-slate-400">
                                <div class="flex justify-between items-center pb-2 border-b border-white/[0.04]">
                                    <span>{{ __('Minimum Deposit') }}</span>
                                    <span class="font-bold text-white">$25.00</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-white/[0.04]">
                                    <span>{{ __('Capital Returned') }}</span>
                                    <span class="font-bold text-emerald-400">{{ __('Yes (When Plan Completes)') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span>{{ __('Trading Strategy') }}</span>
                                    <span class="font-bold text-slate-200">{{ __('Cross-Exchange Arbitrage') }}</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}" 
                           class="w-full py-3.5 px-4 rounded-xl bg-white/[0.03] hover:bg-[#f7a600] border border-white/[0.1] hover:border-[#f7a600] text-white hover:text-[#0b0e11] font-bold text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-2 group/btn shadow-md hover:shadow-[0_0_25px_rgba(247,166,0,0.4)]">
                            <span>{{ __('Start Sentinel Bot') }}</span>
                            <svg class="w-4 h-4 text-slate-400 group-hover/btn:text-[#0b0e11] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>

                </div>
                @endif
            @endif

        </div>
    </section>

    

    {{-- ==================================================================================== --}}
    {{-- TRADINGVIEW CRYPTO TICKER TAPE BANNER --}}
    {{-- ==================================================================================== --}}
    <div class="relative w-full bg-[#0b0e11]/90 border-y border-white/[0.08] overflow-hidden py-2 backdrop-blur-2xl z-20 [mask-image:linear-gradient(to_right,transparent,#000_8%,#000_92%,transparent)]">
        <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
              "symbols": [
                {
                  "proName": "BITSTAMP:BTCUSD",
                  "title": "Bitcoin"
                },
                {
                  "proName": "BITSTAMP:ETHUSD",
                  "title": "Ethereum"
                },
                {
                  "proName": "BINANCE:SOLUSDT",
                  "title": "Solana"
                },
                {
                  "proName": "BINANCE:BNBUSDT",
                  "title": "BNB"
                },
                {
                  "proName": "BINANCE:XRPUSDT",
                  "title": "XRP"
                },
                {
                  "proName": "BINANCE:ADAUSDT",
                  "title": "Cardano"
                },
                {
                  "proName": "BINANCE:AVAXUSDT",
                  "title": "Avalanche"
                },
                {
                  "proName": "BINANCE:ARBUSDT",
                  "title": "Arbitrum"
                },
                {
                  "proName": "BINANCE:NEARUSDT",
                  "title": "NEAR Protocol"
                },
                {
                  "proName": "BINANCE:SUIUSDT",
                  "title": "SUI"
                }
              ],
              "showSymbolLogo": true,
              "isTransparent": true,
              "displayMode": "adaptive",
              "colorTheme": "dark",
              "locale": "en"
            }
            </script>
        </div>
    </div>

    {{-- ==================================================================================== --}}
    {{-- RECENT DEPOSIT & WITHDRAWAL ACTIVITY --}}
    {{-- ==================================================================================== --}}
    <div class="relative w-full bg-[#151a21]/95 border-y border-white/[0.08] overflow-hidden py-3.5 backdrop-blur-2xl z-20 isolate">
        {{-- Marquee Track with Left/Right Fading Edge Masks --}}
        <div class="relative w-full overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)] tx-marquee-wrapper group/txmarquee">
            <div class="flex gap-4 sm:gap-6 items-center whitespace-nowrap animate-tx-marquee py-1">
                @php
                    $streamItems = [];

                    // 1. Process real deposits from DB
                    if (!empty($recentDeposits) && $recentDeposits->count() > 0) {
                        foreach ($recentDeposits as $dep) {
                            $userName = $dep->user ? substr($dep->user->username ?? $dep->user->name ?? 'User', 0, 3) . '***' : '0x' . substr(md5($dep->id), 0, 4) . '...';
                            $chainName = $dep->blockchain ? $dep->blockchain->name : ($dep->blockchainToken ? $dep->blockchainToken->symbol : 'Crypto');
                            $streamItems[] = [
                                'type' => 'DEPOSIT',
                                'color' => 'emerald',
                                'user' => $userName,
                                'amount' => '+$' . number_format($dep->total_amount ?? $dep->amount, 2),
                                'asset' => strtoupper($dep->currency ?? 'USDT'),
                                'via' => $chainName,
                                'time' => $dep->created_at ? $dep->created_at->diffForHumans(null, true) . ' ago' : '1m ago',
                            ];
                        }
                    }

                    // 2. Process real withdrawals from DB
                    if (!empty($recentWithdrawals) && $recentWithdrawals->count() > 0) {
                        foreach ($recentWithdrawals as $wd) {
                            $userName = $wd->user ? substr($wd->user->username ?? $wd->user->name ?? 'User', 0, 3) . '***' : '0x' . substr(md5($wd->id), 0, 4) . '...';
                            $methodName = $wd->blockchain ? $wd->blockchain->name : ($wd->blockchainToken ? $wd->blockchainToken->symbol : 'On-Chain');
                            $streamItems[] = [
                                'type' => 'WITHDRAWAL',
                                'color' => 'cyan',
                                'user' => $userName,
                                'amount' => '-$' . number_format($wd->amount_payable ?? $wd->amount, 2),
                                'asset' => strtoupper($wd->currency ?? 'USDC'),
                                'via' => $methodName,
                                'time' => $wd->created_at ? $wd->created_at->diffForHumans(null, true) . ' ago' : '2m ago',
                            ];
                        }
                    }

                    $finalStream = $streamItems;
                    // Duplicate for infinite seamless marquee loop
                    $loopStream = array_merge($finalStream, $finalStream);
                @endphp

                @forelse ($loopStream as $tx)
                    @if ($tx['type'] === 'DEPOSIT')
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-emerald-500/[0.04] hover:bg-emerald-500/[0.1] border border-emerald-500/20 hover:border-emerald-500/40 text-emerald-400 font-mono text-xs shadow-sm hover:shadow-[0_0_15px_rgba(16,185,129,0.2)] transition-all duration-300 transform hover:-translate-y-0.5 shrink-0 select-none group cursor-pointer">
                            <span class="relative flex h-2 w-2 shrink-0">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                            </span>
                            <strong class="text-white text-[11px] font-bold tracking-wider">[{{ $tx['type'] }}]</strong>
                            <span class="text-emerald-300 font-black">{{ $tx['amount'] }} {{ $tx['asset'] }}</span>
                            <span class="text-slate-400 text-[10px]">via <span class="text-slate-300 font-bold">{{ $tx['via'] }}</span></span>
                            <span class="text-slate-600 text-[10px]">•</span>
                            <span class="text-slate-500 text-[10px]">{{ $tx['time'] }}</span>
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-amber-500/[0.04] hover:bg-amber-500/[0.1] border border-amber-500/20 hover:border-amber-500/40 text-amber-400 font-mono text-xs shadow-sm hover:shadow-[0_0_15px_rgba(247,166,0,0.2)] transition-all duration-300 transform hover:-translate-y-0.5 shrink-0 select-none group cursor-pointer">
                            <span class="relative flex h-2 w-2 shrink-0">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-400"></span>
                            </span>
                            <strong class="text-white text-[11px] font-bold tracking-wider">[{{ $tx['type'] }}]</strong>
                            <span class="text-amber-300 font-black">{{ $tx['amount'] }} {{ $tx['asset'] }}</span>
                            <span class="text-slate-400 text-[10px]">via <span class="text-slate-300 font-bold">{{ $tx['via'] }}</span></span>
                            <span class="text-slate-600 text-[10px]">•</span>
                            <span class="text-slate-500 text-[10px]">{{ $tx['time'] }}</span>
                        </div>
                    @endif
                @empty
                    <div class="mx-4 flex min-h-12 w-[calc(100vw-2rem)] items-center justify-center rounded-xl border border-white/[0.06] bg-white/[0.02] px-4 text-center text-xs text-slate-500 sm:mx-auto sm:w-auto sm:min-w-[520px]">
                        {{ __('No recent public account activity is available.') }}
                    </div>
                @endforelse
            </div>
        </div>

        <style>
            @keyframes txMarquee {
                0% { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
            .animate-tx-marquee {
                display: flex;
                width: max-content;
                animation: txMarquee 80s linear infinite;
            }
            .tx-marquee-wrapper:hover .animate-tx-marquee,
            .animate-tx-marquee:hover {
                animation-play-state: paused !important;
            }
            @media (prefers-reduced-motion: reduce) {
                .animate-tx-marquee { animation: none; }
            }
        </style>
    </div>

    {{-- ==================================================================================== --}}
    {{-- SECTION 3: INTERACTIVE YIELD & PROFIT SIMULATOR (CALCULATOR CONSOLE) --}}
    {{-- ==================================================================================== --}}
    <section @class(['relative py-24 sm:py-32 bg-[#0b0e11] isolate overflow-hidden', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('projection_calculator')])>
        {{-- Ambient Layered Glow Blobs --}}
        <div class="absolute top-1/3 left-0 w-[550px] h-[550px] bg-amber-500/10 rounded-full blur-[150px] pointer-events-none -z-10 animate-pulse" style="animation-duration: 8s;"></div>
        <div class="absolute bottom-10 right-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[140px] pointer-events-none -z-10 animate-pulse" style="animation-duration: 10s;"></div>

        <div class="max-w-7xl mx-auto px-4 lg:px-8 w-full">
            
            {{-- Section Header --}}
            <div class="max-w-3xl mx-auto text-center mb-16 sm:mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-4 shadow-[0_0_20px_rgba(247,166,0,0.15)]">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    {{ __('STRATEGY PROJECTION') }}
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] mb-5">
                    {{ $cmsProjection['heading'] ?? __('Explore a Strategy Scenario') }}
                </h2>
                <p class="text-base sm:text-lg text-slate-400 font-body leading-relaxed">
                    {{ $cmsProjection['description'] ?? __('Adjust the amount and duration to explore a mathematical projection based on a published strategy range. Projections are illustrative and are not guaranteed results.') }}
                </p>
            </div>

            @php
                $firstBot = $featuredBots->first();
                $defaultBotId = $firstBot ? $firstBot->id : 0;
                $defaultDeposit = $firstBot ? (float)$firstBot->min_amount : 0;
                $defaultRoi = $firstBot ? round((($firstBot->daily_return_min + $firstBot->daily_return_max) / 2) / 100, 4) : 0;
                $defaultName = $firstBot ? $firstBot->name : '';
                $defaultTerm = $firstBot ? $firstBot->duration : 0;
            @endphp

            @if ($firstBot)
            {{-- Split Simulator Console (Alpine.js State) --}}
            <div class="max-w-6xl mx-auto rounded-3xl bg-[#151a21]/95 border border-white/[0.1] backdrop-blur-2xl shadow-[0_20px_60px_rgba(0,0,0,0.9)] p-6 sm:p-10 lg:p-12 relative overflow-hidden"
                 x-data="{
                    selectedBotId: {{ $defaultBotId }},
                    depositAmount: {{ $defaultDeposit }},
                    selectedRoi: {{ $defaultRoi }},
                    strategyName: '{{ addslashes($defaultName) }}',
                    termDays: {{ $defaultTerm }},
                    get totalProfit() {
                        return (this.depositAmount * this.selectedRoi * this.termDays).toFixed(2);
                    },
                    get projectedTotal() {
                        return (parseFloat(this.depositAmount) + parseFloat(this.totalProfit)).toFixed(2);
                    },
                    get dailyReturn() {
                        return (this.depositAmount * this.selectedRoi).toFixed(2);
                    }
                 }">
                
                {{-- Cybernetic Accent Reticles --}}
                <div class="absolute top-4 left-4 text-slate-700 font-mono text-[10px] pointer-events-none select-none">+ CALCULATOR // READY</div>
                <div class="absolute top-4 right-4 text-slate-700 font-mono text-[10px] pointer-events-none select-none">ILLUSTRATIVE OUTPUT</div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    
                    {{-- Left Controls Panel (7 Cols) --}}
                    <div class="lg:col-span-7 space-y-8">
                        
                        {{-- Crypto Market Sentiment Speedometer HUD Widget --}}
                        <div class="hidden p-4 rounded-2xl bg-white/[0.02] border border-white/[0.08] flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 font-mono font-bold text-xs">
                                    78
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-white flex items-center gap-2">
                                        <span>{{ __('Market Activity Level') }}</span>
                                        <span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 text-[9px] font-mono font-bold uppercase">{{ __('HIGH ACTIVITY') }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ __('Active trading conditions across major crypto markets') }}</span>
                                </div>
                            </div>
                            {{-- Speedometer Arc SVG --}}
                            <div class="w-28 h-9 relative flex items-center justify-center shrink-0">
                                <svg class="w-full h-full" viewBox="0 0 100 50">
                                    <path d="M 10 45 A 35 35 0 0 1 90 45" fill="none" stroke="#ffffff15" stroke-width="8" stroke-linecap="round"/>
                                    <path d="M 10 45 A 35 35 0 0 1 78 18" fill="none" stroke="#f7a600" stroke-width="8" stroke-linecap="round"/>
                                    <circle cx="50" cy="45" r="4" fill="#f7a600" />
                                    <line x1="50" y1="45" x2="72" y2="22" stroke="#f7a600" stroke-width="2.5" stroke-linecap="round"/>
                                </svg>
                            </div>
                        </div>
                        
                        {{-- Control 1: Capital Allocation Slider --}}
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <label for="projection-amount" class="text-xs font-mono font-bold uppercase text-slate-300 tracking-wider flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    {{ __('1. SELECT INVESTMENT AMOUNT') }}
                                </label>
                                <div class="px-4 py-1.5 rounded-xl bg-white/[0.04] border border-amber-500/30 text-emerald-400 font-mono font-black text-lg shadow-inner">
                                    $<span x-text="Number(depositAmount).toLocaleString()">1,000</span>
                                </div>
                            </div>

                            <input type="range" id="projection-amount"
                                   min="50" 
                                   max="50000" 
                                   step="50" 
                                   x-model="depositAmount"
                                   class="w-full h-2.5 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-[#f7a600] focus:outline-none shadow-inner">

                            {{-- Preset Quick Select Buttons --}}
                            <div class="flex flex-wrap gap-2 pt-1">
                                <button type="button" @click="depositAmount = 500" class="px-3 py-1.5 rounded-lg bg-white/[0.03] hover:bg-amber-500/20 border border-white/[0.08] hover:border-amber-500/40 text-slate-300 text-xs font-mono transition-all">$500</button>
                                <button type="button" @click="depositAmount = 1000" class="px-3 py-1.5 rounded-lg bg-white/[0.03] hover:bg-amber-500/20 border border-white/[0.08] hover:border-amber-500/40 text-slate-300 text-xs font-mono transition-all">$1,000</button>
                                <button type="button" @click="depositAmount = 5000" class="px-3 py-1.5 rounded-lg bg-white/[0.03] hover:bg-amber-500/20 border border-white/[0.08] hover:border-amber-500/40 text-slate-300 text-xs font-mono transition-all">$5,000</button>
                                <button type="button" @click="depositAmount = 10000" class="px-3 py-1.5 rounded-lg bg-white/[0.03] hover:bg-amber-500/20 border border-white/[0.08] hover:border-amber-500/40 text-slate-300 text-xs font-mono transition-all">$10,000</button>
                                <button type="button" @click="depositAmount = 25000" class="px-3 py-1.5 rounded-lg bg-white/[0.03] hover:bg-amber-500/20 border border-white/[0.08] hover:border-amber-500/40 text-slate-300 text-xs font-mono transition-all">$25,000</button>
                            </div>
                        </div>

                        {{-- Control 2: Strategy Selector Cards --}}
                        <div class="space-y-4">
                            <label class="text-xs font-mono font-bold uppercase text-slate-300 tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                {{ __('2. CHOOSE TRADING BOT') }}
                            </label>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-72 overflow-y-auto pr-1">
                                @if ($featuredBots->count() > 0)
                                    @foreach ($featuredBots as $bot)
                                        @php
                                            $avgRoiPercent = number_format(($bot->daily_return_min + $bot->daily_return_max) / 2, 2);
                                            $roiDecimal = round((($bot->daily_return_min + $bot->daily_return_max) / 2) / 100, 4);
                                            $botLogoUrl = !empty($bot->logo) 
                                                ? (str_contains($bot->logo, '/') ? asset($bot->logo) : asset('assets/images/bots/' . $bot->logo)) 
                                                : asset('assets/images/bots/bot-1.png');
                                        @endphp
                                        <div role="button" tabindex="0" @click="selectedBotId = {{ $bot->id }}; selectedRoi = {{ $roiDecimal }}; strategyName = '{{ addslashes($bot->name) }}'; termDays = {{ $bot->duration }}; if (depositAmount < {{ $bot->min_amount }}) depositAmount = {{ $bot->min_amount }};" @keydown.enter.prevent="$el.click()" @keydown.space.prevent="$el.click()"
                                             :aria-pressed="selectedBotId === {{ $bot->id }} ? 'true' : 'false'"
                                             :class="selectedBotId === {{ $bot->id }} ? 'border-amber-400 bg-amber-500/10 shadow-[0_0_20px_rgba(247,166,0,0.2)]' : 'border-white/[0.08] bg-white/[0.02] hover:border-white/20'"
                                             class="p-3.5 rounded-2xl border cursor-pointer transition-all duration-300 flex flex-col justify-between group">
                                            <div class="flex items-center gap-2.5 mb-2">
                                                <img src="{{ $botLogoUrl }}" alt="{{ $bot->name }}" loading="lazy" class="w-6 h-6 object-cover rounded-lg shrink-0">
                                                <h4 class="text-xs font-bold text-white group-hover:text-amber-300 transition-colors line-clamp-1">{{ $bot->name }}</h4>
                                            </div>
                                            <div class="flex items-center justify-between font-mono text-[10px]">
                                                <span class="text-slate-400">{{ strtoupper($bot->type ?? 'CRYPTO') }}</span>
                                                <span class="font-black text-amber-400">{{ $avgRoiPercent }}% {{ __('configured avg.') }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        {{-- Control 3: Lockup Term Duration --}}
                        <div class="space-y-4">
                            <label class="text-xs font-mono font-bold uppercase text-slate-300 tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                {{ __('3. CHOOSE PLAN DURATION') }}
                            </label>

                            <div class="flex flex-wrap gap-2.5">
                                <template x-for="days in [7, 15, 30, 60, 90]">
                                    <button type="button" @click="termDays = days" :aria-pressed="termDays === days ? 'true' : 'false'"
                                            :class="termDays === days ? 'bg-[#f7a600] text-[#0b0e11] font-black shadow-[0_0_20px_rgba(247,166,0,0.4)]' : 'bg-white/[0.03] text-slate-300 border-white/[0.08] hover:bg-white/[0.08]'"
                                            class="px-5 py-2.5 rounded-xl border text-xs font-mono uppercase tracking-wider transition-all duration-300">
                                        <span x-text="days + ' Days'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                    </div>

                    {{-- Right Projections Glass Receipt Panel (5 Cols) --}}
                    <div class="lg:col-span-5 p-7 sm:p-8 rounded-3xl bg-black/80 border border-white/[0.1] shadow-2xl relative space-y-6">
                        
                        {{-- Receipt Header --}}
                        <div class="flex items-center justify-between pb-4 border-b border-white/[0.08]">
                            <div class="flex items-center gap-2">
                                <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></div>
                                <span class="text-xs font-mono font-bold text-white tracking-wider uppercase">{{ __('ESTIMATED RETURNS SUMMARY') }}</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-mono text-[10px] font-bold">
                                {{ __('PROJECTION ONLY') }}
                            </span>
                        </div>

                        {{-- Calculation Breakdown Deck --}}
                        <div class="space-y-4 font-mono text-xs">
                            
                            <div class="flex justify-between items-center pb-3 border-b border-white/[0.04]">
                                <span class="text-slate-400">{{ __('Initial Deposit') }}</span>
                                <span class="font-bold text-white" x-text="'$' + Number(depositAmount).toLocaleString()">$1,000.00</span>
                            </div>

                            <div class="flex justify-between items-center pb-3 border-b border-white/[0.04]">
                                <span class="text-slate-400">{{ __('Selected Bot') }}</span>
                                <span class="font-bold text-amber-400" x-text="strategyName">Apex Scalper Pro</span>
                            </div>

                            <div class="flex justify-between items-center pb-3 border-b border-white/[0.04]">
                                <span class="text-slate-400">{{ __('Plan Duration') }}</span>
                                <span class="font-bold text-slate-200" x-text="termDays + ' Days'">30 Days</span>
                            </div>

                            <div class="flex justify-between items-center pb-3 border-b border-white/[0.04]">
                                <span class="text-slate-400">{{ __('Projected Daily Change') }}</span>
                                <span class="font-bold text-emerald-400" x-text="'+$' + Number(dailyReturn).toLocaleString('en-US', {minimumFractionDigits: 2})">+$24.00</span>
                            </div>

                            <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 space-y-1">
                                <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest block">{{ __('Projected Change') }}</span>
                                <div class="text-3xl font-black text-emerald-400 tracking-tight" x-text="'+$' + Number(totalProfit).toLocaleString('en-US', {minimumFractionDigits: 2})">
                                    +$720.00
                                </div>
                            </div>

                            <div class="p-5 rounded-2xl bg-white/[0.03] border border-white/[0.08] space-y-1 shadow-inner">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">{{ __('Illustrative Ending Value') }}</span>
                                <div class="text-4xl font-black text-white tracking-tight" x-text="'$' + Number(projectedTotal).toLocaleString('en-US', {minimumFractionDigits: 2})">
                                    $1,720.00
                                </div>
                            </div>

                            {{-- Deploy Contract CTA Button (Button-in-Button Architecture) --}}
                            <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}" 
                               class="w-full pl-8 pr-2.5 py-2.5 rounded-full bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-between shadow-[0_0_35px_rgba(247,166,0,0.4)] hover:shadow-[0_0_50px_rgba(247,166,0,0.7)] group">
                                <span>{{ __('Review Trading Strategies') }}</span>
                                <span class="w-10 h-10 rounded-full bg-[#0b0e11]/20 flex items-center justify-center group-hover:translate-x-1 group-hover:-translate-y-[1px] transition-transform">
                                    <svg class="w-4 h-4 text-[#0b0e11]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </span>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
    </section>


    {{-- ==================================================================================== --}}
    {{-- SECTION 6: NATIVE ON-CHAIN INFRASTRUCTURE --}}
    {{-- ==================================================================================== --}}
    <section id="infrastructure" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('blockchain_networks')])>
        {{-- Background Accents --}}
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[350px] bg-amber-500/5 rounded-full blur-[180px] pointer-events-none select-none -z-10"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16 sm:mb-20">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                    {{ __('SUPPORTED CRYPTO NETWORKS') }}
                </div>
                <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight mb-4">
                    {{ $cmsNetworks['heading'] ?? __('Configured Crypto Network Options.') }}
                </h2>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                    {{ $cmsNetworks['description'] ?? __('Review the blockchain networks configured for account deposits and withdrawal requests. Availability depends on the selected asset and current platform settings.') }}
                </p>
            </div>

            {{-- Compact blockchain capsule rail, matching the hero asset treatment --}}
            <div class="relative max-w-6xl mx-auto py-5">
                <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-px bg-gradient-to-r from-transparent via-amber-400/40 to-transparent pointer-events-none"></div>
                <div class="absolute inset-x-12 top-1/2 -translate-y-1/2 h-12 bg-amber-500/5 blur-2xl pointer-events-none"></div>
                <div class="relative z-10 flex flex-wrap items-center justify-center gap-2 sm:gap-3">
                    @forelse ($heroBlockchains as $chain)
                        @php
                            $chainLogo = !empty($chain->logo) ? asset($chain->logo) : asset('assets/images/tokens/' . strtolower($chain->code) . '.png');
                            $chainSymbol = strtoupper($chain->symbol ?? $chain->code);
                        @endphp
                        <div class="group relative flex items-center gap-2 sm:gap-2.5 px-3 sm:px-3.5 py-2 rounded-2xl bg-[#151a21]/95 border border-amber-500/20 hover:border-amber-400/60 hover:bg-amber-500/10 backdrop-blur-2xl shadow-[0_0_15px_rgba(247,166,0,0.1)] hover:shadow-[0_0_25px_rgba(247,166,0,0.35)] transition-all duration-300 hover:-translate-y-1 hover:scale-105 cursor-default select-none"
                             title="{{ $chain->network ?? $chain->name }}">
                            <img src="{{ $chainLogo }}"
                                 alt="{{ $chain->name }}"
                                 loading="lazy"
                                 class="w-6 h-6 object-contain rounded-full shadow-[0_0_10px_rgba(247,166,0,0.3)] group-hover:scale-110 transition-transform duration-300">
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] sm:text-xs font-bold text-white tracking-wide group-hover:text-amber-300 transition-colors">{{ strtoupper($chain->name) }}</span>
                                <span class="text-[9px] font-mono font-bold text-amber-400/90 group-hover:text-amber-300 transition-colors">({{ $chainSymbol }})</span>
                            </div>
                            <div class="w-1.5 h-1.5 shrink-0 rounded-full bg-amber-500/40 group-hover:bg-amber-400 group-hover:shadow-[0_0_8px_#f7a600] transition-all duration-300"></div>
                        </div>
                    @empty
                        <p class="rounded-xl border border-white/[0.06] bg-white/[0.02] px-5 py-4 text-sm text-slate-500">{{ __('Network options will appear here when configured.') }}</p>
                    @endforelse
                </div>
            </div>
            @else
                <div class="mx-auto max-w-3xl rounded-2xl border border-white/[0.08] bg-[#151a21]/80 px-6 py-12 text-center">
                    <h3 class="text-xl font-black text-white">{{ __('No strategy is available for projection') }}</h3>
                    <p class="mt-2 text-sm text-slate-400">{{ __('The projection tool will become available when a trading strategy is published.') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ==================================================================================== --}}
    {{-- SECTION: SECURITY & ACCOUNT CONTROLS --}}
    {{-- ==================================================================================== --}}
    <section id="security" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('platform_benefits')])>
        {{-- Background Glow Blobs --}}
        <div class="absolute top-1/2 left-1/3 -translate-y-1/2 w-[600px] h-[600px] bg-amber-500/10 rounded-full blur-[180px] pointer-events-none select-none -z-10"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16 sm:mb-20">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                    {{ __('SECURITY & ACCOUNT PROTECTION') }}
                </div>
                <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight mb-4">
                    {{ $cmsBenefits['heading'] ?? __('Clear Controls for Account and Strategy Access.') }}
                </h2>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                    {{ $cmsBenefits['body'] ?? __('Use account authentication, transaction records, strategy limits, and withdrawal review tools to manage activity from one dashboard.') }}
                </p>
            </div>

            {{-- 4-Card Double-Bezel Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Card 1 --}}
                <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-amber-400/40 transition-all duration-300">
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-6 sm:p-8 flex flex-col justify-between h-full">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-300 transition-colors">{{ __('Account Access') }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ __('Manage sign-in and account access through the security options available in your profile.') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-amber-400/40 transition-all duration-300">
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-6 sm:p-8 flex flex-col justify-between h-full">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-300 transition-colors">{{ __('Strategy Allocation') }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ __('Review the amount, duration, and configured parameters before activating an available strategy.') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 3 --}}
                <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-amber-400/40 transition-all duration-300">
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-6 sm:p-8 flex flex-col justify-between h-full">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-300 transition-colors">{{ __('Activity Monitoring') }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ __('Follow account and strategy records from your dashboard and review changes throughout the plan term.') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 4 --}}
                <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-amber-400/40 transition-all duration-300">
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-6 sm:p-8 flex flex-col justify-between h-full">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-amber-300 transition-colors">{{ __('Withdrawal Records') }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ __('Track submitted withdrawal requests and their current processing status in your account history.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================================================================================== --}}
    {{-- SECTION 7: HOW IT WORKS — 3-STEP EXECUTION PIPELINE --}}
    {{-- ==================================================================================== --}}
    <section id="how-it-works" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('how_it_works')])>
        {{-- Background Glow Blobs --}}
        <div class="absolute top-1/3 right-0 w-[500px] h-[500px] bg-orange-600/10 rounded-full blur-[160px] pointer-events-none select-none -z-10"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16 sm:mb-20">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                    {{ __('HOW IT WORKS') }}
                </div>
                <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight mb-4">
                    {{ $cmsHow['heading'] ?? __('Start Automated Trading in 3 Simple Steps.') }}
                </h2>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                    {{ $cmsHow['body'] ?? __('Choose an automated bot, allocate your preferred balance, and monitor recorded activity from your dashboard.') }}
                </p>
            </div>

            {{-- 3-Step Double-Bezel Grid with Connecting Laser Beam --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                {{-- Desktop Kinetic Laser Connector Beam --}}
                <div class="hidden md:block absolute top-16 left-1/6 right-1/6 h-[2px] bg-gradient-to-r from-amber-500/40 via-orange-500/60 to-amber-500/40 -z-0"></div>

                {{-- Step 1 --}}
                <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-amber-400/40 transition-all duration-300 relative">
                    <div class="absolute top-0 left-10 right-10 h-[1.5px] bg-gradient-to-r from-transparent via-amber-400 to-transparent"></div>
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-8 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex items-center justify-between mb-8">
                                <span class="text-3xl font-mono font-black text-amber-400/40 group-hover:text-amber-400 transition-colors">01</span>
                                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center group-hover:scale-110 transition-transform shadow-[0_0_20px_rgba(247,166,0,0.2)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3 group-hover:text-amber-300 transition-colors">{{ __('1. Deposit Funds') }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ __('Easily deposit USDT, BTC, ETH, SOL, or other supported cryptocurrencies into your account.') }}</p>
                        </div>
                        <div class="mt-8 pt-4 border-t border-white/[0.08] font-mono text-[10px] text-amber-400 font-bold uppercase tracking-widest">
                            + FAST CRYPTO DEPOSIT
                        </div>
                    </div>
                </div>

                {{-- Step 2 --}}
                <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-orange-400/40 transition-all duration-300 relative">
                    <div class="absolute top-0 left-10 right-10 h-[1.5px] bg-gradient-to-r from-transparent via-orange-400 to-transparent"></div>
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-8 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex items-center justify-between mb-8">
                                <span class="text-3xl font-mono font-black text-orange-400/40 group-hover:text-orange-400 transition-colors">02</span>
                                <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/20 text-orange-400 flex items-center justify-center group-hover:scale-110 transition-transform shadow-[0_0_20px_rgba(168,85,247,0.2)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3 group-hover:text-orange-300 transition-colors">{{ __('2. Choose a Trading Bot') }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ __('Select an automated trading bot plan that matches your goals and preferred duration.') }}</p>
                        </div>
                        <div class="mt-8 pt-4 border-t border-white/[0.08] font-mono text-[10px] text-orange-400 font-bold uppercase tracking-widest">
                            + ONE-CLICK START
                        </div>
                    </div>
                </div>

                {{-- Step 3 --}}
                <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-amber-400/40 transition-all duration-300 relative">
                    <div class="absolute top-0 left-10 right-10 h-[1.5px] bg-gradient-to-r from-transparent via-amber-400 to-transparent"></div>
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-8 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex items-center justify-between mb-8">
                                <span class="text-3xl font-mono font-black text-amber-400/40 group-hover:text-amber-400 transition-colors">03</span>
                                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center group-hover:scale-110 transition-transform shadow-[0_0_20px_rgba(247,166,0,0.2)]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-3 group-hover:text-amber-300 transition-colors">{{ __('3. Monitor the Strategy') }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ __('Follow the plan status and account records from your dashboard, then submit eligible withdrawal requests through the available workflow.') }}</p>
                        </div>
                        <div class="mt-8 pt-4 border-t border-white/[0.08] font-mono text-[10px] text-amber-400 font-bold uppercase tracking-widest">
                            + DASHBOARD ACTIVITY RECORDS
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================================================================================== --}}
    {{-- SECTION 8: LIVE EXECUTION LEDGER & VERIFIED AUDIT STREAM --}}
    {{-- ==================================================================================== --}}
    <section id="ledger" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('account_activity')])>
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-8 lg:gap-12 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        {{ __('ACCOUNT ACTIVITY') }}
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight">{{ $cmsActivity['heading'] ?? __('Records you can review from your dashboard.') }}</h2>
                    <p class="mt-5 text-slate-400 text-sm sm:text-base leading-relaxed">{{ __('Your account area brings strategy status, deposit records, and withdrawal requests into one place. Displayed records reflect your own account activity—not a simulated public trade feed.') }}</p>
                    <a href="{{ auth()->check() ? route('user.dashboard') : route('user.login') }}" class="mt-7 inline-flex min-h-11 items-center justify-center rounded-xl bg-[#f7a600] px-5 py-3 text-xs font-black uppercase tracking-wider text-[#0b0e11] transition hover:bg-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-300/60">
                        {{ auth()->check() ? __('Open Dashboard') : __('Sign In to View Activity') }}
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach ([
                        ['label' => __('Strategy status'), 'detail' => __('Follow active plan details and duration.')],
                        ['label' => __('Deposit history'), 'detail' => __('Review recorded funding activity.')],
                        ['label' => __('Withdrawal requests'), 'detail' => __('Check submitted request statuses.')],
                    ] as $activityFeature)
                        <div class="rounded-2xl border border-white/[0.08] bg-[#151a21]/90 p-5 shadow-xl">
                            <span class="mb-5 block h-1 w-8 rounded-full bg-amber-400"></span>
                            <h3 class="text-sm font-bold text-white">{{ $activityFeature['label'] }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $activityFeature['detail'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if (false)
        {{-- Background Accents --}}
        <div class="absolute bottom-0 left-1/3 w-[600px] h-[300px] bg-amber-500/5 rounded-full blur-[180px] pointer-events-none select-none -z-10"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-8 mb-16">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                        {{ __('LIVE ACTIVITY') }}
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight">
                        {{ __('Live Trades & Payouts') }} <br class="hidden sm:inline">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-amber-100 to-amber-400/70">{{ __('in Real Time.') }}</span>
                    </h2>
                </div>
                <p class="text-slate-400 text-sm sm:text-base max-w-md lg:text-right leading-relaxed">
                    {{ __('See live trading orders and bot profit distributions as they happen.') }}
                </p>
            </div>

            {{-- Live Execution Ledger Stream Double-Bezel --}}
            <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] relative overflow-hidden">
                <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-6 sm:p-8 relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-white/[0.08] font-mono text-xs text-slate-400">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-white font-bold">{{ __('LIVE ACTIVITY FEED') }}</span>
                        </div>
                        <span class="text-[10px] text-slate-500 hidden sm:inline">{{ __('AUTOMATED ENGINE v4.8') }}</span>
                    </div>

                    <div class="space-y-3 font-mono text-xs">
                        <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-amber-400/30 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="px-2 py-0.5 rounded bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-bold">[BUY_ORDER]</span>
                                <span class="text-white font-bold">BTC/USDT</span>
                                <span class="text-slate-500">· Apex Scalper Pro</span>
                            </div>
                            <div class="flex items-center gap-4 text-slate-400">
                                <span>Qty: 0.85 BTC</span>
                                <span class="text-emerald-400 font-bold">+$342.10 Profit</span>
                                <span class="text-[10px] text-slate-500">Just now</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-amber-400/30 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="px-2 py-0.5 rounded bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-bold">[COPY_SYNC]</span>
                                <span class="text-white font-bold">SOL/USDT</span>
                                <span class="text-slate-500">· Satoshi Trading Systems</span>
                            </div>
                            <div class="flex items-center gap-4 text-slate-400">
                                <span>1,420 Copiers Synced</span>
                                <span class="text-emerald-400 font-bold">+2.84% Return</span>
                                <span class="text-[10px] text-slate-500">1m ago</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-xl bg-white/[0.02] border border-white/[0.06] flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-amber-400/30 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="px-2 py-0.5 rounded bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-bold">[TARGET_HIT]</span>
                                <span class="text-white font-bold">ETH/USDT</span>
                                <span class="text-slate-500">· Grid Matrix Alpha</span>
                            </div>
                            <div class="flex items-center gap-4 text-slate-400">
                                <span>Target 2 Filled</span>
                                <span class="text-emerald-400 font-bold">+$188.50 Profit</span>
                                <span class="text-[10px] text-slate-500">3m ago</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- ==================================================================================== --}}
    {{-- SECTION: COMPLIANCE INFORMATION & PUBLIC DOCUMENTS --}}
    {{-- ==================================================================================== --}}
    @if (!empty($regulatoryCompliance))
    <section id="compliance" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('compliance')])>
        {{-- Ambient Depth Blobs --}}
        <div class="absolute top-1/2 left-0 -translate-y-1/2 w-[550px] h-[550px] bg-emerald-500/10 rounded-full blur-[160px] pointer-events-none select-none -z-10"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="grid lg:grid-cols-12 gap-8 items-stretch">
                
                {{-- Left: Regulatory Bodies & Standards (7 cols) --}}
                <div class="lg:col-span-7 p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] flex flex-col justify-between">
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-8 sm:p-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-6">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                {{ __('COMPLIANCE INFORMATION') }}
                            </div>
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight mb-6">
                                {{ $cmsCompliance['heading'] ?? __('Review Published Compliance Details.') }}
                            </h2>
                            <p class="text-slate-400 text-sm sm:text-base leading-relaxed mb-8">
                                {{ $cmsCompliance['description'] ?? __('Review the regulatory references and public documents configured by the platform. Open each document for its complete scope and current status.') }}
                            </p>
                        </div>

                        @if (!empty($regulatoryCompliance['regulators']))
                            <div class="space-y-4 pt-6 border-t border-white/[0.08]">
                                <h4 class="text-xs font-mono font-bold text-slate-300 uppercase tracking-widest">{{ __('PUBLISHED REGULATORY REFERENCES') }}</h4>
                                <div class="flex flex-wrap gap-3">
                                    @foreach ($regulatoryCompliance['regulators'] as $regulator)
                                        <div class="px-5 py-3 rounded-2xl bg-white/[0.03] border border-white/[0.1] hover:border-emerald-400/40 transition-colors flex items-center gap-3">
                                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                            <span class="text-xs font-bold text-white">{{ __($regulator) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Right: Official Public PDF Certificates (5 cols) --}}
                <div class="lg:col-span-5 p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] flex flex-col justify-between">
                    <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-8 sm:p-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex items-center justify-between mb-8 pb-4 border-b border-white/[0.08]">
                                <div>
                                    <h3 class="text-xl font-bold text-white">{{ __('Public Documents') }}</h3>
                                    <span class="text-xs text-slate-400 font-mono">{{ __('Open and review source files') }}</span>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>
                            </div>

                            @if (!empty($regulatoryCompliance['pdf_certificates']))
                                <div class="space-y-3">
                                    @foreach ($regulatoryCompliance['pdf_certificates'] as $pdf)
                                        <a href="{{ asset('assets/pdf/' . $pdf['file']) }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="group flex items-center justify-between p-4 rounded-2xl bg-white/[0.02] border border-white/[0.06] hover:border-amber-400/40 hover:bg-amber-500/5 transition-all focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                                            <div class="flex items-center gap-3.5">
                                                <div class="w-11 h-11 rounded-xl bg-white/[0.03] border border-white/[0.08] flex items-center justify-center text-slate-400 group-hover:text-emerald-400 group-hover:bg-emerald-500/10 transition-all shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-bold text-white group-hover:text-emerald-300 transition-colors">{{ __($pdf['name']) }}</div>
                                                    <span class="text-[9px] font-mono text-slate-500 uppercase tracking-wider block mt-0.5">{{ __('PDF DOCUMENT · OPENS IN NEW TAB') }}</span>
                                                </div>
                                            </div>
                                            <div class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center bg-white/5 group-hover:bg-emerald-400 group-hover:border-emerald-400 group-hover:text-[#0b0e11] text-slate-300 transition-all shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                                </svg>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="p-6 rounded-2xl bg-white/[0.02] border border-white/[0.06] text-center text-xs text-slate-500 font-mono">
                                    {{ __('No public PDF documents are currently listed.') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    @endif

    {{-- ==================================================================================== --}}
    {{-- SECTION: LEADERSHIP TEAM --}}
    {{-- ==================================================================================== --}}
    @if ($management_team && $management_team->count() > 0)
    <section id="team" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('team')])>
        {{-- Background Ambient Orbs --}}
        <div class="absolute top-1/3 left-1/4 w-[500px] h-[500px] bg-amber-500/10 rounded-full blur-[160px] pointer-events-none select-none -z-10 animate-pulse" style="animation-duration: 9s;"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-8 mb-16">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                        {{ __('EXECUTIVE TEAM') }}
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight">
                        {{ $cmsTeam['heading'] ?? __('Meet the People Behind the Platform.') }}
                    </h2>
                </div>
                <p class="text-slate-400 text-sm sm:text-base max-w-md lg:text-right leading-relaxed">
                    {{ $cmsTeam['description'] ?? __('Learn about the leadership profiles published by the platform team.') }}
                </p>
            </div>

            {{-- Leadership Bento Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($management_team as $member)
                    <div class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-amber-400/50 transition-all duration-500 shadow-[0_20px_60px_rgba(0,0,0,0.8)] relative overflow-hidden flex flex-col justify-between">
                        <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-6 sm:p-8 flex flex-col justify-between h-full">
                            <div>
                                <div class="relative h-64 w-full overflow-hidden rounded-2xl mb-6 border border-white/[0.08] bg-white/[0.02]">
                                    @if (!empty($member->image))
                                    <img src="{{ asset('assets/images/team/' . $member->image) }}" 
                                         alt="{{ $member->name }}" 
                                         loading="lazy" 
                                         onerror="this.src='{{ asset('assets/images/bots/bot-1.png') }}'"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                    @else
                                    <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-amber-500/10 to-white/[0.02] text-4xl font-black text-amber-400" aria-hidden="true">
                                        {{ strtoupper(substr($member->name, 0, 2)) }}
                                    </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#151a21] via-transparent to-transparent opacity-80"></div>
                                    <div class="absolute bottom-3 left-3">
                                        <span class="px-3 py-1 rounded-full bg-[#f7a600]/10 border border-[#f7a600]/20 text-[#f7a600] text-[10px] font-mono font-bold uppercase tracking-wider">
                                            {{ __($member->designation ?? $member->role) }}
                                        </span>
                                    </div>
                                </div>

                                <h3 class="text-2xl font-bold text-white group-hover:text-amber-300 transition-colors mb-2">{{ __($member->name) }}</h3>
                                <p class="text-xs text-slate-400 leading-relaxed font-body line-clamp-3">
                                    {{ __($member->description, ['site_name' => getSetting('name')]) }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-white/[0.08] flex items-center justify-between font-mono text-[10px] text-slate-500">
                                <span>{{ __('LEADERSHIP PROFILE') }}</span>
                                <span class="text-amber-400 font-bold">{{ __('PUBLISHED') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ==================================================================================== --}}
    {{-- SECTION: USER REVIEWS CAROUSEL --}}
    {{-- ==================================================================================== --}}
    @if ($reviews && $reviews->count() > 0)
    <section id="reviews" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('reviews')])
             x-data="{ 
                activeSlide: 0, 
                totalSlides: {{ $reviews->count() }},
                next() { this.activeSlide = (this.activeSlide + 1) % this.totalSlides; },
                prev() { this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides; }
             }">
        {{-- Ambient Blobs --}}
        <div class="absolute top-1/2 left-0 -translate-y-1/2 w-[550px] h-[550px] bg-amber-500/10 rounded-full blur-[160px] pointer-events-none select-none -z-10"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-6 mb-12 sm:mb-16">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                        {{ __('USER REVIEWS') }}
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight">
                        {{ $cmsReviews['heading'] ?? __('What Members Have Shared.') }}
                    </h2>
                </div>

                {{-- Carousel Controls (Prev/Next Buttons) --}}
                <div class="flex items-center gap-3">
                    <button type="button" @click="prev()" aria-label="{{ __('Previous review') }}"
                            class="w-12 h-12 rounded-full bg-white/[0.03] border border-white/[0.1] hover:border-amber-400/50 hover:bg-amber-500/10 flex items-center justify-center text-white transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" @click="next()" aria-label="{{ __('Next review') }}"
                            class="w-12 h-12 rounded-full bg-white/[0.03] border border-white/[0.1] hover:border-amber-400/50 hover:bg-amber-500/10 flex items-center justify-center text-white transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            {{-- Reviews Slide Track --}}
            <div class="relative overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($reviews as $index => $review)
                        <div x-show="activeSlide === {{ $index }} || (window.innerWidth >= 768 && activeSlide === ({{ $index }} - 1 + {{ $reviews->count() }}) % {{ $reviews->count() }}) || (window.innerWidth >= 1024 && activeSlide === ({{ $index }} - 2 + {{ $reviews->count() }}) % {{ $reviews->count() }})"
                             x-transition:enter="transition ease-out duration-500 transform"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="p-2.5 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl group hover:border-amber-400/40 transition-all duration-300 flex flex-col justify-between h-full">
                            <div class="rounded-[2rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-6 sm:p-8 flex flex-col justify-between h-full">
                                <div>
                                    <div class="flex items-center gap-1 text-amber-400 text-xs mb-4">
                                        <span aria-hidden="true">★★★★★</span><span class="sr-only">{{ __('Five-star review') }}</span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-body mb-6">
                                        “{{ $review->review }}”
                                    </p>
                                </div>
                                <div class="flex items-center gap-3 pt-4 border-t border-white/[0.08]">
                                    @if(!empty($review->image))
                                        <img src="{{ asset('assets/images/team/' . $review->image) }}" alt="{{ $review->name }}" class="w-10 h-10 rounded-full object-cover border border-amber-500/20">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono font-bold flex items-center justify-center text-xs">
                                            {{ strtoupper(substr($review->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="text-xs font-bold text-white">{{ $review->name }}</h4>
                                        <span class="text-[10px] font-mono text-slate-500">{{ $review->designation ?? __('Platform member') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pagination Dot Indicators --}}
            <div class="flex items-center justify-center gap-2 mt-8">
                @foreach ($reviews as $index => $review)
                    <button type="button" @click="activeSlide = {{ $index }}" aria-label="{{ __('Show review') }} {{ $index + 1 }}" :aria-current="activeSlide === {{ $index }} ? 'true' : 'false'"
                            :class="activeSlide === {{ $index }} ? 'w-8 bg-[#f7a600]' : 'w-2 bg-white/20 hover:bg-white/40'"
                            class="h-2 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ==================================================================================== --}}
    {{-- SECTION: INTERACTIVE FAQ ACCORDION --}}
    {{-- ==================================================================================== --}}
    @if ($faqs && $faqs->count() > 0)
    <section id="faq" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('faq')]) x-data="{ activeFaq: null }">
        {{-- Background Glow Blobs --}}
        <div class="absolute top-1/2 right-10 -translate-y-1/2 w-[550px] h-[550px] bg-orange-600/10 rounded-full blur-[160px] pointer-events-none select-none -z-10"></div>

        <div class="container mx-auto px-4 relative z-10 max-w-5xl">
            <div class="text-center max-w-3xl mx-auto mb-16 sm:mb-20">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                    {{ __('FREQUENTLY ASKED QUESTIONS') }}
                </div>
                <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight mb-4">
                    {{ $cmsFaq['heading'] ?? __('Frequently Asked Questions.') }}
                </h2>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                    {{ $cmsFaq['description'] ?? __('Everything you need to know about our trading bots, deposits, withdrawals, and account security.') }}
                </p>
            </div>

            {{-- FAQ Double-Bezel Accordion Stack --}}
            <div class="space-y-4">
                @foreach ($faqs as $index => $faq)
                    <div class="p-2 rounded-[2rem] bg-white/[0.02] border border-white/[0.08] hover:border-amber-400/30 transition-all duration-300 backdrop-blur-2xl">
                        <div class="rounded-[1.5rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] overflow-hidden">
                            <button type="button" @click="activeFaq = (activeFaq === {{ $index }} ? null : {{ $index }})"
                                    :aria-expanded="activeFaq === {{ $index }} ? 'true' : 'false'"
                                    aria-controls="faq-answer-{{ $index }}"
                                    id="faq-question-{{ $index }}"
                                    class="w-full p-5 sm:p-6 text-left flex items-center justify-between gap-4 font-bold text-white text-sm sm:text-lg focus:outline-none focus:ring-2 focus:ring-inset focus:ring-amber-400/50 group">
                                <span class="group-hover:text-amber-300 transition-colors flex items-center gap-3">
                                    <span class="text-amber-400/50 font-mono text-xs">0{{ $index + 1 }}.</span>
                                    {{ $faq->parsed_question }}
                                </span>
                                <span class="w-8 h-8 rounded-full bg-white/[0.03] border border-white/[0.1] flex items-center justify-center text-slate-400 group-hover:text-amber-400 group-hover:border-amber-400/30 transition-all shrink-0">
                                    <svg class="w-4 h-4 transform transition-transform duration-300" :class="activeFaq === {{ $index }} ? 'rotate-180 text-amber-400' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </button>

                            <div id="faq-answer-{{ $index }}" role="region" aria-labelledby="faq-question-{{ $index }}" x-show="activeFaq === {{ $index }}" x-collapse
                                 class="px-6 pb-6 pt-2 text-xs sm:text-sm text-slate-400 leading-relaxed font-body border-t border-white/[0.04]">
                                {{ $faq->parsed_answer }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ==================================================================================== --}}
    {{-- SECTION 9: FINAL CONVERSION CTA DECK --}}
    {{-- ==================================================================================== --}}
    <section id="cta" @class(['py-24 sm:py-36 relative overflow-hidden bg-[#0b0e11] isolate border-t border-white/[0.06]', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('final_cta')])>
        {{-- Ambient Blobs --}}
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[400px] bg-gradient-to-r from-amber-500/10 via-orange-500/10 to-orange-500/10 rounded-full blur-[180px] pointer-events-none select-none -z-10"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto p-3 rounded-[3rem] bg-white/[0.02] border border-white/[0.1] backdrop-blur-2xl shadow-[0_30px_90px_rgba(0,0,0,0.9)] relative overflow-hidden">
                <div class="rounded-[2.5rem] bg-[#151a21]/95 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)] p-8 sm:p-12 lg:p-16 text-center relative overflow-hidden">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-mono font-bold uppercase tracking-[0.25em] mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                        {{ auth()->check() ? __('CONTINUE EXPLORING') : __('GET STARTED') }}
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight mb-6">
                        {{ $cmsFinalCta['heading'] ?? (auth()->check() ? __('Review Your Trading Options') : __('Explore Automated Trading')) }}
                    </h2>
                    <p class="text-slate-400 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed mb-8 sm:mb-10">
                        {{ $cmsFinalCta['body'] ?? __('Compare available strategies, review their configured parameters, and choose whether they fit your goals and risk tolerance.') }}
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}" class="w-full sm:w-auto pl-8 pr-2.5 py-2.5 rounded-full bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-4 shadow-[0_0_35px_rgba(247,166,0,0.3)] hover:shadow-[0_0_45px_rgba(247,166,0,0.5)] group focus:outline-none focus:ring-2 focus:ring-amber-300/60">
                            <span>{{ auth()->check() ? __('View Trading Bots') : __('Create Account') }}</span>
                            <span class="w-10 h-10 rounded-full bg-[#0b0e11]/20 flex items-center justify-center group-hover:translate-x-1 group-hover:-translate-y-[1px] transition-transform">
                                <svg class="w-4 h-4 text-[#0b0e11]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </span>
                        </a>
                        <a href="{{ route('trading-bots') }}" class="w-full sm:w-auto px-8 py-4 rounded-full bg-white/[0.03] hover:bg-white/[0.08] border border-white/[0.1] text-white font-black text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                            <span>{{ __('Explore Strategies') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>
@endsection

@push('css')
        <style>
            /* Moon Arc Curved Laser Tracer Animation */
            .moon-arc-laser-path {
                stroke-dasharray: 260 1400;
                stroke-dashoffset: 1660;
                animation: moonArcLaserFlow 4s ease-in-out infinite;
            }
            @keyframes moonArcLaserFlow {
                0% { stroke-dashoffset: 1660; opacity: 0; }
                15% { opacity: 1; }
                85% { opacity: 1; }
                100% { stroke-dashoffset: -200; opacity: 0; }
            }

            /* Data Pipeline Circuit Laser Animations */
            .circuit-laser-beam-1 {
                stroke-dasharray: 120 700;
                stroke-dashoffset: 820;
                animation: circuitFlow1 3.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            }
            @keyframes circuitFlow1 {
                0% { stroke-dashoffset: 820; opacity: 0; }
                20% { opacity: 1; }
                80% { opacity: 1; }
                100% { stroke-dashoffset: -100; opacity: 0; }
            }

            .circuit-laser-beam-2 {
                stroke-dasharray: 120 700;
                stroke-dashoffset: 820;
                animation: circuitFlow2 4s cubic-bezier(0.4, 0, 0.2, 1) infinite 1.2s;
            }
            @keyframes circuitFlow2 {
                0% { stroke-dashoffset: 820; opacity: 0; }
                20% { opacity: 1; }
                80% { opacity: 1; }
                100% { stroke-dashoffset: -100; opacity: 0; }
            }

            /* Concept 2: Quantum Core Fusion Pulse Animation */
            .fusion-core-pulse {
                animation: fusionCorePulse 4s ease-in-out infinite;
            }
            @keyframes fusionCorePulse {
                0%, 100% { opacity: 0.4; transform: scale(1); }
                50% { opacity: 0.8; transform: scale(1.06); }
            }

            /* Upward book-page stack. Tall sections remain fully readable before pinning. */
            @media (min-width: 768px) and (prefers-reduced-motion: no-preference) {
                .home-page-stack > section:nth-of-type(n + 3) {
                    position: sticky;
                    top: min(0px, calc(100dvh - var(--stack-page-height, 100dvh)));
                    background-color: var(--canvas-primary);
                    transform: translateZ(0);
                    will-change: transform;
                }

                .home-page-stack > section:nth-of-type(n + 3) {
                    border-radius: var(--radius-2xl) var(--radius-2xl) 0 0;
                    box-shadow: 0 -16px 42px rgba(0, 0, 0, .28);
                }

                [data-theme='light'] .home-page-stack > section:nth-of-type(n + 3) {
                    box-shadow: 0 -14px 36px rgba(15, 23, 42, .10);
                }
            }

            @media (max-width: 767px), (prefers-reduced-motion: reduce) {
                .home-page-stack > section {
                    position: relative;
                    top: auto;
                    z-index: auto !important;
                    transform: none;
                }
            }
        </style>
@endpush

@push('scripts')
    <script>
        (() => {
            const stack = document.getElementById('home-page-stack');
            if (!stack) return;

            const pages = Array.from(stack.children)
                .filter((element) => element.tagName === 'SECTION')
                .slice(2);
            let frame = null;

            const measurePages = () => {
                frame = null;
                let layer = 10;

                pages.forEach((page) => {
                    if (getComputedStyle(page).display === 'none') return;
                    page.style.setProperty('--stack-page-height', `${Math.ceil(page.getBoundingClientRect().height)}px`);
                    page.style.zIndex = String(layer++);
                });
            };

            const scheduleMeasure = () => {
                if (frame !== null) cancelAnimationFrame(frame);
                frame = requestAnimationFrame(measurePages);
            };

            const observer = 'ResizeObserver' in window ? new ResizeObserver(scheduleMeasure) : null;
            pages.forEach((page) => observer?.observe(page));
            window.addEventListener('resize', scheduleMeasure, { passive: true });
            window.addEventListener('load', scheduleMeasure, { once: true });
            scheduleMeasure();
        })();
    </script>
@endpush
