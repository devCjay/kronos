<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow"><title>{{ __(':page Draft Preview', ['page' => $page->title]) }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0b0e11] text-white antialiased">
    <div class="sticky top-0 z-50 flex flex-wrap items-center justify-between gap-3 border-b border-amber-500/20 bg-[#11151b]/95 px-4 py-3 backdrop-blur-xl">
        <div><p class="text-[10px] font-black uppercase tracking-[.2em] text-amber-400">{{ __('Secure draft preview') }}</p><p class="text-xs text-slate-400">{{ __('Expires automatically · No index · Not public') }}</p></div>
        <div class="flex items-center gap-2">
            <button type="button" data-width="390" class="preview-width border border-white/10 px-3 py-2 text-[10px] font-bold text-slate-300">{{ __('Mobile') }}</button>
            <button type="button" data-width="768" class="preview-width border border-white/10 px-3 py-2 text-[10px] font-bold text-slate-300">{{ __('Tablet') }}</button>
            <button type="button" data-width="100%" class="preview-width border border-amber-400/40 bg-amber-400/10 px-3 py-2 text-[10px] font-bold text-amber-300">{{ __('Desktop') }}</button>
            <button type="button" onclick="window.close()" class="border border-white/10 px-3 py-2 text-[10px] font-bold text-white">{{ __('Close') }}</button>
        </div>
    </div>
    <main id="preview-stage" class="mx-auto min-h-screen w-full transition-[width] duration-300">
        @foreach($page->sections->sortBy('sort_order') as $section)
            @continue(!$section->is_enabled)
            @php $content = $section->content ?? []; $preset = $section->settings['preset'] ?? 'default'; @endphp
            <section class="relative overflow-hidden border-b border-white/[0.06] {{ $section->section_key === 'hero' ? 'min-h-[72vh] py-24' : 'py-16 sm:py-24' }}">
                @if($section->section_key === 'hero') @include('templates.york.blades.pages.partials.cms-hero-media', ['hero' => $content]) @endif
                @if($section->section_key === 'hero')<div class="absolute left-1/2 top-1/3 -z-10 h-72 w-72 -translate-x-1/2 rounded-full bg-amber-500/20 blur-[110px]"></div>@endif
                <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-8">
                    <div class="mb-5 flex flex-wrap items-center gap-2"><span class="border border-amber-500/20 bg-amber-500/10 px-2.5 py-1 text-[9px] font-black uppercase tracking-widest text-amber-400">{{ str_replace('_', ' ', $section->section_key) }}</span><span class="text-[9px] uppercase tracking-widest text-slate-600">{{ $preset }}</span></div>
                    @if(!empty($content['eyebrow']))<p class="mb-4 text-[11px] font-bold uppercase tracking-[.2em] text-amber-400">{{ $content['eyebrow'] }}</p>@endif
                    @if(!empty($content['title']))<h1 class="max-w-5xl text-4xl font-black tracking-tight sm:text-6xl">{{ $content['title'] }} <span class="text-amber-400">{{ $content['highlighted_title'] ?? '' }}</span></h1>@endif
                    @if(!empty($content['heading']))<h2 class="max-w-4xl text-3xl font-black tracking-tight sm:text-5xl">{{ $content['heading'] }}</h2>@endif
                    @if(!empty($content['description']) || !empty($content['body']))<p class="mt-5 max-w-3xl text-sm leading-7 text-slate-400 sm:text-base">{{ $content['description'] ?? $content['body'] }}</p>@endif
                    @if(!empty($content['primary_cta_label']))<div class="mt-8 flex flex-wrap gap-3"><span class="bg-amber-400 px-5 py-3 text-xs font-black text-black">{{ $content['primary_cta_label'] }}</span>@if(!empty($content['secondary_cta_label']))<span class="border border-white/10 px-5 py-3 text-xs font-black">{{ $content['secondary_cta_label'] }}</span>@endif</div>@endif
                    @if(!empty($content['source']))<div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">@for($i = 0; $i < min((int)($content['limit'] ?? 4), 4); $i++)<div class="h-24 border border-white/[0.08] bg-[#151a21] p-4"><div class="h-2 w-16 bg-amber-400/30"></div><div class="mt-4 h-2 w-3/4 bg-white/10"></div><p class="mt-3 text-[8px] uppercase tracking-wider text-slate-600">{{ __('Dynamic record') }}</p></div>@endfor</div>@endif
                    @if(!empty($content['disclosure']))<p class="mt-8 max-w-3xl border-l-2 border-amber-400/40 pl-3 text-[10px] leading-5 text-slate-500">{{ $content['disclosure'] }}</p>@endif
                </div>
            </section>
        @endforeach
    </main>
    <script>document.querySelectorAll('.preview-width').forEach(button=>button.addEventListener('click',()=>{document.getElementById('preview-stage').style.width=button.dataset.width;document.querySelectorAll('.preview-width').forEach(x=>x.classList.remove('border-amber-400/40','bg-amber-400/10','text-amber-300'));button.classList.add('border-amber-400/40','bg-amber-400/10','text-amber-300')}));</script>
</body></html>
