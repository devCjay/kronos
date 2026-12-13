@php
    $heroMediaUrl = $hero['media_url'] ?? null;
    if (! $heroMediaUrl && ! empty($hero['media_id']) && \Illuminate\Support\Facades\Schema::hasTable('cms_media')) {
        $heroMedia = \App\Models\CmsMedia::find($hero['media_id']);
        if ($heroMedia && str_starts_with($heroMedia->mime_type, 'image/')) {
            $heroMediaUrl = \Illuminate\Support\Facades\Storage::disk($heroMedia->disk)->url($heroMedia->path);
        }
    }
@endphp
@if($heroMediaUrl)
    <div class="pointer-events-none absolute inset-x-0 top-0 z-0 h-[72vh] min-h-[520px] overflow-hidden" aria-hidden="true">
        <img src="{{ $heroMediaUrl }}" alt="" class="h-full w-full object-cover object-center opacity-30" loading="eager" fetchpriority="high">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0b0e11]/35 via-[#0b0e11]/75 to-[#0b0e11]"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#0b0e11]/90 via-[#0b0e11]/35 to-[#0b0e11]/80"></div>
    </div>
@endif
