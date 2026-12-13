@extends('templates.york.blades.admin.layouts.admin')
@section('content')
@php($section = $page->sections->first())
<div class="mb-12 space-y-6 font-mono">
    <div class="flex justify-between border-b border-white/10 pb-5"><div><p class="text-[10px] uppercase tracking-widest text-amber-400">{{ __('Legal CMS') }}</p><h1 class="mt-2 text-3xl font-black text-white">{{ $page->title }}</h1><p class="mt-2 text-xs text-slate-400">{{ __('Status: :status', ['status' => $page->legalMetadata->approval_status]) }}</p></div><a href="{{ route('admin.cms.legal.index') }}" class="text-xs text-slate-300">{{ __('All documents') }}</a></div>
    @if(session('success'))<div class="border border-emerald-500/20 p-4 text-emerald-300">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="border border-rose-500/20 p-4 text-rose-300">{{ $errors->first() }}</div>@endif
    @include('templates.york.blades.admin.cms.partials.editorial-tools')
    <form method="POST" action="{{ route('admin.cms.legal.update', $key) }}" class="space-y-4">@csrf @method('PUT')
        <div class="grid gap-4 md:grid-cols-2"><label class="text-xs text-slate-400">{{ __('Document version') }}<input name="document_version" maxlength="30" value="{{ $page->legalMetadata->document_version }}" class="mt-2 w-full border border-white/10 bg-black/20 p-3 text-white"></label><label class="text-xs text-slate-400">{{ __('Effective date') }}<input type="date" name="effective_date" value="{{ $page->legalMetadata->effective_date->format('Y-m-d') }}" class="mt-2 w-full border border-white/10 bg-black/20 p-3 text-white"></label></div>
        <label class="block text-xs text-slate-400">{{ __('Document heading') }}<input name="heading" maxlength="191" value="{{ $section->content['heading'] ?? $page->title }}" class="mt-2 w-full border border-white/10 bg-black/20 p-3 text-white"></label>
        <label class="block text-xs text-slate-400">{{ __('Legal document body') }}<textarea name="body" maxlength="50000" rows="20" class="mt-2 w-full border border-white/10 bg-black/20 p-4 text-sm leading-7 text-white">{{ $section->content['body'] ?? '' }}</textarea></label>
        <input required minlength="10" maxlength="191" name="change_summary" placeholder="{{ __('Mandatory legal change summary') }}" class="w-full border border-white/10 bg-black/20 p-3 text-white"><button class="bg-amber-400 px-6 py-3 text-xs font-black text-black">{{ __('Save & submit for approval') }}</button>
    </form>
    @if($page->legalMetadata->approval_status === 'in_review')<form method="POST" action="{{ route('admin.cms.legal.approve', $key) }}" class="border border-emerald-500/20 p-5">@csrf<textarea required minlength="10" maxlength="1000" name="approval_note" placeholder="{{ __('Approval note') }}" class="w-full border border-white/10 bg-black/20 p-3 text-white"></textarea><button class="mt-3 bg-emerald-400 px-5 py-3 text-xs font-black text-black">{{ __('Approve document') }}</button></form>@endif
</div>
@endsection
