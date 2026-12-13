<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\CmsPage;
use App\Models\Admin;
use App\Services\Cms\CmsAuditService;
use App\Services\Cms\CmsPublishingService;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('cms:publish-scheduled', function (CmsPublishingService $publishing, CmsAuditService $audit) {
    try {
        if (! Schema::hasTable('cms_pages')) { $this->comment('CMS tables are not installed; nothing to publish.'); return 0; }
    } catch (\Throwable $exception) {
        $this->error('CMS scheduled publishing failed: database is unavailable.');
        report($exception);
        return 1;
    }

    $published = 0;
    $failed = 0;

    CmsPage::query()
        ->where('status', 'scheduled')
        ->whereNotNull('scheduled_at')
        ->where('scheduled_at', '<=', now())
        ->with('sections')
        ->chunkById(50, function ($pages) use ($publishing, $audit, &$published, &$failed) {
            foreach ($pages as $page) {
                $actor = Admin::find($page->published_by ?: $page->updated_by) ?: Admin::query()->first();
                if (! $actor) {
                    $this->error("Failed CMS page {$page->id}: no admin actor exists.");
                    $audit->record('page.publish_failed', null, $page, null, [
                        'from_status' => $page->status,
                        'to_status' => $page->status,
                        'change_summary' => 'Scheduled publication failed: no admin actor exists.',
                    ]);
                    $failed++;
                    continue;
                }

                try {
                    $publishing->publish($page, $actor, 'Scheduled publication');
                    $published++;
                } catch (\Throwable $exception) {
                    // Keep the page scheduled so the next run can retry it after
                    // the validation, storage, or database issue is resolved.
                    $this->error("Failed CMS page {$page->id}: {$exception->getMessage()}");
                    $audit->record('page.publish_failed', $actor, $page, null, [
                        'from_status' => $page->status,
                        'to_status' => $page->status,
                        'change_summary' => 'Scheduled publication failed and will be retried.',
                        'context' => ['exception' => $exception::class],
                    ]);
                    report($exception);
                    $failed++;
                }
            }
        });

    $this->info("Published {$published} scheduled CMS page(s); {$failed} failed.");

    return $failed === 0 ? 0 : 1;
})->purpose('Publish due CMS pages');
