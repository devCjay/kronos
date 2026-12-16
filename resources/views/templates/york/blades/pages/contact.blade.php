@extends('templates.' . config('site.template') . '.blades.layouts.front')

@section('title', $page_title . ' - ' . getSetting('name'))
@section('page_title', $page_title)

@php
    $cmsSections = isset($cmsPage) && $cmsPage ? $cmsPage->enabledSections->keyBy('section_key') : collect();
    $cmsHero = $cmsSections->get('hero')?->content ?? [];
    $cmsForm = $cmsSections->get('contact_form')?->content ?? [];
    $cmsInformation = $cmsSections->get('contact_information')?->content ?? [];
    $cmsSecurity = $cmsSections->get('security_notice')?->content ?? [];
@endphp

@section('content')
    <div class="relative bg-[#0b0e11] pt-28 pb-20 sm:pt-36 sm:pb-28 overflow-hidden isolate">
        @include('templates.york.blades.pages.partials.cms-hero-media', ['hero' => $cmsHero])
        
        {{-- Ambient Background Glows --}}
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_50%_0%,rgba(247,166,0,0.08),transparent_70%)] pointer-events-none -z-10"></div>
        <div class="fixed inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:32px_32px] opacity-[0.03] pointer-events-none -z-20"></div>

        <div class="max-w-7xl mx-auto px-4 lg:px-8 relative z-10">
            
            {{-- Header Hero --}}
            <div class="max-w-4xl mx-auto text-center mb-16 sm:mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-[10px] font-bold uppercase tracking-widest mb-6 shadow-[0_0_20px_rgba(247,166,0,0.15)]">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    {{ $cmsHero['eyebrow'] ?? __('CONTACT SUPPORT') }}
                </div>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-[1.08] mb-6">
                    {{ $cmsHero['title'] ?? __('Get in Touch with Our Support Team.') }}
                </h1>
                <p class="text-base sm:text-xl text-slate-400 font-body leading-relaxed max-w-2xl mx-auto">
                    {{ $cmsHero['description'] ?? __('Send the support team a detailed message using the form below. Replies are sent to the email address you provide.') }}
                </p>
            </div>

            {{-- Contact Split Console --}}
            <div class="max-w-6xl mx-auto rounded-3xl bg-[#151a21]/95 border border-white/[0.1] backdrop-blur-2xl shadow-[0_20px_60px_rgba(0,0,0,0.9)] overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                    
                    {{-- Form Side (7 Cols) --}}
                    <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14">
                        <div class="flex items-center justify-between pb-4 border-b border-white/[0.08] mb-8">
                            <span class="text-xs font-mono font-bold text-amber-400 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                {{ $cmsForm['heading'] ?? __('SEND US A MESSAGE') }}
                            </span>
                            <span class="text-[10px] font-mono text-slate-500 font-bold">{{ __('SUPPORT REQUEST') }}</span>
                        </div>

                        <form action="{{ route('contact.send') }}" method="POST" class="ajax-form space-y-6" data-action="reset">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="contactName" class="text-[10px] font-mono font-bold uppercase tracking-widest text-slate-300">{{ __('Full Name') }}</label>
                                    <input id="contactName" type="text" name="name" autocomplete="name" maxlength="100" placeholder="{{ __('Your name') }}" required
                                        class="w-full bg-black/60 border border-white/10 focus:border-[#f7a600] rounded-xl px-4 py-3.5 text-sm text-white font-mono placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-[#f7a600] transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label for="contactEmail" class="text-[10px] font-mono font-bold uppercase tracking-widest text-slate-300">{{ __('Email Address') }}</label>
                                    <input id="contactEmail" type="email" name="email" autocomplete="email" maxlength="255" placeholder="name@example.com" required
                                        class="w-full bg-black/60 border border-white/10 focus:border-[#f7a600] rounded-xl px-4 py-3.5 text-sm text-white font-mono placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-[#f7a600] transition-all">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label for="contactSubject" class="text-[10px] font-mono font-bold uppercase tracking-widest text-slate-300">{{ __('Subject') }}</label>
                                <input id="contactSubject" type="text" name="subject" maxlength="200" placeholder="{{ __('How can we help you?') }}" required
                                    class="w-full bg-black/60 border border-white/10 focus:border-[#f7a600] rounded-xl px-4 py-3.5 text-sm text-white font-mono placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-[#f7a600] transition-all">
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-4">
                                    <label for="contactMessage" class="text-[10px] font-mono font-bold uppercase tracking-widest text-slate-300">{{ __('Message') }}</label>
                                    <span class="text-[10px] font-mono text-slate-600">{{ __('Maximum 3,000 characters') }}</span>
                                </div>
                                <textarea id="contactMessage" name="message" rows="6" maxlength="3000" placeholder="{{ __('Describe your question or issue in detail...') }}" required
                                    class="w-full bg-black/60 border border-white/10 focus:border-[#f7a600] rounded-xl px-4 py-3.5 text-sm text-white font-mono placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-[#f7a600] transition-all resize-none"></textarea>
                            </div>

                            @if (getSetting('google_recaptcha') == 'enabled')
                                <div class="pt-2">
                                    {!! NoCaptcha::display(['data-theme' => config('ui.light_mode_enabled') ? request()->cookie('theme_preference', config('ui.default_theme', 'dark')) : 'dark']) !!}
                                    @error('g-recaptcha-response')
                                        <span class="text-red-400 font-mono text-xs mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif

                            <button type="submit"
                                class="w-full py-4 px-6 bg-[#f7a600] hover:bg-amber-300 text-[#0b0e11] font-black uppercase tracking-widest text-xs rounded-xl transition-all shadow-[0_0_25px_rgba(247,166,0,0.4)] hover:shadow-[0_0_40px_rgba(247,166,0,0.6)] cursor-pointer flex items-center justify-center gap-2">
                                <span>{{ __('Send Message') }}</span>
                                <svg class="w-4 h-4 text-[#0b0e11]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </form>
                    </div>

                    {{-- Info Side (5 Cols) --}}
                    <div class="lg:col-span-5 bg-black/60 p-8 sm:p-12 border-t lg:border-t-0 lg:border-l border-white/[0.08] flex flex-col justify-between relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-48 h-48 bg-amber-500/10 blur-3xl rounded-full pointer-events-none"></div>

                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 mb-6">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                <span class="text-[10px] font-mono font-bold text-amber-400 uppercase tracking-widest">{{ __('SUPPORT DETAILS') }}</span>
                            </div>

                            <h3 class="text-2xl font-black text-white mb-6 leading-tight">
                                {{ $cmsInformation['heading'] ?? __('Contact Information') }}
                            </h3>

                            <div class="space-y-6">
                                @php
                                    $raw_offices = getSetting('offices');
                                    $offices = is_string($raw_offices) ? json_decode($raw_offices, true) : $raw_offices;
                                    if (!is_array($offices)) {
                                        $offices = [];
                                    }
                                    $supportEmail = getSetting('email');
                                @endphp

                                @foreach ($offices as $office)
                                    <div class="flex items-start gap-4 group">
                                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 shrink-0 shadow-inner">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-bold text-sm group-hover:text-amber-300 transition-colors">{{ $office['name'] ?? 'Global Headquarters' }}</h4>
                                            @if (!empty($office['address']))
                                                <p class="text-slate-400 text-xs leading-relaxed font-body mt-0.5">{{ $office['address'] }}</p>
                                            @endif
                                            @if (!empty($office['email']))
                                                <a href="mailto:{{ $office['email'] }}" class="text-xs font-mono text-amber-400 hover:underline block mt-1">{{ $office['email'] }}</a>
                                            @endif
                                            @if (!empty($office['phone']))
                                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $office['phone']) }}" class="text-xs font-mono text-slate-300 hover:text-amber-300 block mt-1">{{ $office['phone'] }}</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach

                                @if (empty($offices))
                                    <div class="p-4 rounded-xl border border-white/5 bg-white/[0.02] text-xs font-mono text-slate-400">
                                        @if (!empty($supportEmail))
                                            {{ __('Support Email:') }} <a href="mailto:{{ $supportEmail }}" class="font-bold text-amber-400 hover:underline">{{ $supportEmail }}</a>
                                        @else
                                            {{ __('No public office or support email is currently listed. Please use the contact form.') }}
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Advisory Quote Box --}}
                        <div class="mt-12 p-6 rounded-2xl bg-white/[0.02] border border-white/[0.08] relative group">
                            <p class="text-xs text-slate-300 font-body italic leading-relaxed">
                                {{ $cmsSecurity['body'] ?? __('Include the relevant account reference and a clear description of the issue. Never send passwords, private keys, or seed phrases through this form.') }}
                            </p>
                            <div class="mt-3 flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-amber-400"></div>
                                <span class="text-[10px] font-mono font-bold text-amber-400 uppercase tracking-widest">{{ $cmsSecurity['heading'] ?? __('SECURITY REMINDER') }}</span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    @if (getSetting('google_recaptcha') == 'enabled')
        {!! NoCaptcha::renderJs() !!}
    @endif
@endpush
