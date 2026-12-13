@php
    $selectedMedia = $mediaAssets->firstWhere('id', (int) $value);
    $inputId = 'cms-media-' . $index;
@endphp
<div class="border border-white/[0.08] bg-black/20 p-3" data-media-field>
    <input id="{{ $inputId }}" type="hidden" name="sections[{{ $index }}][content][media_id]" value="{{ $value }}" data-media-input>
    <p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Hero image') }}</p>
    <div class="mt-3 aspect-[16/8] overflow-hidden border border-white/10 bg-[#0b0e11]" data-media-preview>
        @if($selectedMedia)<img src="{{ \Illuminate\Support\Facades\Storage::disk($selectedMedia->disk)->url($selectedMedia->path) }}" alt="" class="h-full w-full object-cover">@else<div class="flex h-full items-center justify-center text-[9px] uppercase tracking-wider text-slate-600">{{ __('No image selected') }}</div>@endif
    </div>
    <p class="mt-2 truncate text-[9px] text-slate-400" data-media-name>{{ $selectedMedia?->filename ?: __('Optional') }}</p>
    <div class="mt-3 flex gap-2">
        <button type="button" data-open-media data-target="{{ $inputId }}" class="flex-1 border border-amber-500/25 px-3 py-2 text-[9px] font-bold uppercase text-amber-300">{{ __('Choose image') }}</button>
        <button type="button" data-clear-media class="border border-white/10 px-3 py-2 text-[9px] uppercase text-slate-400">{{ __('Clear') }}</button>
    </div>
    @error("sections.$index.content.media_id")<span class="mt-2 block text-[9px] text-rose-300">{{ $message }}</span>@enderror
</div>
