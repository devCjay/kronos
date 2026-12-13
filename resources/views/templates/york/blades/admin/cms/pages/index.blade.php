@extends('templates.york.blades.admin.layouts.admin')
@section('content')
<div class="mb-12 space-y-6 font-mono">
    <div class="border-b border-white/[0.06] pb-5"><p class="text-[10px] font-black uppercase tracking-[.22em] text-amber-400">{{ __('Frontend CMS') }}</p><h1 class="mt-2 text-3xl font-black text-white">{{ __('Public Pages') }}</h1><p class="mt-2 max-w-3xl text-xs leading-relaxed text-slate-400">{{ __('Manage editorial presentation without replacing live forms, calculators, strategy records, team records, or compliance sources.') }}</p></div>
    @unless($migrationReady)<div class="border border-amber-500/20 bg-amber-500/[0.05] p-6 text-xs text-amber-300">{{ __('CMS migration required. The existing public pages remain unchanged.') }}</div>@else
    <div class="grid gap-4 md:grid-cols-2">@foreach($definitions as $key => $definition)@php $record = $records->get($key); @endphp
        <article class="border border-white/[0.08] bg-[#151a21] p-5"><div class="flex items-start justify-between gap-4"><div><p class="text-[9px] font-bold uppercase tracking-widest text-slate-500">/{{ $key }}</p><h2 class="mt-2 text-lg font-black text-white">{{ $definition['title'] }}</h2><p class="mt-2 text-[10px] text-slate-500">{{ count($definition['sections']) }} {{ __('editable presentation sections') }}</p></div><span class="border px-2 py-1 text-[9px] font-bold uppercase {{ $record ? 'border-amber-500/20 text-amber-400' : 'border-white/10 text-slate-500' }}">{{ $record?->status ?? __('Not initialized') }}</span></div><div class="mt-5 flex items-center justify-between border-t border-white/[0.06] pt-4"><p class="text-[9px] text-slate-600">{{ __('Route: :route', ['route' => $definition['route_name']]) }}</p><a href="{{ route('admin.cms.pages.edit', $key) }}" class="bg-amber-400 px-4 py-2 text-[9px] font-black uppercase tracking-wider text-black">{{ __('Open editor') }}</a></div></article>
    @endforeach</div>@endunless
</div>
@endsection
