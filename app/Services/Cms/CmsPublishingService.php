<?php

namespace App\Services\Cms;

use App\Models\Admin;
use App\Models\CmsPage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CmsPublishingService
{
    public function __construct(private readonly CmsRevisionService $revisions, private readonly CmsAuditService $audit, private readonly CmsEditorialValidator $validator) {}

    public function publish(CmsPage $page, Admin $actor, ?string $summary = null): CmsPage
    {
        $this->validator->assertPageValid($page);
        return DB::transaction(function () use ($page, $actor, $summary) {
            $lockedPage = CmsPage::query()->lockForUpdate()->findOrFail($page->id);
            $lockedPage->load('sections');
            $fromStatus = $lockedPage->status;

            $lockedPage->update([
                'status' => 'published',
                'published_at' => now(),
                'scheduled_at' => null,
                'published_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);

            $revision = $this->revisions->create($lockedPage->fresh('sections'), $actor, $summary ?? 'Published page', true);
            $this->audit->record('page.published', $actor, $lockedPage, $revision, ['from_status' => $fromStatus, 'to_status' => 'published', 'change_summary' => $summary ?? 'Published page']);
            $this->forget($lockedPage);

            Log::info('CMS page published', ['page_id' => $lockedPage->id, 'admin_id' => $actor->id]);

            return $lockedPage->fresh('sections');
        });
    }

    public function schedule(CmsPage $page, Admin $actor, \DateTimeInterface $when): CmsPage
    {
        $this->validator->assertPageValid($page);
        $fromStatus = $page->status;
        $page->update(['status' => 'scheduled', 'scheduled_at' => $when, 'published_by' => $actor->id, 'updated_by' => $actor->id]);
        $this->audit->record('page.scheduled', $actor, $page, null, ['from_status' => $fromStatus, 'to_status' => 'scheduled', 'context' => ['scheduled_at' => $when->format(DATE_ATOM)]]);
        $this->forget($page);
        return $page->fresh();
    }

    public function unpublish(CmsPage $page, Admin $actor): CmsPage
    {
        return DB::transaction(function () use ($page, $actor) {
            $fromStatus = $page->status;
            $page->update(['status' => 'archived', 'published_at' => null, 'scheduled_at' => null, 'updated_by' => $actor->id]);
            $revision = $this->revisions->create($page->fresh('sections'), $actor, 'Page unpublished');
            $this->audit->record('page.unpublished', $actor, $page, $revision, ['from_status' => $fromStatus, 'to_status' => 'archived', 'change_summary' => 'Page unpublished']);
            $this->forget($page);
            Log::info('CMS page unpublished', ['page_id' => $page->id, 'admin_id' => $actor->id]);
            return $page->fresh('sections');
        });
    }

    public function forget(CmsPage $page): void
    {
        Cache::forget(CmsContentResolver::cacheKey($page->slug, $page->locale));
        if ($page->route_name) Cache::forget(CmsContentResolver::routeCacheKey($page->route_name, $page->locale));
    }
}
