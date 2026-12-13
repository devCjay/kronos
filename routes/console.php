<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\CmsPage;
use App\Models\Admin;
use App\Services\Cms\CmsPublishingService;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('cms:publish-scheduled', function (CmsPublishingService $publishing) {
    try {
        if (! Schema::hasTable('cms_pages')) { $this->comment('CMS tables are not installed; nothing to publish.'); return 0; }
    } catch (\Throwable $exception) {
        $this->warn('CMS scheduled publishing skipped: database is unavailable.');
        report($exception);
        return 0;
    }
    $count = 0;
    CmsPage::query()->where('status', 'scheduled')->whereNotNull('scheduled_at')->where('scheduled_at', '<=', now())
        ->with('sections')->chunkById(50, function ($pages) use ($publishing, &$count) {
            foreach ($pages as $page) {
                $actor = Admin::find($page->published_by ?: $page->updated_by) ?: Admin::query()->first();
                if (! $actor) { $this->warn("Skipped CMS page {$page->id}: no admin actor exists."); continue; }
                $publishing->publish($page, $actor, 'Scheduled publication');
                $count++;
            }
        });
    $this->info("Published {$count} scheduled CMS page(s).");
})->purpose('Publish due CMS pages');
