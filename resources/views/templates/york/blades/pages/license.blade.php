@extends('templates.' . config('site.template') . '.blades.layouts.front')

@section('title', $page_title . ' - ' . getSetting('name'))
@section('page_title', $page_title)

@php
    $cmsSections = isset($cmsPage) && $cmsPage ? $cmsPage->enabledSections->keyBy('section_key') : collect();
    $cmsHero = $cmsSections->get('hero')?->content ?? [];
    $cmsReferences = $cmsSections->get('references')?->content ?? [];
    $cmsDocuments = $cmsSections->get('documents')?->content ?? [];
    $cmsFinalCta = $cmsSections->get('final_cta')?->content ?? [];
@endphp

@section('content')
    <div class="relative bg-[#0b0e11] pt-28 pb-20 sm:pt-36 sm:pb-28 isolate overflow-hidden">
        @include('templates.york.blades.pages.partials.cms-hero-media', ['hero' => $cmsHero])
        
        {{-- Ambient Layered Glows --}}
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_50%_0%,rgba(247,166,0,0.08),transparent_70%)] pointer-events-none -z-10"></div>
        <div class="fixed inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:32px_32px] opacity-[0.03] pointer-events-none -z-20"></div>

        <div class="max-w-7xl mx-auto px-4 lg:px-8 relative z-10">
            
            {{-- Header Hero --}}
            <div class="max-w-4xl mx-auto text-center mb-16 sm:mb-24">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-6 shadow-[0_0_20px_rgba(247,166,0,0.15)]">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    {{ $cmsHero['eyebrow'] ?? __('COMPLIANCE INFORMATION') }}
                </div>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-[1.08] mb-6">
                    {{ $cmsHero['title'] ?? __('Regulatory References & Public Documents.') }}
                </h1>
                <p class="text-base sm:text-xl text-slate-400 font-body leading-relaxed max-w-2xl mx-auto">
                    {{ $cmsHero['description'] ?? __('Review the compliance references and public documents currently published by :site_name. Open each source document for its complete scope and current status.', ['site_name' => getSetting('name')]) }}
                </p>
            </div>

            {{-- 3 Governance Pillars --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-24">
                
                {{-- Pillar 1 --}}
                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-400/40 backdrop-blur-2xl transition-all shadow-2xl group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 mb-6 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ __('Review the References') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed font-body">
                            {{ __('Treat regulator names as published references and verify their meaning using the accompanying source material.') }}
                        </p>
                    </div>
                </div>

                {{-- Pillar 2 --}}
                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-emerald-500/40 backdrop-blur-2xl transition-all shadow-2xl group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 mb-6 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ __('Read the Documents') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed font-body">
                            {{ __('Open the available PDF files to review their issuer, date, jurisdiction, and applicable entity.') }}
                        </p>
                    </div>
                </div>

                {{-- Pillar 3 --}}
                <div class="p-8 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-500/40 backdrop-blur-2xl transition-all shadow-2xl group flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-[#f7a600] mb-6 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 01-6.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ __('Understand the Scope') }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed font-body">
                            {{ __('A registration, certificate, or reference may not cover every product, service, location, or customer.') }}
                        </p>
                    </div>
                </div>

            </div>

            {{-- Published regulatory references --}}
                <section class="mb-24" aria-labelledby="regulatory-references-title">
                    <div class="flex flex-col lg:flex-row gap-12 items-start">
                        <div class="lg:w-1/3">
                            <span class="text-amber-400 font-mono font-bold uppercase tracking-widest text-[10px] block mb-3">{{ __('PUBLISHED REFERENCES') }}</span>
                            <h2 id="regulatory-references-title" class="text-3xl sm:text-4xl font-black text-white leading-tight mb-4">
                                {{ $cmsReferences['heading'] ?? __('Regulatory Information') }}
                            </h2>
                            <p class="text-slate-400 text-sm leading-relaxed font-body">
                                {{ $cmsReferences['description'] ?? __('These names are supplied by the platform configuration. Review the source documents and independently confirm their current relevance.') }}
                            </p>
                        </div>

                        <div class="lg:w-2/3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if ($regulatoryCompliance && !empty($regulatoryCompliance['regulators']))
                            @foreach ($regulatoryCompliance['regulators'] as $regulator)
                                <div class="px-6 py-8 rounded-2xl bg-[#151a21]/90 border border-white/[0.08] flex items-center justify-between group hover:border-amber-400/40 transition-all border-l-4 border-l-amber-400">
                                    <div class="flex items-center gap-3">
                                        <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                        <h4 class="text-base font-bold text-white font-mono uppercase tracking-wide">{{ __($regulator) }}</h4>
                                    </div>
                                    <span class="text-[10px] font-mono text-amber-400 font-bold bg-amber-500/10 border border-amber-500/20 px-2 py-1 rounded">
                                        {{ __('REFERENCE') }}
                                    </span>
                                </div>
                            @endforeach
                            @else
                                <div class="sm:col-span-2 rounded-2xl border border-white/[0.08] bg-[#151a21]/90 px-6 py-10 text-center">
                                    <h3 class="text-base font-bold text-white">{{ __('No regulatory references are currently listed') }}</h3>
                                    <p class="mt-2 text-xs leading-relaxed text-slate-400">{{ __('Published regulator information will appear here when configured.') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

            {{-- Public document deck --}}
                <section class="mb-24" aria-labelledby="public-documents-title">
                    <div class="text-center max-w-3xl mx-auto mb-12">
                        <span class="text-amber-400 font-mono font-bold uppercase tracking-widest text-[10px] block mb-3">{{ __('SOURCE DOCUMENTS') }}</span>
                        <h2 id="public-documents-title" class="text-3xl sm:text-4xl font-black text-white tracking-tight mb-4">
                            {{ $cmsDocuments['heading'] ?? __('Published PDF Documents') }}
                        </h2>
                        <p class="text-slate-400 text-sm font-body">
                            {{ $cmsDocuments['description'] ?? __('Open or download the documents currently supplied by the platform team.') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @if ($regulatoryCompliance && !empty($regulatoryCompliance['pdf_certificates']))
                        @foreach ($regulatoryCompliance['pdf_certificates'] as $pdf)
                            <div class="p-7 rounded-3xl bg-[#151a21]/90 border border-white/[0.08] hover:border-amber-400/40 backdrop-blur-2xl transition-all shadow-2xl relative overflow-hidden group">
                                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 mb-6 shadow-inner">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </div>

                                <h3 class="text-lg font-bold text-white mb-1 leading-snug">{{ __($pdf['name']) }}</h3>
                                <div class="text-[10px] text-emerald-400 font-mono font-bold uppercase tracking-widest mb-6">
                                    {{ __('PUBLISHED PDF DOCUMENT') }}
                                </div>

                                <div class="flex items-center gap-3">
                                    <a href="{{ asset('assets/pdf/' . $pdf['file']) }}" target="_blank" rel="noopener noreferrer"
                                        class="flex-1 py-3 px-4 bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black text-xs uppercase tracking-wider rounded-xl transition-all flex items-center justify-center gap-2 shadow-[0_0_20px_rgba(247,166,0,0.3)] cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-300/60">
                                        <span>{{ __('View Document') }}</span>
                                        <svg class="w-4 h-4 text-[#0b0e11]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                    <a href="{{ asset('assets/pdf/' . $pdf['file']) }}" download
                                        aria-label="{{ __('Download') }} {{ __($pdf['name']) }}"
                                        class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-white/10 transition-colors cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-400/50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                        @else
                            <div class="md:col-span-2 lg:col-span-3 rounded-2xl border border-white/[0.08] bg-[#151a21]/90 px-6 py-12 text-center">
                                <h3 class="text-lg font-bold text-white">{{ __('No public PDF documents are currently listed') }}</h3>
                                <p class="mt-2 text-sm text-slate-400">{{ __('Published documents will appear here when configured.') }}</p>
                            </div>
                        @endif
                    </div>
                </section>

            {{-- Final Call to Action --}}
            <div @class(['relative rounded-3xl bg-[#151a21]/95 border border-amber-500/30 p-10 sm:p-16 text-center overflow-hidden shadow-2xl', 'hidden' => isset($cmsPage) && $cmsPage && !$cmsSections->has('final_cta')])>
                <div class="absolute top-0 right-0 w-64 h-64 bg-amber-500/10 blur-3xl rounded-full pointer-events-none"></div>

                <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-6">
                    {{ $cmsFinalCta['heading'] ?? (auth()->check() ? __('Continue Reviewing Strategies') : __('Explore the Platform Carefully')) }}
                </h2>
                <p class="text-slate-400 text-sm max-w-xl mx-auto mb-8 font-body">
                    {{ $cmsFinalCta['body'] ?? __('Review the available strategies, their configured parameters, and the risk disclosure before deciding whether to participate.') }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ auth()->check() ? route('user.trading-bots.index') : route('user.register') }}"
                        class="w-full sm:w-auto py-4 px-8 bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black uppercase text-xs tracking-widest rounded-2xl shadow-[0_0_30px_rgba(247,166,0,0.3)] transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-300/60">
                        {{ auth()->check() ? __('View Trading Bots') : __('Create Account') }}
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
