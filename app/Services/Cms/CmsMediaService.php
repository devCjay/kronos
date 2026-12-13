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
    public function __construct(private readonly CmsAuditService $audit) {}

    public function store(UploadedFile $file, Admin $actor, array $metadata = [], string $disk = 'public', bool $writeAudit = true): CmsMedia
    {
        $checksum = hash_file('sha256', $file->getRealPath());
        $dimensions = @getimagesize($file->getRealPath()) ?: [null, null];
        $path = $file->store('cms/' . now()->format('Y/m'), $disk);

        $media = CmsMedia::create([
            'disk' => $disk, 'path' => $path, 'filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'extension' => $file->extension(), 'size' => $file->getSize(),
            'width' => $dimensions[0], 'height' => $dimensions[1],
            'alt_text' => $metadata['alt_text'] ?? null, 'caption' => $metadata['caption'] ?? null,
            'checksum' => $checksum, 'uploaded_by' => $actor->id,
        ]);
        if ($writeAudit) $this->audit->record('media.uploaded', $actor, null, null, ['context' => ['media_id' => $media->id, 'filename' => $media->filename, 'mime_type' => $media->mime_type, 'size' => $media->size]]);
        return $media;
    }

    public function update(CmsMedia $media, array $metadata, Admin $actor): CmsMedia
    {
        $media->update([
            'alt_text' => array_key_exists('alt_text', $metadata) ? $metadata['alt_text'] : $media->alt_text,
            'caption' => array_key_exists('caption', $metadata) ? $metadata['caption'] : $media->caption,
        ]);
        $this->audit->record('media.metadata_updated', $actor, null, null, ['context' => ['media_id' => $media->id, 'filename' => $media->filename]]);
        return $media->fresh();
    }

    public function replace(CmsMedia $media, UploadedFile $file, Admin $actor, array $metadata = []): CmsMedia
    {
        $metadata = [
            'alt_text' => array_key_exists('alt_text', $metadata) ? $metadata['alt_text'] : $media->alt_text,
            'caption' => array_key_exists('caption', $metadata) ? $metadata['caption'] : $media->caption,
        ];
        $replacement = $this->store($file, $actor, $metadata, $media->disk, false);
        $oldPath = $media->path;

        try {
            DB::transaction(function () use ($media, $replacement) {
                $media->update($replacement->only([
                    'path', 'filename', 'mime_type', 'extension', 'size', 'width', 'height',
                    'alt_text', 'caption', 'checksum', 'uploaded_by',
                ]));
                $replacement->forceDelete();
            });
        } catch (\Throwable $exception) {
            Storage::disk($replacement->disk)->delete($replacement->path);
            throw $exception;
        }

        Storage::disk($media->disk)->delete($oldPath);
        $this->audit->record('media.replaced', $actor, null, null, ['context' => ['media_id' => $media->id, 'filename' => $media->filename]]);
        return $media->fresh();
    }

    public function delete(CmsMedia $media, Admin $actor): void
    {
        if ($media->usages()->exists() || $media->socialPages()->exists()) {
            throw ValidationException::withMessages(['media' => 'This asset is still used by CMS content.']);
        }

        $context = ['media_id' => $media->id, 'filename' => $media->filename];
        DB::transaction(function () use ($media) {
            Storage::disk($media->disk)->delete($media->path);
            $media->delete();
        });
        $this->audit->record('media.deleted', $actor, null, null, ['context' => $context]);
    }
}
