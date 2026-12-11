@extends('templates.' . config('site.template') . '.blades.layouts.front')

@section('title', $page_title . ' - ' . getSetting('name'))
@section('page_title', $page_title)

@section('content')
    @include('templates.york.blades.pages.partials.legal_styles')
    <div class="legal-page relative bg-[#0b0e11] pt-28 pb-20 sm:pt-36 sm:pb-28 overflow-hidden isolate">
        
        {{-- Ambient Glow --}}
        <div class="legal-decoration absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_50%_0%,rgba(239,68,68,0.08),transparent_70%)] pointer-events-none -z-10"></div>
        <div class="legal-decoration fixed inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:32px_32px] opacity-[0.03] pointer-events-none -z-20"></div>

        <div class="max-w-7xl mx-auto px-4 lg:px-8 relative z-10">
            
            {{-- Header Hero --}}
            <div class="max-w-4xl mx-auto text-center mb-16 sm:mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-6 shadow-[0_0_20px_rgba(239,68,68,0.15)]">
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                    {{ __('RISK DISCLOSURE') }}
                </div>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-[1.08] mb-6">
                    {{ __('Risk & Investment') }} <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 via-white to-[#f7a600]">
                        {{ __('Disclosure.') }}
                    </span>
                </h1>
                <p class="text-base sm:text-xl text-slate-400 font-body leading-relaxed max-w-2xl mx-auto">
                    {{ __('Trading cryptocurrencies involves risk. Please make sure you understand the risks involved before using automated trading bots on :site_name.', ['site_name' => getSetting('name')]) }}
                </p>
            </div>

            <nav class="legal-toc max-w-4xl mx-auto mb-8 rounded-2xl border border-white/[0.08] bg-[#151a21]/80 p-4 sm:p-5" aria-label="{{ __('Risk disclosure contents') }}">
                <div class="flex flex-wrap gap-2 text-xs font-mono">
                    <a href="#risk-general" class="rounded-lg border border-white/[0.08] px-3 py-2 text-slate-300 hover:border-red-400/40 hover:text-red-300">{{ __('General Trading Risk') }}</a>
                    <a href="#risk-liquidity" class="rounded-lg border border-white/[0.08] px-3 py-2 text-slate-300 hover:border-red-400/40 hover:text-red-300">{{ __('Liquidity & Volatility') }}</a>
                    <a href="#risk-advice" class="rounded-lg border border-white/[0.08] px-3 py-2 text-slate-300 hover:border-red-400/40 hover:text-red-300">{{ __('Not Financial Advice') }}</a>
                </div>
            </nav>

            {{-- 3 Category Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-20">
                
                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-red-500/40 backdrop-blur-2xl transition-all shadow-2xl group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-red-500/10 border border-red-500/20 flex items-center justify-center text-red-400 mb-6 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ __('Market Volatility Risk') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed font-body">
                            {{ __('Cryptocurrency prices can rise and fall quickly. Only trade with money you can afford to lose.') }}
                        </p>
                    </div>
                </div>

                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-500/40 backdrop-blur-2xl transition-all shadow-2xl group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-[#f7a600] mb-6 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ __('Execution & Slippage') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed font-body">
                            {{ __('During periods of rapid market movement, the final price of an order may differ slightly from the expected price.') }}
                        </p>
                    </div>
                </div>

                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-400/40 backdrop-blur-2xl transition-all shadow-2xl group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 mb-6 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ __('Regulatory & Regional Rules') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed font-body">
                            {{ __('Changes in local laws and exchange policies may affect supported trading pairs or feature availability.') }}
                        </p>
                    </div>
                </div>

            </div>

            {{-- Policy Prose Container --}}
            <article class="legal-document max-w-4xl mx-auto rounded-3xl bg-[#151a21]/95 border border-white/[0.1] backdrop-blur-2xl p-6 sm:p-14 shadow-2xl mb-20 space-y-12">
                
                <div class="space-y-4">
                    <h2 id="risk-general" class="legal-anchor text-xl sm:text-2xl font-black text-white font-mono uppercase tracking-wide flex items-start gap-3">
                        <span class="w-2 h-6 bg-red-500 rounded-full"></span>
                        {{ __('1. General Trading Risk') }}
                    </h2>
                    <p class="text-slate-300 text-sm font-body leading-relaxed pl-5">
                        {{ __('The value of cryptocurrencies can fluctuate significantly. Past performance of any bot or trader does not guarantee future results.') }}
                    </p>
                </div>

                <div class="space-y-4">
                    <h2 id="risk-liquidity" class="legal-anchor text-xl sm:text-2xl font-black text-white font-mono uppercase tracking-wide flex items-start gap-3">
                        <span class="w-2 h-6 bg-red-500 rounded-full"></span>
                        {{ __('2. Market Liquidity & Volatility') }}
                    </h2>
                    <p class="text-slate-300 text-sm font-body leading-relaxed pl-5">
                        {{ __('During times of high volatility, order books on external exchanges may experience delays or sudden price changes.') }}
                    </p>
                </div>

                <div class="space-y-4">
                    <h2 id="risk-advice" class="legal-anchor text-xl sm:text-2xl font-black text-white font-mono uppercase tracking-wide flex items-start gap-3">
                        <span class="w-2 h-6 bg-red-500 rounded-full"></span>
                        {{ __('3. Not Financial Advice') }}
                    </h2>
                    <div class="p-6 rounded-2xl bg-red-500/10 border border-red-500/20 text-slate-200 text-xs font-mono leading-relaxed italic">
                        {{ __(':site_name provides automated trading tools. Nothing on this website constitutes financial or investment advice. Always evaluate your own risk tolerance.', ['site_name' => getSetting('name')]) }}
                    </div>
                </div>

                <div class="pt-6 border-t border-white/[0.08] flex items-center justify-between text-xs font-mono">
                    <span class="text-slate-400">{{ __('DISCLOSURE STATUS: ACTIVE') }}</span>
                    <span class="text-red-400 font-bold">{{ __('TRADE RESPONSIBLY') }}</span>
                </div>

            </article>

            {{-- Final Call to Action --}}
            <div class="legal-cta relative rounded-3xl bg-[#151a21]/95 border border-amber-500/30 p-8 sm:p-16 text-center overflow-hidden shadow-2xl">
                <div class="absolute top-0 right-0 w-64 h-64 bg-amber-500/10 blur-3xl rounded-full pointer-events-none"></div>

                <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-6">
                    {{ __('Ready to Start Trading Smarter?') }}
                </h2>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('user.register') }}"
                        class="w-full sm:w-auto py-4 px-8 bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black uppercase text-xs tracking-widest rounded-2xl shadow-[0_0_30px_rgba(247,166,0,0.4)] transition-all cursor-pointer">
                        {{ __('Create Free Account') }}
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
