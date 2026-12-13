@extends('templates.york.blades.admin.layouts.admin')
@section('content')
<div class="mb-12 space-y-6 font-mono">
    <div class="border-b border-white/[0.06] pb-5"><p class="text-[10px] font-black uppercase tracking-[.22em] text-amber-400">{{ __('Security') }}</p><h1 class="mt-2 text-3xl font-black text-white">{{ __('CMS Access Control') }}</h1><p class="mt-2 text-xs text-slate-400">{{ __('Assign least-privilege capabilities for editorial, media, publishing, rollback, and legal workflows.') }}</p></div>
    @if(session('success'))<div class="border border-emerald-500/20 bg-emerald-500/[0.05] p-4 text-xs text-emerald-300">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="border border-rose-500/20 bg-rose-500/[0.05] p-4 text-xs text-rose-300">{{ $errors->first() }}</div>@endif
    <div class="border border-amber-500/20 bg-amber-500/[0.04] p-4 text-xs leading-6 text-amber-200">{{ __('Administrators marked Legacy full access have no explicit capability list and retain backward-compatible CMS access. Saving a card converts that account to explicit permissions.') }}</div>
    <div class="grid gap-5 xl:grid-cols-2">@foreach($admins as $admin)@php $selected = $admin->cms_permissions ?? $capabilities; @endphp
        <form method="POST" action="{{ route('admin.cms.access.update', $admin) }}" class="border border-white/[0.08] bg-[#11151b] p-5">@csrf @method('PUT')
            <div class="mb-5 flex items-start justify-between gap-4"><div><h2 class="text-base font-black text-white">{{ $admin->name }}</h2><p class="mt-1 text-[10px] text-slate-500">{{ $admin->email }}</p></div><span class="border px-2 py-1 text-[8px] font-black uppercase {{ $admin->cms_permissions === null ? 'border-amber-500/20 text-amber-300' : 'border-emerald-500/20 text-emerald-300' }}">{{ $admin->cms_permissions === null ? __('Legacy full access') : __('Explicit access') }}</span></div>
            <div class="grid gap-2 sm:grid-cols-2">@foreach($capabilities as $capability)<label class="flex min-h-11 items-center gap-3 border border-white/[0.06] bg-black/20 px-3 py-2 text-[10px] text-slate-300"><input type="checkbox" name="permissions[]" value="{{ $capability }}" @checked(in_array($capability, $selected, true)) class="accent-amber-400"><span>{{ str_replace(['cms.', '.'], ['', ' · '], $capability) }}</span></label>@endforeach</div>
            @if(auth('admin')->id() === $admin->id)<p class="mt-3 text-[9px] text-slate-500">{{ __('Your permission-management capability is retained automatically to prevent self-lockout.') }}</p>@endif
            <button class="mt-5 bg-amber-400 px-5 py-3 text-[10px] font-black uppercase tracking-wider text-black">{{ __('Save access') }}</button>
        </form>
    @endforeach</div>
</div>
@endsection
