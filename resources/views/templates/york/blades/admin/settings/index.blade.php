@extends('templates.york.blades.admin.layouts.admin')

@section('content')
    <div class="space-y-8 mb-12 font-mono">
        
        {{-- ==================================================================================== --}}
        {{-- TOP HEADER --}}
        {{-- ==================================================================================== --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 pb-2 border-b border-white/[0.06]">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-bold uppercase tracking-[0.25em] mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                    {{ __('PLATFORM CONFIGURATION') }}
                </div>
                <h1 class="text-2xl md:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-white via-amber-100 to-amber-400/70 tracking-tight leading-tight">
                    {{ __('Settings Control Center') }}
                </h1>
                <p class="text-slate-400 text-[10px] md:text-xs mt-0.5 tracking-widest uppercase">
                    {{ __('Configure platform operations, security, financial rules, and public content') }}
                </p>
            </div>
        </div>

        {{-- ==================================================================================== --}}
        {{-- MAIN LAYOUT: SIDEBAR + CONTENT --}}
        {{-- ==================================================================================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            {{-- Left Navigation Deck --}}
            <div class="lg:col-span-4 xl:col-span-3">
                <div class="p-2 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.08] backdrop-blur-2xl">
                    <div class="rounded-[2rem] bg-[#151a21]/95 p-4 max-h-[calc(100vh-200px)] overflow-y-auto">
                        @include("templates.$template.blades.admin.settings.partials.sidebar")
                    </div>
                </div>
            </div>

            {{-- Right Content Chassis --}}
            <div class="lg:col-span-8 xl:col-span-9 space-y-6">
                @php
                    $settingsCategories = [
                        [
                            'title' => 'Platform & System',
                            'description' => 'Branding, email, server health, scheduled jobs, license, and audit history.',
                            'route' => 'admin.settings.core',
                            'links' => [
                                ['label' => 'General', 'route' => 'admin.settings.core'],
                                ['label' => 'System', 'route' => 'admin.settings.system'],
                                ['label' => 'Email', 'route' => 'admin.settings.email'],
                            ],
                            'tone' => 'amber',
                        ],
                        [
                            'title' => 'Financial Operations',
                            'description' => 'Trading limits, blockchain networks, tokens, bonuses, and certificates.',
                            'route' => 'admin.settings.financial',
                            'links' => [
                                ['label' => 'Limits', 'route' => 'admin.settings.financial'],
                                ['label' => 'Blockchains', 'route' => 'admin.settings.blockchain.index'],
                                ['label' => 'Bonuses', 'route' => 'admin.settings.bonus-system'],
                            ],
                            'tone' => 'emerald',
                        ],
                        [
                            'title' => 'Security & Access',
                            'description' => 'Authentication, two-factor security, social login, modules, and utilities.',
                            'route' => 'admin.settings.security',
                            'links' => [
                                ['label' => 'Security', 'route' => 'admin.settings.security'],
                                ['label' => 'Login Methods', 'route' => 'admin.settings.login-method'],
                                ['label' => 'Modules', 'route' => 'admin.settings.modules.index'],
                            ],
                            'tone' => 'sky',
                        ],
                        [
                            'title' => 'Content & Growth',
                            'description' => 'Navigation, search visibility, live chat, team, FAQs, and client reviews.',
                            'route' => 'admin.settings.menu',
                            'links' => [
                                ['label' => 'Homepage', 'route' => 'admin.cms.homepage.edit'],
                                ['label' => 'Menus', 'route' => 'admin.settings.menu'],
                                ['label' => 'Media', 'route' => 'admin.cms.media.index'],
                                ['label' => 'SEO', 'route' => 'admin.settings.seo'],
                                ['label' => 'FAQs', 'route' => 'admin.settings.faq.index'],
                            ],
                            'tone' => 'orange',
                        ],
                    ];
                    $categoryTones = [
                        'amber' => 'border-amber-500/20 bg-amber-500/[0.05] text-amber-400',
                        'emerald' => 'border-emerald-500/20 bg-emerald-500/[0.05] text-emerald-400',
                        'sky' => 'border-sky-500/20 bg-sky-500/[0.05] text-sky-400',
                        'orange' => 'border-orange-500/20 bg-orange-500/[0.05] text-orange-400',
                    ];
                @endphp
                <section aria-labelledby="settings-categories-heading">
                    <div class="mb-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-amber-400">{{ __('Configuration directory') }}</p>
                        <h2 id="settings-categories-heading" class="mt-1 text-xl font-bold text-white">{{ __('Choose a settings area') }}</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($settingsCategories as $category)
                            <article class="rounded-2xl border p-5 {{ $categoryTones[$category['tone']] }}">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-sm font-black uppercase tracking-wider text-white">{{ __($category['title']) }}</h3>
                                        <p class="mt-2 text-[11px] leading-relaxed text-slate-400">{{ __($category['description']) }}</p>
                                    </div>
                                    <a href="{{ route($category['route']) }}" class="w-9 h-9 shrink-0 rounded-xl border border-current/20 bg-black/10 flex items-center justify-center hover:bg-white/10 transition-colors" aria-label="{{ __('Open :area', ['area' => __($category['title'])]) }}">→</a>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2 border-t border-white/[0.06] pt-4">
                                    @foreach($category['links'] as $link)
                                        <a href="{{ route($link['route']) }}" class="rounded-lg border border-white/[0.08] bg-black/10 px-2.5 py-1.5 text-[9px] font-bold uppercase tracking-wider text-slate-300 hover:border-current hover:text-white transition-colors">{{ __($link['label']) }}</a>
                                    @endforeach
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <div class="p-2 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.08] backdrop-blur-2xl">
                    <div class="rounded-[2rem] bg-[#151a21]/95 p-6 sm:p-10 space-y-8 text-xs">
                        <div class="pb-4 border-b border-white/[0.06]">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-rose-400">{{ __('Legal & compliance') }}</p>
                            <h2 class="mt-1 text-lg font-bold text-white">{{ __('Operator disclosures and responsibilities') }}</h2>
                        </div>
                        
                        {{-- SECTION 1: ARCHITECTURE DEMONSTRATION --}}
                        <div class="space-y-4">
                            <div class="pb-3 border-b border-white/[0.06] flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center justify-center font-bold">
                                    01
                                </div>
                                <h3 class="text-sm font-black text-white uppercase tracking-wider">{{ __('Software Demonstration Notice') }}</h3>
                            </div>
                            <p class="text-slate-400 leading-relaxed">
                                {{ __('This software is developed as a financial infrastructure and automated trading engine platform. It illustrates the capabilities, design, and workflows of a modern bot trading system.') }}
                            </p>
                        </div>

                        {{-- SECTION 2: INDEMNIFICATION & LIABILITY --}}
                        <div class="space-y-4 pt-6 border-t border-white/[0.06]">
                            <div class="pb-3 border-b border-white/[0.06] flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-rose-500/10 text-rose-400 border border-rose-500/20 flex items-center justify-center font-bold">
                                    02
                                </div>
                                <h3 class="text-sm font-black text-rose-400 uppercase tracking-wider">{{ __('Indemnification & Liability Notice') }}</h3>
                            </div>

                            <div class="p-5 rounded-2xl bg-rose-500/[0.03] border border-rose-500/20 space-y-3">
                                <p class="text-white font-bold uppercase tracking-wide leading-relaxed text-[11px]">
                                    {{ __('The platform creators and developers are not liable for any financial losses, damages, or regulatory penalties resulting from how the platform is operated or deployed.') }}
                                </p>
                                <p class="text-slate-400 leading-relaxed text-[10px]">
                                    {{ __('The platform operator assumes full responsibility for ensuring compliance with all local and international laws and regulations governing financial services and trading operations.') }}
                                </p>
                            </div>
                        </div>

                        {{-- SECTION 3: OPERATOR RESPONSIBILITY PILLARS --}}
                        <div class="space-y-4 pt-6 border-t border-white/[0.06]">
                            <div class="pb-3 border-b border-white/[0.06] flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center justify-center font-bold">
                                    03
                                </div>
                                <h3 class="text-sm font-black text-white uppercase tracking-wider">{{ __('Operator Responsibilities') }}</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-4 rounded-2xl bg-white/[0.015] border border-white/[0.04] flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <div>
                                        <span class="text-white font-bold block">{{ __('Regulatory Compliance') }}</span>
                                        <span class="text-[9px] text-slate-500">{{ __('Obtain required licensing and provide clear user terms') }}</span>
                                    </div>
                                </div>

                                <div class="p-4 rounded-2xl bg-white/[0.015] border border-white/[0.04] flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <div>
                                        <span class="text-white font-bold block">{{ __('Financial Solvency') }}</span>
                                        <span class="text-[9px] text-slate-500">{{ __('Maintain adequate reserve balances and wallet security') }}</span>
                                    </div>
                                </div>

                                <div class="p-4 rounded-2xl bg-white/[0.015] border border-white/[0.04] flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <div>
                                        <span class="text-white font-bold block">{{ __('Account Security') }}</span>
                                        <span class="text-[9px] text-slate-500">{{ __('Implement strong admin access controls and two-factor security') }}</span>
                                    </div>
                                </div>

                                <div class="p-4 rounded-2xl bg-white/[0.015] border border-white/[0.04] flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <div>
                                        <span class="text-white font-bold block">{{ __('Third-Party Services') }}</span>
                                        <span class="text-[9px] text-slate-500">{{ __('Manage API connections, market data, and payment providers') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
