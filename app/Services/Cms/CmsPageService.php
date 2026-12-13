<?php

namespace App\Services\Cms;

use App\Models\Admin;
use App\Models\CmsPage;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CmsPageService
{
    public function __construct(private readonly CmsRevisionService $revisions) {}

    public function create(array $data, Admin $actor): CmsPage
    {
        return DB::transaction(function () use ($data, $actor) {
            $sections = Arr::pull($data, 'sections', []);
            $page = CmsPage::create($data + ['created_by' => $actor->id, 'updated_by' => $actor->id]);
            $this->syncSections($page, $sections);
            $this->revisions->create($page->fresh('sections'), $actor, 'Initial draft');
            return $page->fresh('sections');
        });
    }

    public function update(CmsPage $page, array $data, Admin $actor, ?string $summary = null): CmsPage
    {
        return DB::transaction(function () use ($page, $data, $actor, $summary) {
            $sections = Arr::pull($data, 'sections', null);
            $page->update($data + ['updated_by' => $actor->id]);
            if (is_array($sections)) $this->syncSections($page, $sections);
            $this->revisions->create($page->fresh('sections'), $actor, $summary ?? 'Updated draft');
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
