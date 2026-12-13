<?php

namespace App\Services\Cms;

use App\Models\Admin;
use App\Models\CmsPage;
use App\Models\CmsRevision;
use Illuminate\Support\Facades\DB;

class CmsRevisionService
{
    public function __construct(private readonly CmsAuditService $audit) {}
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
        $page->loadMissing('legalMetadata');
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
            'legal_metadata' => $page->legalMetadata?->only(['document_version', 'effective_date', 'approval_status', 'approved_by', 'approved_at', 'approval_note']),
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
            if ($page->page_type === 'legal' && ! empty($snapshot['legal_metadata'])) {
                $page->legalMetadata()->updateOrCreate([], [
                    'document_version' => $snapshot['legal_metadata']['document_version'] ?? '1.0',
                    'effective_date' => $snapshot['legal_metadata']['effective_date'] ?? now()->toDateString(),
                    'approval_status' => 'in_review',
                    'approved_by' => null,
                    'approved_at' => null,
                    'approval_note' => null,
                ]);
            }
            $newRevision = $this->create($page->fresh('sections'), $actor, "Restored revision {$revision->revision_number}");
            $this->audit->record('revision.restored', $actor, $page, $newRevision, ['from_status' => $snapshot['page']['status'] ?? null, 'to_status' => 'draft', 'change_summary' => "Restored revision {$revision->revision_number}", 'context' => ['source_revision_id' => $revision->id, 'source_revision_number' => $revision->revision_number]]);
            return $page->fresh('sections');
        });
    }
}
