@extends('templates.york.blades.admin.layouts.admin')
@section('content')
@php
    $oldSections = collect($revision->snapshot['sections'] ?? [])->keyBy('section_key');
    $newSections = collect($current['sections'] ?? [])->keyBy('section_key');
    $keys = $oldSections->keys()->merge($newSections->keys())->unique();
@endphp
<div class="mb-12 space-y-6 font-mono">
    <div class="flex flex-col gap-4 border-b border-white/[0.06] pb-5 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-[10px] font-black uppercase tracking-[.2em] text-amber-400">{{ __('Revision history') }}</p><h1 class="mt-2 text-3xl font-black text-white">{{ __('Revision :number comparison', ['number' => $revision->revision_number]) }}</h1><p class="mt-2 text-xs text-slate-400">{{ $revision->change_summary ?: __('No change summary supplied') }} · {{ optional($revision->created_at)->format('M j, Y H:i') }}</p></div>
        <a href="{{ route('admin.cms.pages.edit', ['pageKey' => $pageKey, 'locale' => $page->locale]) }}" class="border border-white/10 px-4 py-2.5 text-[10px] font-bold text-white">{{ __('Back to editor') }}</a>
    </div>
    <div class="grid gap-4 md:grid-cols-2"><div class="border border-rose-500/15 bg-rose-500/[0.03] p-4 text-xs font-black uppercase tracking-wider text-rose-300">{{ __('Revision :number', ['number' => $revision->revision_number]) }}</div><div class="border border-emerald-500/15 bg-emerald-500/[0.03] p-4 text-xs font-black uppercase tracking-wider text-emerald-300">{{ __('Current draft') }}</div></div>
    <div class="space-y-4">@foreach($keys as $key)@php $old = $oldSections->get($key); $new = $newSections->get($key); $changed = $old !== $new; @endphp
        <article class="border {{ $changed ? 'border-amber-500/25' : 'border-white/[0.07]' }} bg-[#151a21] p-5"><div class="mb-4 flex items-center justify-between"><h2 class="text-sm font-black text-white">{{ $new['name'] ?? $old['name'] ?? $key }}</h2><span class="text-[9px] font-bold uppercase tracking-wider {{ $changed ? 'text-amber-400' : 'text-slate-600' }}">{{ $changed ? __('Changed') : __('Unchanged') }}</span></div><div class="grid gap-4 md:grid-cols-2"><pre class="overflow-auto whitespace-pre-wrap border border-white/[0.06] bg-black/20 p-4 text-[10px] leading-5 text-slate-400">{{ json_encode($old, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre><pre class="overflow-auto whitespace-pre-wrap border border-white/[0.06] bg-black/20 p-4 text-[10px] leading-5 text-slate-300">{{ json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre></div></article>
    @endforeach</div>
    <form method="POST" action="{{ route('admin.cms.pages.revisions.restore', [$pageKey, $revision]) }}" onsubmit="return confirm('{{ __('Restore this revision into a new draft? Published content will not be changed.') }}')" class="border border-amber-500/20 bg-amber-500/[0.04] p-5">@csrf<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><p class="text-xs text-slate-300">{{ __('Restoring creates a new draft revision and never rewrites history.') }}</p><button class="bg-amber-400 px-5 py-3 text-[10px] font-black uppercase tracking-wider text-black">{{ __('Restore revision') }}</button></div></form>
</div>
@endsection
