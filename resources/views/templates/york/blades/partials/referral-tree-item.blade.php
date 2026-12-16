@php
    $referralUser = $node['user'];
    $level = $node['level'];
    $children = $node['children'];
    $hasChildren = count($children) > 0;
    $nodeId = 'referral-node-' . $referralUser->id . '-' . $level;
    $emailParts = explode('@', $referralUser->email);
    $maskedEmail = substr($emailParts[0], 0, 2) . '***@' . ($emailParts[1] ?? '');
@endphp

<div class="tree-node">
    <div class="ui-panel flex items-center gap-3 rounded-xl p-3 shadow-none">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-400/[0.07] text-[9px] font-black text-amber-400">{{ strtoupper(substr($referralUser->first_name, 0, 1) . substr($referralUser->last_name, 0, 1)) }}</span>
        <div class="min-w-0 flex-1"><div class="flex items-center gap-2"><p class="truncate text-xs font-bold text-[var(--text-primary)]">{{ $referralUser->first_name }} {{ $referralUser->last_name }}</p><span class="shrink-0 rounded bg-amber-400/[0.08] px-1.5 py-0.5 text-[7px] font-black uppercase text-amber-500">L{{ $level }}</span></div><p class="mt-0.5 truncate font-mono text-[8px] text-[var(--text-muted)]">{{ $maskedEmail }}</p></div>
        <div class="hidden text-right sm:block"><p class="text-[7px] font-bold uppercase tracking-wider text-[var(--text-muted)]">{{ __('Code') }}</p><p class="mt-0.5 font-mono text-[9px] text-[var(--text-secondary)]">{{ $referralUser->referral_code }}</p></div>
        @if ($hasChildren)<button type="button" data-target="{{ $nodeId }}" aria-expanded="false" class="tree-toggler flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/[0.08] text-slate-500 transition hover:text-white" aria-label="{{ __('Toggle referrals for :name', ['name' => $referralUser->first_name]) }}"><svg class="h-3.5 w-3.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></button>@else<span class="h-8 w-8 shrink-0"></span>@endif
    </div>
    @if ($hasChildren)<div id="{{ $nodeId }}" class="tree-children ml-4 mt-2 hidden space-y-2 border-l border-white/[0.07] pl-3 sm:ml-6 sm:pl-4">@foreach ($children as $child)@include('templates.york.blades.partials.referral-tree-item', ['node' => $child])@endforeach</div>@endif
</div>
