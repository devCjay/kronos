<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\CmsMedia;
use App\Services\Cms\CmsMediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class MediaController extends Controller
{
    public function __construct(private readonly CmsMediaService $mediaService) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', CmsMedia::class);
        $page_title = __('CMS Media Library');
        $migrationReady = Schema::hasTable('cms_media');
        $media = collect();

        if ($migrationReady) {
            $query = CmsMedia::query()->withCount(['usages', 'socialPages'])->latest();
            if ($request->filled('search')) {
                $term = $request->string('search')->trim();
                $query->where(fn ($q) => $q->where('filename', 'like', "%{$term}%")
                    ->orWhere('alt_text', 'like', "%{$term}%")
                    ->orWhere('caption', 'like', "%{$term}%"));
            }
            if ($request->type === 'image') $query->where('mime_type', 'like', 'image/%');
            if ($request->type === 'video') $query->where('mime_type', 'like', 'video/%');
            if ($request->type === 'document') $query->where('mime_type', 'not like', 'image/%')->where('mime_type', 'not like', 'video/%');
            $media = $query->paginate(getSetting('pagination', 15))->withQueryString();
        }

        return view('templates.' . config('site.template') . '.blades.admin.cms.media.index', compact('page_title', 'migrationReady', 'media'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', CmsMedia::class);
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,gif,webp,avif,pdf,mp4,webm', 'max:51200'],
            'alt_text' => ['nullable', 'string', 'max:191'],
            'caption' => ['nullable', 'string', 'max:1000'],
        ]);
        $this->mediaService->store($request->file('file'), $request->user('admin'), $validated);
        return back()->with('success', __('Media uploaded successfully.'));
    }

    public function update(Request $request, CmsMedia $media)
    {
        Gate::authorize('update', $media);
        $validated = $request->validate(['alt_text' => ['nullable', 'string', 'max:191'], 'caption' => ['nullable', 'string', 'max:1000']]);
        $this->mediaService->update($media, $validated, $request->user('admin'));
        return back()->with('success', __('Media details updated.'));
    }

    public function replace(Request $request, CmsMedia $media)
    {
        Gate::authorize('update', $media);
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,gif,webp,avif,pdf,mp4,webm', 'max:51200'],
            'alt_text' => ['nullable', 'string', 'max:191'], 'caption' => ['nullable', 'string', 'max:1000'],
        ]);
        $this->mediaService->replace($media, $request->file('file'), $request->user('admin'), $validated);
        return back()->with('success', __('Media file replaced without changing its CMS references.'));
    }

    public function destroy(Request $request, CmsMedia $media)
    {
        Gate::authorize('delete', $media);
        $this->mediaService->delete($media, $request->user('admin'));
        return back()->with('success', __('Media deleted successfully.'));
    }
}
