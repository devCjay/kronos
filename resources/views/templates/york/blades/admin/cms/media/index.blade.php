@extends('templates.york.blades.admin.layouts.admin')

@section('content')
    <div class="space-y-6 mb-12">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-5 border-b border-white/[0.06]">
            <div>
                <p class="text-[10px] font-mono font-bold uppercase tracking-[0.2em] text-amber-400">{{ __('Content management') }}</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-black tracking-tight text-white">{{ __('Media Library') }}</h2>
                <p class="mt-1 text-sm text-slate-400">{{ __('Upload and safely reuse approved images, videos, and documents across CMS pages.') }}</p>
            </div>
            <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 text-xs font-mono font-bold text-slate-400 hover:text-amber-400 transition-colors">← {{ __('Settings control center') }}</a>
        </div>

        @if(session('success'))
            <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">{{ $errors->first() }}</div>
        @endif

        @unless($migrationReady)
            <div class="border border-amber-500/30 bg-amber-500/[0.06] p-6">
                <h3 class="text-base font-bold text-white">{{ __('CMS database migration required') }}</h3>
                <p class="mt-2 text-sm text-slate-400">{{ __('Run the pending database migration before using the media library. Existing website content is unaffected.') }}</p>
                <a href="{{ route('admin.settings.system') }}" class="mt-4 inline-flex px-4 py-2 bg-amber-400 text-black text-xs font-bold uppercase tracking-wider">{{ __('Open system settings') }}</a>
            </div>
        @else
            <section class="border border-white/[0.08] bg-[#151a21]/80 p-5 sm:p-6" aria-labelledby="upload-media-heading">
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-5">
                    <div class="max-w-md">
                        <p class="text-[10px] font-mono font-bold uppercase tracking-wider text-amber-400">{{ __('New asset') }}</p>
                        <h3 id="upload-media-heading" class="mt-1 text-lg font-bold text-white">{{ __('Upload media') }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ __('JPG, PNG, GIF, WebP, AVIF, PDF, MP4, or WebM. Maximum 50 MB.') }}</p>
                    </div>
                    <form action="{{ route('admin.cms.media.store') }}" method="POST" enctype="multipart/form-data" class="grid flex-1 grid-cols-1 sm:grid-cols-2 xl:grid-cols-[1.2fr_1fr_1fr_auto] gap-3">
                        @csrf
                        <label class="block">
                            <span class="sr-only">{{ __('Choose media file') }}</span>
                            <input type="file" name="file" required accept="image/jpeg,image/png,image/gif,image/webp,image/avif,application/pdf,video/mp4,video/webm" class="block w-full text-xs text-slate-400 file:mr-3 file:border-0 file:bg-white/10 file:px-3 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-white/15">
                        </label>
                        <input type="text" name="alt_text" maxlength="191" placeholder="{{ __('Alt text') }}" class="border border-white/10 bg-black/20 px-3 py-2.5 text-xs text-white placeholder:text-slate-600 focus:border-amber-400 focus:outline-none">
                        <input type="text" name="caption" maxlength="1000" placeholder="{{ __('Optional caption') }}" class="border border-white/10 bg-black/20 px-3 py-2.5 text-xs text-white placeholder:text-slate-600 focus:border-amber-400 focus:outline-none">
                        <button class="bg-amber-400 px-5 py-2.5 text-xs font-black uppercase tracking-wider text-black hover:bg-amber-300">{{ __('Upload') }}</button>
                    </form>
                </div>
            </section>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <form action="{{ route('admin.cms.media.index') }}" method="GET" class="flex flex-1 flex-col sm:flex-row gap-2">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('Search filename, alt text, or caption...') }}" aria-label="{{ __('Search media') }}" class="min-w-0 flex-1 border border-white/10 bg-[#151a21] px-4 py-2.5 text-xs text-white placeholder:text-slate-600 focus:border-amber-400 focus:outline-none">
                    <select name="type" class="border border-white/10 bg-[#151a21] px-3 py-2.5 text-xs text-white focus:border-amber-400 focus:outline-none">
                        <option value="">{{ __('All file types') }}</option>
                        <option value="image" @selected(request('type') === 'image')>{{ __('Images') }}</option>
                        <option value="video" @selected(request('type') === 'video')>{{ __('Videos') }}</option>
                        <option value="document" @selected(request('type') === 'document')>{{ __('Documents') }}</option>
                    </select>
                    <button class="bg-white/10 px-4 py-2.5 text-xs font-bold text-white hover:bg-white/15">{{ __('Filter') }}</button>
                    @if(request()->hasAny(['search', 'type']))
                        <a href="{{ route('admin.cms.media.index') }}" class="border border-white/10 px-4 py-2.5 text-center text-xs text-slate-400 hover:text-white">{{ __('Reset') }}</a>
                    @endif
                </form>
                <p class="text-xs font-mono text-slate-500">{{ trans_choice(':count asset|:count assets', $media->total(), ['count' => number_format($media->total())]) }}</p>
            </div>

            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-4" aria-label="{{ __('Media assets') }}">
                @forelse($media as $asset)
                    @php
                        $assetUrl = \Illuminate\Support\Facades\Storage::disk($asset->disk)->url($asset->path);
                        $usageCount = $asset->usages_count + $asset->social_pages_count;
                    @endphp
                    <article class="overflow-hidden border border-white/[0.08] bg-[#151a21]">
                        <div class="h-44 bg-black/30 flex items-center justify-center overflow-hidden">
                            @if(str_starts_with($asset->mime_type, 'image/'))
                                <img src="{{ $assetUrl }}" alt="{{ $asset->alt_text ?: $asset->filename }}" class="w-full h-full object-cover" loading="lazy">
                            @elseif(str_starts_with($asset->mime_type, 'video/'))
                                <video src="{{ $assetUrl }}" class="w-full h-full object-cover" controls preload="metadata"></video>
                            @else
                                <div class="text-center text-slate-500">
                                    <svg class="mx-auto w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 3h7l5 5v13H7zM14 3v6h5"/></svg>
                                    <span class="mt-2 block text-[10px] font-mono font-bold uppercase">{{ $asset->extension }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate text-sm font-bold text-white" title="{{ $asset->filename }}">{{ $asset->filename }}</h3>
                                    <p class="mt-1 text-[10px] font-mono text-slate-500">{{ number_format($asset->size / 1024, 1) }} KB · {{ $asset->width && $asset->height ? $asset->width . '×' . $asset->height : strtoupper($asset->extension ?: 'FILE') }}</p>
                                </div>
                                <span class="shrink-0 px-2 py-1 text-[9px] font-bold uppercase {{ $usageCount ? 'bg-emerald-500/10 text-emerald-400' : 'bg-white/5 text-slate-500' }}">{{ $usageCount }} {{ __('uses') }}</span>
                            </div>
                            <p class="mt-3 min-h-8 text-xs text-slate-400 line-clamp-2">{{ $asset->alt_text ?: __('No alt text provided') }}</p>

                            <details class="mt-4 border-t border-white/[0.06] pt-3">
                                <summary class="cursor-pointer text-[10px] font-mono font-bold uppercase tracking-wider text-amber-400">{{ __('Edit asset') }}</summary>
                                <div class="mt-3 space-y-3">
                                    <form action="{{ route('admin.cms.media.update', $asset) }}" method="POST" class="space-y-2">
                                        @csrf @method('PUT')
                                        <input name="alt_text" value="{{ $asset->alt_text }}" maxlength="191" placeholder="{{ __('Alt text') }}" class="w-full border border-white/10 bg-black/20 px-3 py-2 text-xs text-white">
                                        <textarea name="caption" rows="2" maxlength="1000" placeholder="{{ __('Caption') }}" class="w-full border border-white/10 bg-black/20 px-3 py-2 text-xs text-white">{{ $asset->caption }}</textarea>
                                        <button class="w-full bg-white/10 px-3 py-2 text-[10px] font-bold uppercase text-white hover:bg-white/15">{{ __('Save metadata') }}</button>
                                    </form>
                                    <form action="{{ route('admin.cms.media.replace', $asset) }}" method="POST" enctype="multipart/form-data" class="space-y-2 border-t border-white/[0.06] pt-3">
                                        @csrf
                                        <p class="text-[10px] text-slate-500">{{ __('Replacement keeps all existing CMS references.') }}</p>
                                        <input type="file" name="file" required class="block w-full text-[10px] text-slate-500 file:border-0 file:bg-white/10 file:px-2 file:py-1.5 file:text-white">
                                        <button class="w-full border border-amber-500/20 bg-amber-500/10 px-3 py-2 text-[10px] font-bold uppercase text-amber-300 hover:bg-amber-500/20">{{ __('Replace file') }}</button>
                                    </form>
                                    <form action="{{ route('admin.cms.media.destroy', $asset) }}" method="POST" onsubmit="return confirm('{{ __('Delete this unused asset permanently?') }}')">
                                        @csrf @method('DELETE')
                                        <button @disabled($usageCount > 0) class="w-full border border-rose-500/20 bg-rose-500/10 px-3 py-2 text-[10px] font-bold uppercase text-rose-400 hover:bg-rose-500/20 disabled:cursor-not-allowed disabled:opacity-40">{{ $usageCount ? __('Asset is in use') : __('Delete asset') }}</button>
                                    </form>
                                </div>
                            </details>
                        </div>
                    </article>
                @empty
                    <div class="sm:col-span-2 xl:col-span-3 2xl:col-span-4 border border-dashed border-white/10 py-16 text-center">
                        <p class="text-sm font-bold text-white">{{ __('No media assets found') }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ __('Upload the first asset or change the current filters.') }}</p>
                    </div>
                @endforelse
            </section>

            @if($media->hasPages())
                {{ $media->links('templates.york.blades.partials.pagination') }}
            @endif
        @endunless
    </div>
@endsection
