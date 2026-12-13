@extends('templates.york.blades.admin.layouts.admin')

@section('content')
<div class="mb-12 space-y-6 font-mono">
    <div class="flex flex-col gap-4 border-b border-white/[0.06] pb-5 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.22em] text-amber-400">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>{{ __('Frontend CMS') }}
            </div>
            <h1 class="text-2xl font-black tracking-tight text-white md:text-4xl">{{ __('Homepage Editor') }}</h1>
            <p class="mt-2 max-w-3xl text-xs leading-relaxed text-slate-400">{{ __('Edit presentation copy and display rules while bots, markets, blockchains, activity, team, reviews, and FAQs remain owned by their operational modules.') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.cms.media.index') }}" class="rounded-xl border border-white/10 bg-white/[0.03] px-4 py-2.5 text-[10px] font-bold uppercase tracking-wider text-slate-200 hover:border-amber-400/40">{{ __('Media Library') }}</a>
            @if($previewUrl)<a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="rounded-xl border border-sky-500/20 bg-sky-500/[0.06] px-4 py-2.5 text-[10px] font-bold uppercase tracking-wider text-sky-300">{{ __('Preview draft') }}</a>@endif
        </div>
    </div>

    @if (session('success'))
        <div class="border border-emerald-500/20 bg-emerald-500/[0.06] px-4 py-3 text-xs text-emerald-300">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="border border-rose-500/20 bg-rose-500/[0.06] px-4 py-3 text-xs text-rose-300">
            <p class="font-bold">{{ __('The draft could not be saved:') }}</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @include('templates.york.blades.admin.cms.partials.editorial-tools')
    @unless($migrationReady)
        <div class="border border-amber-500/25 bg-amber-500/[0.06] p-6">
            <p class="text-sm font-black text-white">{{ __('CMS migration required') }}</p>
            <p class="mt-2 text-xs leading-relaxed text-slate-400">{{ __('Run the CMS foundation migration before opening the editor. The legacy homepage remains active and unchanged.') }}</p>
            <code class="mt-4 block border border-white/10 bg-black/30 px-4 py-3 text-[11px] text-amber-300">php artisan migrate</code>
        </div>
    @else
        @php
            $definitions = config('cms.homepage_sections', []);
            $sections = $page->sections->sortBy('sort_order')->values();
        @endphp
        <div class="grid gap-4 md:grid-cols-4">
            <div class="border border-white/[0.08] bg-[#151a21] p-4"><p class="text-[9px] uppercase tracking-widest text-slate-500">{{ __('Draft state') }}</p><p class="mt-2 font-black uppercase text-amber-400">{{ $page->status }}</p></div>
            <div class="border border-white/[0.08] bg-[#151a21] p-4"><p class="text-[9px] uppercase tracking-widest text-slate-500">{{ __('Sections') }}</p><p class="mt-2 text-lg font-black text-white">{{ $sections->count() }}</p></div>
            <div class="border border-white/[0.08] bg-[#151a21] p-4"><p class="text-[9px] uppercase tracking-widest text-slate-500">{{ __('Enabled') }}</p><p class="mt-2 text-lg font-black text-emerald-400">{{ $sections->where('is_enabled', true)->count() }}</p></div>
            <div class="border border-white/[0.08] bg-[#151a21] p-4"><p class="text-[9px] uppercase tracking-widest text-slate-500">{{ __('Revisions') }}</p><p class="mt-2 text-lg font-black text-white">{{ $page->revisions->count() }}</p></div>
        </div>

        <section class="border border-white/[0.08] bg-[#11151b] p-5">
            <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                <div class="max-w-xl"><p class="text-[9px] font-black uppercase tracking-[.2em] text-amber-400">{{ __('Publication control') }}</p><h2 class="mt-2 text-lg font-black text-white">{{ __('Preview, schedule, or publish this draft') }}</h2><p class="mt-2 text-[10px] leading-relaxed text-slate-500">{{ __('Publishing records the approved CMS version. The environment feature flag controls whether public requests consume CMS content.') }}</p>
                    @if(!config('cms.enabled'))<p class="mt-3 border border-amber-500/20 bg-amber-500/[0.05] p-3 text-[10px] text-amber-300">{{ __('CMS_ENABLED is currently false. Publishing is safe, but the legacy homepage will remain public until the flag is enabled.') }}</p>@endif
                </div>
                <div class="grid w-full gap-3 md:grid-cols-2 xl:max-w-3xl xl:grid-cols-3">
                    <form method="POST" action="{{ route('admin.cms.homepage.publish') }}" onsubmit="return confirm('{{ __('Publish the current homepage CMS draft now?') }}')" class="border border-emerald-500/15 bg-emerald-500/[0.03] p-4">@csrf<label class="block text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Publish summary') }}<input name="change_summary" maxlength="191" class="mt-2 w-full border border-white/10 bg-black/20 px-3 py-2 text-[10px] text-white"></label><button class="mt-3 w-full bg-emerald-400 px-3 py-2.5 text-[9px] font-black uppercase tracking-wider text-black">{{ __('Publish now') }}</button></form>
                    <form method="POST" action="{{ route('admin.cms.homepage.schedule') }}" class="border border-sky-500/15 bg-sky-500/[0.03] p-4">@csrf<label class="block text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Schedule date & time') }}<input type="datetime-local" name="scheduled_at" required min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" value="{{ optional($page->scheduled_at)->format('Y-m-d\TH:i') }}" class="mt-2 w-full border border-white/10 bg-black/20 px-3 py-2 text-[10px] text-white"></label><button class="mt-3 w-full bg-sky-400 px-3 py-2.5 text-[9px] font-black uppercase tracking-wider text-black">{{ __('Schedule') }}</button></form>
                    <div class="border border-white/[0.08] bg-white/[0.02] p-4"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Current state') }}</p><p class="mt-2 text-sm font-black uppercase {{ $page->status === 'published' ? 'text-emerald-400' : ($page->status === 'scheduled' ? 'text-sky-400' : 'text-amber-400') }}">{{ $page->status }}</p>@if($page->scheduled_at)<p class="mt-2 text-[9px] text-slate-500">{{ $page->scheduled_at->format('M j, Y H:i') }}</p>@endif @if(in_array($page->status, ['published','scheduled']))<form method="POST" action="{{ route('admin.cms.homepage.unpublish') }}" onsubmit="return confirm('{{ __('Return CMS homepage content to draft?') }}')">@csrf<button class="mt-4 w-full border border-rose-500/20 px-3 py-2 text-[9px] font-bold uppercase tracking-wider text-rose-300">{{ __('Unpublish') }}</button></form>@endif</div>
                </div>
            </div>
        </section>

        <form method="POST" action="{{ route('admin.cms.homepage.update') }}" id="homepage-editor" class="space-y-5">
            @csrf @method('PUT')
            <input type="hidden" name="updated_at" value="{{ $page->updated_at->toISOString() }}">
            <div class="flex flex-col gap-3 border border-white/[0.08] bg-[#11151b] p-4 sm:flex-row sm:items-center sm:justify-between">
                <div><p class="text-xs font-black text-white">{{ __('Draft workspace') }}</p><p class="mt-1 text-[10px] text-slate-500">{{ __('Use the arrow controls to reorder sections. Saving creates an immutable revision.') }}</p></div>
                <button type="submit" class="rounded-xl bg-amber-400 px-5 py-3 text-[10px] font-black uppercase tracking-wider text-black shadow-[0_0_20px_rgba(247,166,0,.18)] hover:bg-amber-300">{{ __('Save Draft') }}</button>
            </div>

            <div id="homepage-sections" class="space-y-4">
                @foreach($sections as $index => $section)
                    @php $definition = $definitions[$section->section_key] ?? []; $savedContent = old("sections.$index.content", $section->content ?? []); $content = array_replace($definition['content'] ?? [], is_array($savedContent) ? $savedContent : []); if ($section->component_type === 'hero') $content = ['media_id' => null] + $content; @endphp
                    <article data-section-card class="border border-white/[0.08] bg-[#151a21]">
                        <input type="hidden" data-order name="sections[{{ $index }}][sort_order]" value="{{ $index * 10 + 10 }}">
                        <input type="hidden" name="sections[{{ $index }}][section_key]" value="{{ $section->section_key }}">
                        <input type="hidden" name="sections[{{ $index }}][component_type]" value="{{ $section->component_type }}">
                        <input type="hidden" name="sections[{{ $index }}][name]" value="{{ $section->name }}">
                        <div class="flex flex-col gap-4 border-b border-white/[0.06] p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <span data-position class="flex h-8 w-8 items-center justify-center border border-amber-500/20 bg-amber-500/10 text-[10px] font-black text-amber-400">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div><h2 class="text-sm font-black text-white">{{ $section->name }}</h2><p class="mt-1 text-[9px] uppercase tracking-widest text-slate-500">{{ str_replace('_', ' ', $section->component_type) }}</p></div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" data-move="up" class="h-8 w-8 border border-white/10 text-slate-300 hover:border-amber-400/40 hover:text-amber-300" aria-label="{{ __('Move up') }}">↑</button>
                                <button type="button" data-move="down" class="h-8 w-8 border border-white/10 text-slate-300 hover:border-amber-400/40 hover:text-amber-300" aria-label="{{ __('Move down') }}">↓</button>
                                <input type="hidden" name="sections[{{ $index }}][is_enabled]" value="0">
                                <label class="flex cursor-pointer items-center gap-2 border border-white/10 px-3 py-2 text-[9px] font-bold uppercase tracking-wider text-slate-300">
                                    <input type="checkbox" name="sections[{{ $index }}][is_enabled]" value="1" @checked(old("sections.$index.is_enabled", $section->is_enabled)) class="accent-amber-400"> {{ __('Enabled') }}
                                </label>
                            </div>
                        </div>
                        <div class="grid gap-5 p-5 lg:grid-cols-3">
                            <div class="space-y-4 lg:col-span-2">
                                @foreach($content as $field => $value)
                                    @continue(in_array($field, ['source', 'limit', 'media_id']))
                                    <label class="block"><span class="mb-1.5 block text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ str_replace('_', ' ', $field) }}</span>
                                    @if(is_array($value))
                                        <input name="sections[{{ $index }}][content][{{ $field }}]" value="{{ implode(' | ', $value) }}" class="w-full border border-white/10 bg-black/20 px-3 py-2.5 text-xs text-white focus:border-amber-400/50 focus:outline-none">
                                    @elseif(in_array($field, ['description', 'body', 'disclosure']))
                                        <textarea name="sections[{{ $index }}][content][{{ $field }}]" rows="3" maxlength="1000" class="w-full border border-white/10 bg-black/20 px-3 py-2.5 text-xs leading-relaxed text-white focus:border-amber-400/50 focus:outline-none">{{ $value }}</textarea>
                                    @else
                                        <input name="sections[{{ $index }}][content][{{ $field }}]" value="{{ $value }}" maxlength="255" class="w-full border border-white/10 bg-black/20 px-3 py-2.5 text-xs text-white focus:border-amber-400/50 focus:outline-none">
                                    @endif @error("sections.$index.content.$field")<span class="mt-1 block text-[9px] text-rose-300">{{ $message }}</span>@enderror</label>
                                @endforeach
                            </div>
                            <aside class="space-y-4 border-l-0 border-white/[0.06] lg:border-l lg:pl-5">
                                @if($section->component_type === 'hero') @include('templates.york.blades.admin.cms.partials.media-field', ['value' => $content['media_id'] ?? null]) @endif
                                @if(!empty($definition['dynamic_source']))<div class="border border-sky-500/20 bg-sky-500/[0.05] p-3"><p class="text-[9px] font-black uppercase tracking-wider text-sky-300">{{ __('Dynamic source') }}</p><p class="mt-2 text-[10px] leading-relaxed text-slate-400">{{ $definition['dynamic_source'] }}</p><p class="mt-2 text-[9px] text-slate-500">{{ __('Records are managed in their existing module.') }}</p></div>@endif
                                @if(array_key_exists('source', $content))<input type="hidden" name="sections[{{ $index }}][content][source]" value="{{ $content['source'] }}">@endif
                                @if(array_key_exists('limit', $content))<label class="block"><span class="mb-1.5 block text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Display limit') }}</span><input type="number" min="1" max="50" name="sections[{{ $index }}][content][limit]" value="{{ $content['limit'] }}" class="w-full border border-white/10 bg-black/20 px-3 py-2.5 text-xs text-white"></label>@endif
                                <label class="block"><span class="mb-1.5 block text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Presentation') }}</span><select name="sections[{{ $index }}][settings][preset]" class="w-full border border-white/10 bg-[#0b0e11] px-3 py-2.5 text-xs text-white">@foreach(config('cms.presentation_presets') as $preset)<option value="{{ $preset }}" @selected(($section->settings['preset'] ?? 'default') === $preset)>{{ ucfirst($preset) }}</option>@endforeach</select></label>
                                @foreach(($section->settings ?? []) as $setting => $value) @continue($setting === 'preset') <input type="hidden" name="sections[{{ $index }}][settings][{{ $setting }}]" value="{{ $value }}"> @endforeach
                            </aside>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="grid gap-4 border border-white/[0.08] bg-[#11151b] p-5 md:grid-cols-[1fr_auto] md:items-end">
                <label><span class="mb-1.5 block text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Change summary') }}</span><input name="change_summary" maxlength="191" placeholder="{{ __('Example: Refined hero copy and moved FAQ') }}" class="w-full border border-white/10 bg-black/20 px-3 py-2.5 text-xs text-white placeholder:text-slate-600"></label>
                <button type="submit" class="rounded-xl bg-amber-400 px-6 py-3 text-[10px] font-black uppercase tracking-wider text-black hover:bg-amber-300">{{ __('Save Draft') }}</button>
            </div>
        </form>
        @include('templates.york.blades.admin.cms.partials.media-picker')
        <section class="border border-white/[0.08] bg-[#11151b] p-5">
            <div class="mb-4"><p class="text-[9px] font-black uppercase tracking-[.2em] text-slate-500">{{ __('Immutable history') }}</p><h2 class="mt-1 text-lg font-black text-white">{{ __('Recent revisions') }}</h2></div>
            <div class="divide-y divide-white/[0.06] border-y border-white/[0.06]">
                @forelse($page->revisions->take(8) as $revision)<div class="flex flex-col gap-3 py-3 sm:flex-row sm:items-center sm:justify-between"><div class="flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center border border-white/10 text-[10px] font-black text-slate-300">{{ $revision->revision_number }}</span><div><p class="text-[11px] font-bold text-white">{{ $revision->change_summary ?: __('No summary') }}</p><p class="mt-1 text-[9px] text-slate-600">{{ optional($revision->created_at)->format('M j, Y H:i') }} @if($revision->published_at) · <span class="text-emerald-400">{{ __('Published') }}</span>@endif</p></div></div><a href="{{ route('admin.cms.homepage.revisions.compare', $revision) }}" class="border border-white/10 px-3 py-2 text-center text-[9px] font-bold uppercase tracking-wider text-slate-300 hover:border-amber-400/30 hover:text-amber-300">{{ __('Compare') }}</a></div>@empty<p class="py-5 text-xs text-slate-500">{{ __('Save the draft to create its first revision.') }}</p>@endforelse
            </div>
        </section>
        <form method="POST" action="{{ route('admin.cms.homepage.reset') }}" onsubmit="return confirm('{{ __('Reset every homepage section to approved defaults? This creates a new revision and does not alter the live homepage.') }}')" class="border border-rose-500/15 bg-rose-500/[0.03] p-5">
            @csrf
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-black text-white">{{ __('Reset draft') }}</p><p class="mt-1 text-[10px] text-slate-500">{{ __('Restore approved CMS defaults while retaining revision history.') }}</p></div><button class="border border-rose-500/25 px-4 py-2.5 text-[9px] font-black uppercase tracking-wider text-rose-300 hover:bg-rose-500/10">{{ __('Reset to defaults') }}</button></div>
        </form>
    @endunless
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const deck = document.getElementById('homepage-sections');
    if (!deck) return;
    const renumber = () => [...deck.querySelectorAll('[data-section-card]')].forEach((card, index) => {
        card.querySelector('[data-order]').value = (index + 1) * 10;
        card.querySelector('[data-position]').textContent = String(index + 1).padStart(2, '0');
    });
    deck.addEventListener('click', event => {
        const button = event.target.closest('[data-move]'); if (!button) return;
        const card = button.closest('[data-section-card]');
        if (button.dataset.move === 'up' && card.previousElementSibling) deck.insertBefore(card, card.previousElementSibling);
        if (button.dataset.move === 'down' && card.nextElementSibling) deck.insertBefore(card.nextElementSibling, card);
        renumber();
    });
});
</script>
@endpush
