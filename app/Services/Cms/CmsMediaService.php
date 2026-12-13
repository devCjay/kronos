<?php

namespace App\Services\Cms;

use App\Models\Admin;
use App\Models\CmsMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CmsMediaService
{
    public function store(UploadedFile $file, Admin $actor, array $metadata = [], string $disk = 'public'): CmsMedia
    {
        $checksum = hash_file('sha256', $file->getRealPath());
        $dimensions = @getimagesize($file->getRealPath()) ?: [null, null];
        $path = $file->store('cms/' . now()->format('Y/m'), $disk);

        return CmsMedia::create([
            'disk' => $disk, 'path' => $path, 'filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'extension' => $file->extension(), 'size' => $file->getSize(),
            'width' => $dimensions[0], 'height' => $dimensions[1],
            'alt_text' => $metadata['alt_text'] ?? null, 'caption' => $metadata['caption'] ?? null,
            'checksum' => $checksum, 'uploaded_by' => $actor->id,
        ]);
    }

    public function delete(CmsMedia $media): void
    {
        if ($media->usages()->exists() || $media->socialPages()->exists()) {
            throw ValidationException::withMessages(['media' => 'This asset is still used by CMS content.']);
        }

        DB::transaction(function () use ($media) {
            Storage::disk($media->disk)->delete($media->path);
            $media->delete();
        });
    }
}
