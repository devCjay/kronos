<?php

namespace App\Services\Cms;

use App\Models\Admin;
use App\Models\CmsPage;
use App\Models\CmsRevision;
use Illuminate\Support\Facades\DB;

class CmsRevisionService
{
    public function create(CmsPage $page, ?Admin $actor, ?string $summary = null, bool $published = false): CmsRevision
    {
        $page->loadMissing('sections');
        $nextNumber = ((int) $page->revisions()->lockForUpdate()->max('revision_number')) + 1;

        return $page->revisions()->create([
            'revision_number' => $nextNumber,
            'snapshot' => $this->snapshot($page),
            'change_summary' => $summary,
            'created_by' => $actor?->id,
            'published_at' => $published ? now() : null,
            'created_at' => now(),
        ]);
    }

    public function snapshot(CmsPage $page): array
    {
        return [
            'page' => $page->only([
                'title', 'slug', 'route_name', 'page_type', 'status', 'locale',
                'meta_title', 'meta_description', 'meta_keywords', 'social_title',
                'social_description', 'social_image_id', 'canonical_url',
                'robots_index', 'robots_follow', 'published_at', 'scheduled_at',
            ]),
            'sections' => $page->sections->map(fn ($section) => $section->only([
                'section_key', 'component_type', 'name', 'sort_order', 'is_enabled', 'content', 'settings',
            ]))->values()->all(),
            'captured_at' => now()->toIso8601String(),
        ];
    }

    public function restore(CmsRevision $revision, Admin $actor): CmsPage
    {
        return DB::transaction(function () use ($revision, $actor) {
            $page = $revision->page()->lockForUpdate()->firstOrFail();
            $snapshot = $revision->snapshot;
            $page->update(array_merge($snapshot['page'], [
                'status' => 'draft', 'published_at' => null, 'scheduled_at' => null,
                'updated_by' => $actor->id,
            ]));
            $page->sections()->delete();
            foreach ($snapshot['sections'] as $section) $page->sections()->create($section);
            $this->create($page->fresh('sections'), $actor, "Restored revision {$revision->revision_number}");
            return $page->fresh('sections');
        });
    }
}
