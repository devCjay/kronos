@extends('templates.' . config('site.template') . '.blades.layouts.front')
@section('title', $page_title . ' - ' . getSetting('name'))
@section('page_title', $page_title)
@section('content')
@include('templates.york.blades.pages.partials.legal_styles')
<main class="legal-page min-h-screen bg-[#0b0e11] px-4 pb-24 pt-32 sm:pt-40">
    <div class="mx-auto max-w-4xl">
        <header class="mb-10 border-b border-white/[0.08] pb-8 text-center"><p class="text-[10px] font-black uppercase tracking-[.24em] text-amber-400">{{ __('Published legal document') }}</p><h1 class="mt-4 text-4xl font-black tracking-tight text-white sm:text-6xl">{{ $section->content['heading'] ?? $page->title }}</h1>@if($page->legalMetadata)<p class="mt-5 text-xs text-slate-500">{{ __('Effective date') }}: {{ optional($page->legalMetadata->effective_date)->format('F j, Y') }} · {{ __('Version') }} {{ $page->legalMetadata->document_version }}</p>@endif</header>
        <article class="whitespace-pre-line border border-white/[0.1] bg-[#151a21]/95 p-6 text-sm leading-8 text-slate-300 shadow-2xl sm:p-12">{{ $section->content['body'] }}</article>
    </div>
</main>
@endsection
