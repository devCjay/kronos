@extends('templates.york.blades.layouts.front')

@section('title', $page_title . ' - ' . getSetting('name'))
@section('page_title', $page_title)

@php
    $cmsSections = isset($cmsPage) && $cmsPage ? $cmsPage->enabledSections->keyBy('section_key') : collect();
    $cmsHero = $cmsSections->get('hero')?->content ?? [];
    $cmsStory = $cmsSections->get('story')?->content ?? [];
    $cmsTeam = $cmsSections->get('team')?->content ?? [];
    $cmsFinalCta = $cmsSections->get('final_cta')?->content ?? [];
@endphp

@section('content')
    <style>
        @media (prefers-reduced-motion: reduce) {
            .animate-pulse { animation: none !important; }
        }
    </style>
    <div class="relative bg-[#0b0e11] pt-28 pb-20 sm:pt-36 sm:pb-28 overflow-hidden isolate">
        @include('templates.york.blades.pages.partials.cms-hero-media', ['hero' => $cmsHero])
        
        {{-- Ambient Background Glows --}}
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-amber-500/10 rounded-full blur-[150px] -z-10 pointer-events-none animate-pulse" style="animation-duration: 9s;"></div>
        <div class="absolute bottom-1/3 left-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[140px] -z-10 pointer-events-none"></div>
        <div class="fixed inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:32px_32px] opacity-[0.03] pointer-events-none -z-20"></div>

        <div class="max-w-7xl mx-auto px-4 lg:px-8 relative z-10">
            
            {{-- Header Badge & Hero Narrative --}}
            <div class="max-w-3xl mx-auto text-center mb-20 sm:mb-28">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-6 shadow-[0_0_20px_rgba(247,166,0,0.15)]">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    {{ $cmsHero['eyebrow'] ?? __('ABOUT :site_name', ['site_name' => strtoupper(getSetting('name'))]) }}
                </div>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-[1.08] mb-6">
                    {{ $cmsHero['title'] ?? __('Making Automated Crypto Trading Accessible to Everyone.') }}
                </h1>
                <p class="text-base sm:text-xl text-slate-400 font-body leading-relaxed max-w-2xl mx-auto">
                    {{ $cmsHero['description'] ?? __(':site_name provides a clear interface for exploring automated trading strategies, reviewing configured parameters, and managing account activity.', ['site_name' => getSetting('name')]) }}
                </p>
            </div>

            {{-- Mission & Vision 2-Column Split --}}
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center mb-28">
                
                {{-- Left Pane (7 Cols) --}}
                <div class="lg:col-span-7 rounded-3xl bg-[#151a21]/95 border border-white/[0.1] backdrop-blur-2xl p-8 sm:p-12 shadow-2xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full blur-2xl pointer-events-none"></div>

                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        <span class="text-xs font-mono font-bold text-amber-400 uppercase tracking-wider">{{ __('OUR MISSION') }}</span>
                    </div>

                    <h2 class="text-2xl sm:text-4xl font-black text-white leading-tight mb-6">
                        {{ $cmsStory['heading'] ?? __('Empowering Every Trader with Smart Tools.') }}
                    </h2>
                    <div class="space-y-4 text-slate-400 text-sm font-body leading-relaxed">
                        <p>
                            {{ $cmsStory['body'] ?? __('Built to break down the barrier between complex trading tools and everyday investors, :site_name makes automated AI trading bots accessible to all.', ['site_name' => getSetting('name')]) }}
                        </p>
                        <p>
                            {{ __('The platform brings strategy discovery, account funding records, plan monitoring, and withdrawal requests into one consistent experience.') }}
                        </p>
                    </div>
                </div>

                {{-- Right 4 Pillars Grid (5 Cols) --}}
                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    
                    <div class="p-6 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-400/40 transition-all shadow-xl">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 mb-4 shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h4 class="text-white font-bold text-sm mb-1">{{ __('Account Controls') }}</h4>
                        <p class="text-slate-400 text-xs leading-relaxed font-body">{{ __('Manage profile security and review account activity from your dashboard.') }}</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] hover:border-orange-500/40 transition-all shadow-xl">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center text-orange-400 mb-4 shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <h4 class="text-white font-bold text-sm mb-1">{{ __('Clear Information') }}</h4>
                        <p class="text-slate-400 text-xs leading-relaxed font-body">{{ __('Compare published strategy ranges, durations, markets, and minimum amounts.') }}</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] hover:border-emerald-500/40 transition-all shadow-xl">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 mb-4 shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h4 class="text-white font-bold text-sm mb-1">{{ __('Rule-Based Strategies') }}</h4>
                        <p class="text-slate-400 text-xs leading-relaxed font-body">{{ __('Published bots follow their configured strategy parameters and plan terms.') }}</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-500/40 transition-all shadow-xl">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-[#f7a600] mb-4 shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <h4 class="text-white font-bold text-sm mb-1">{{ __('Market Coverage') }}</h4>
                        <p class="text-slate-400 text-xs leading-relaxed font-body">{{ __('Explore the markets and venues represented by currently published strategies.') }}</p>
                    </div>

                </div>
            </div>

            {{-- Platform principles --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-28">
                
                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] flex flex-col justify-between relative overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-28 h-28 bg-amber-500/10 blur-2xl rounded-full pointer-events-none"></div>
                    <div>
                        <span class="text-amber-400 font-mono font-bold uppercase tracking-widest text-[10px] block mb-3">{{ __('DISCOVER') }}</span>
                        <div class="text-2xl sm:text-3xl font-black text-white mb-3">{{ __('Compare strategies clearly') }}</div>
                        <p class="text-slate-400 text-xs leading-relaxed font-body">{{ __('Search and filter published bots by category, market, configured range, and minimum amount.') }}</p>
                    </div>
                </div>

                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-amber-500/30 flex flex-col justify-between relative overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-28 h-28 bg-emerald-500/10 blur-2xl rounded-full pointer-events-none"></div>
                    <div>
                        <span class="text-amber-400 font-mono font-bold uppercase tracking-widest text-[10px] block mb-3">{{ __('REVIEW') }}</span>
                        <div class="text-2xl sm:text-3xl font-black text-white mb-3">{{ __('Understand the parameters') }}</div>
                        <p class="text-slate-400 text-xs leading-relaxed font-body">{{ __('Review plan duration, allocation limits, traded pairs, and risk information before deciding.') }}</p>
                    </div>
                </div>

                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] flex flex-col justify-between relative overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-28 h-28 bg-amber-500/10 blur-2xl rounded-full pointer-events-none"></div>
                    <div>
                        <span class="text-[#f7a600] font-mono font-bold uppercase tracking-widest text-[10px] block mb-3">{{ __('MONITOR') }}</span>
                        <div class="text-2xl sm:text-3xl font-black text-white mb-3">{{ __('Track account activity') }}</div>
                        <p class="text-slate-400 text-xs leading-relaxed font-body">{{ __('Use your dashboard to follow plan status and review deposit and withdrawal records.') }}</p>
                    </div>
                </div>

            </div>

            {{-- Leadership Team Section --}}
            <div id="team" @class(['mb-28', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('team')])>
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-4 shadow-[0_0_20px_rgba(247,166,0,0.15)]">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        {{ __('LEADERSHIP TEAM') }}
                    </div>
                    <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4">
                        {{ $cmsTeam['heading'] ?? __('Meet Our Published Leadership Team') }}
                    </h2>
                    <p class="text-slate-400 text-sm sm:text-base max-w-xl mx-auto font-body">
                        {{ $cmsTeam['description'] ?? __('Learn about the people and roles currently published by the platform.') }}
                    </p>
                </div>

                @if (!empty($management_team) && $management_team->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($management_team as $member)
                            @php
                                $imgName = $member->image ?? 'ceo.png';
                                $imgPath = 'assets/images/team/' . $imgName;
                            @endphp
                            <div class="rounded-3xl bg-[#151a21]/95 border border-white/[0.08] hover:border-amber-400/40 p-5 sm:p-6 backdrop-blur-2xl transition-all duration-500 shadow-2xl group flex flex-col justify-between overflow-hidden">
                                <div>
                                    <div class="relative h-60 w-full overflow-hidden rounded-2xl mb-5 border border-white/[0.08] bg-black/40">
                                        @if (file_exists(public_path($imgPath)))
                                            <img src="{{ asset($imgPath) }}" 
                                                 alt="{{ $member->name }}" 
                                                 loading="lazy" 
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-amber-500/10 text-amber-400 font-mono font-black text-2xl">
                                                {{ strtoupper(substr($member->name ?? 'TM', 0, 2)) }}
                                            </div>
                                        @endif
                                        <div class="absolute inset-0 bg-gradient-to-t from-[#151a21] via-transparent to-transparent opacity-75"></div>
                                        <div class="absolute bottom-3 left-3">
                                            <span class="px-2.5 py-1 rounded-md bg-amber-500/15 border border-amber-500/25 text-amber-300 text-[10px] font-mono font-bold uppercase tracking-wider">
                                                {{ __($member->designation ?? $member->role ?? 'Leadership') }}
                                            </span>
                                        </div>
                                    </div>

                                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-amber-300 transition-colors">{{ $member->name }}</h3>
                                    @if (!empty($member->description))
                                        <p class="text-xs text-slate-400 leading-relaxed font-body line-clamp-3">
                                            {{ __($member->description, ['site_name' => getSetting('name')]) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-white/[0.08] bg-[#151a21]/80 px-6 py-12 text-center shadow-2xl">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl border border-amber-500/20 bg-amber-500/10 text-amber-400" aria-hidden="true">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a4 4 0 00-5-4M9 20H2v-2a4 4 0 014-4h3m6-4a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <h3 class="mt-5 text-xl font-black text-white">{{ __('Leadership profiles are being prepared') }}</h3>
                        <p class="mx-auto mt-2 max-w-lg text-sm leading-relaxed text-slate-400">{{ __('Published leadership profiles will appear here when they are available.') }}</p>
                    </div>
                @endif
            </div>

            {{-- Final CTA Section --}}
            <div @class(['relative rounded-3xl bg-[#151a21]/95 border border-amber-500/30 p-10 sm:p-16 text-center overflow-hidden shadow-2xl', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('final_cta')])>
                <div class="absolute top-0 right-0 w-64 h-64 bg-amber-500/10 blur-3xl rounded-full pointer-events-none"></div>

                <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-6">
                    {{ $cmsFinalCta['heading'] ?? (auth()->check() ? __('Continue Exploring Strategies') : __('Explore Automated Trading')) }}
                </h2>
                <p class="text-slate-400 text-sm max-w-xl mx-auto mb-8 font-body">
                    {{ $cmsFinalCta['body'] ?? __('Compare published strategies and review their parameters, duration, and risks before making a decision.') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}"
                        class="w-full sm:w-auto py-4 px-8 bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black uppercase text-xs tracking-widest rounded-2xl shadow-[0_0_30px_rgba(247,166,0,0.3)] transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-300/60">
                        {{ $cmsFinalCta['primary_cta_label'] ?? (auth()->check() ? __('View Trading Bots') : __('Create Account')) }}
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
