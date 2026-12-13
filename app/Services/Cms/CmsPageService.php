<?php

namespace App\Services\Cms;

use App\Models\Admin;
use App\Models\CmsPage;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CmsPageService
{
    public function __construct(private readonly CmsRevisionService $revisions, private readonly CmsAuditService $audit) {}

    public function create(array $data, Admin $actor): CmsPage
    {
        return DB::transaction(function () use ($data, $actor) {
            $sections = Arr::pull($data, 'sections', []);
            $page = CmsPage::create($data + ['created_by' => $actor->id, 'updated_by' => $actor->id]);
            $this->syncSections($page, $sections);
            $revision = $this->revisions->create($page->fresh('sections'), $actor, 'Initial draft');
            $this->audit->record('page.created', $actor, $page, $revision, ['to_status' => $page->status, 'change_summary' => 'Initial draft']);
            return $page->fresh('sections');
        });
    }

    public function update(CmsPage $page, array $data, Admin $actor, ?string $summary = null): CmsPage
    {
        return DB::transaction(function () use ($page, $data, $actor, $summary) {
            $sections = Arr::pull($data, 'sections', null);
            $fromStatus = $page->status;
            $page->update($data + ['updated_by' => $actor->id]);
            if (is_array($sections)) $this->syncSections($page, $sections);
            $revision = $this->revisions->create($page->fresh('sections'), $actor, $summary ?? 'Updated draft');
            $this->audit->record('draft.updated', $actor, $page, $revision, ['from_status' => $fromStatus, 'to_status' => $page->status, 'change_summary' => $summary ?? 'Updated draft']);
            return $page->fresh('sections');
        });
    }

    private function syncSections(CmsPage $page, array $sections): void
    {
        $allowed = array_keys(config('cms.components', []));
        foreach ($sections as $position => $section) {
            if (!in_array($section['component_type'] ?? null, $allowed, true)) {
                throw ValidationException::withMessages(['sections' => 'Unsupported CMS component type.']);
            }
            $page->sections()->updateOrCreate(
                ['section_key' => $section['section_key']],
                Arr::only($section + ['sort_order' => $position], ['component_type', 'name', 'sort_order', 'is_enabled', 'content', 'settings'])
            );
        }
    }
}
