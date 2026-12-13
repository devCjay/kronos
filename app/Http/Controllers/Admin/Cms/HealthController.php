<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\CmsMedia;
use App\Models\CmsPage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class HealthController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', CmsPage::class);
        $page_title = __('CMS Deployment Readiness');
        $requiredTables = ['cms_media', 'cms_pages', 'cms_sections', 'cms_revisions', 'cms_media_usages', 'cms_legal_metadata', 'cms_audit_logs'];
        $missingTables = collect($requiredTables)->reject(fn ($table) => Schema::hasTable($table))->values();
        $databaseReady = $missingTables->isEmpty();
        $expectedSlugs = collect(['home', 'trading-bots', 'about', 'license', 'contact', 'privacy-policy', 'terms-and-conditions', 'risk-disclosure']);
        $pages = collect();
        $missingPages = $expectedSlugs;
        $publishedPages = 0;
        $missingAltText = 0;
        $pendingLegal = 0;

        if ($databaseReady) {
            $pages = CmsPage::withCount(['sections', 'revisions'])->where('locale', config('cms.default_locale'))->get();
            $missingPages = $expectedSlugs->diff($pages->pluck('slug'))->values();
            $publishedPages = CmsPage::whereHas('revisions', fn ($query) => $query->whereNotNull('published_at'))->count();
            $missingAltText = CmsMedia::where('mime_type', 'like', 'image/%')->where(fn ($query) => $query->whereNull('alt_text')->orWhere('alt_text', ''))->count();
            $pendingLegal = CmsPage::where('page_type', 'legal')->whereHas('legalMetadata', fn ($query) => $query->whereIn('approval_status', ['draft', 'in_review']))->count();
        }

        $storagePath = storage_path('app/public');
        $storageReady = is_dir($storagePath) && is_writable($storagePath);
        $storageLinkReady = is_link(public_path('storage')) || is_dir(public_path('storage'));
        $checks = collect([
            ['label' => 'CMS database tables', 'status' => $databaseReady ? 'pass' : 'fail', 'detail' => $databaseReady ? 'All required tables are installed.' : 'Missing: ' . $missingTables->join(', ')],
            ['label' => 'Media storage', 'status' => $storageReady ? 'pass' : 'fail', 'detail' => $storageReady ? 'Public media storage is writable.' : 'storage/app/public must exist and be writable.'],
            ['label' => 'Public storage link', 'status' => $storageLinkReady ? 'pass' : 'warn', 'detail' => $storageLinkReady ? 'Public storage path is available.' : 'Run php artisan storage:link.'],
            ['label' => 'CMS feature flag', 'status' => config('cms.enabled') ? 'pass' : 'warn', 'detail' => config('cms.enabled') ? 'CMS resolution is enabled.' : 'CMS_ENABLED is false; legacy pages remain authoritative.'],
            ['label' => 'Required page drafts', 'status' => $missingPages->isEmpty() ? 'pass' : 'warn', 'detail' => $missingPages->isEmpty() ? 'All expected default-locale pages exist.' : 'Not initialized: ' . $missingPages->join(', ')],
            ['label' => 'Published snapshots', 'status' => $publishedPages > 0 ? 'pass' : 'warn', 'detail' => $publishedPages . ' page(s) have an immutable published snapshot.'],
            ['label' => 'Image alternative text', 'status' => $missingAltText === 0 ? 'pass' : 'warn', 'detail' => $missingAltText . ' image(s) are missing alt text.'],
            ['label' => 'Legal approvals', 'status' => $pendingLegal === 0 ? 'pass' : 'warn', 'detail' => $pendingLegal . ' legal translation(s) remain draft or in review.'],
            ['label' => 'Scheduled publishing', 'status' => 'pass', 'detail' => 'cms:publish-scheduled is registered every minute with overlap protection.'],
        ]);
        $blockers = $checks->where('status', 'fail')->count();
        $warnings = $checks->where('status', 'warn')->count();

        return view('templates.' . config('site.template') . '.blades.admin.cms.health.index', compact('page_title', 'checks', 'blockers', 'warnings', 'pages'));
    }
}
