<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Models\CmsRevision;
use App\Http\Requests\Admin\Cms\ScheduleHomepageRequest;
use App\Http\Requests\Admin\Cms\UpdateLegalPageRequest;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\CmsPublishingService;
use App\Services\Cms\CmsAuditService;
use App\Services\Cms\CmsRevisionService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

class LegalPageController extends Controller
{
    private const DOCS = [
        'privacy-policy' => ['Privacy Policy', 'privacy-policy'],
        'terms-and-conditions' => ['Terms & Conditions', 'terms-and-conditions'],
        'risk-disclosure' => ['Risk Disclosure', 'risk-disclosure'],
    ];

    public function __construct(private readonly CmsPageService $pages, private readonly CmsPublishingService $publishing, private readonly CmsAuditService $audit, private readonly CmsRevisionService $revisions) {}

    public function index()
    {
        Gate::authorize('viewAny', CmsPage::class);
        $page_title = __('Legal CMS');
        $ready = Schema::hasTable('cms_legal_metadata');
        $pages = $ready ? CmsPage::with('legalMetadata')->whereIn('slug', array_keys(self::DOCS))->get()->keyBy('slug') : collect();
        return view('templates.' . config('site.template') . '.blades.admin.cms.legal.index', compact('page_title', 'ready', 'pages'));
    }

    public function edit(Request $request, string $key)
    {
        abort_unless(isset(self::DOCS[$key]), 404);
        abort_unless(Schema::hasTable('cms_legal_metadata'), 503);
        $page = $this->page($request, $key);
        Gate::authorize('update', $page);
        $page_title = __(self::DOCS[$key][0] . ' Legal Editor');
        $currentLocale = $page->locale;
        $previewUrl = URL::temporarySignedRoute('admin.cms.legal.preview', now()->addMinutes(30), ['key' => $key, 'page' => $page->id]);
        return view('templates.' . config('site.template') . '.blades.admin.cms.legal.edit', compact('page_title', 'page', 'key', 'currentLocale', 'previewUrl'));
    }

    public function update(UpdateLegalPageRequest $request, string $key)
    {
        $page = $this->page($request, $key);
        Gate::authorize('update', $page);
        $validated = $request->validated();
        $page->legalMetadata()->update(['document_version' => $validated['document_version'], 'effective_date' => $validated['effective_date'], 'approval_status' => 'in_review', 'approved_by' => null, 'approved_at' => null, 'approval_note' => null]);
        $this->pages->update($page, ['status' => 'draft', 'sections' => [[
            'section_key' => 'document', 'component_type' => 'rich_text', 'name' => 'Legal Document', 'sort_order' => 10,
            'is_enabled' => true, 'content' => ['heading' => $validated['heading'], 'body' => $validated['body']], 'settings' => ['preset' => 'default'],
        ]]], $request->user('admin'), $validated['change_summary']);
        return back()->with('success', __('Legal draft saved and submitted for approval.'));
    }

    public function approve(Request $request, string $key)
    {
        $page = $this->page($request, $key);
        Gate::authorize('approveLegal', $page);
        $validated = $request->validate(['approval_note' => ['required', 'string', 'min:10', 'max:1000']]);
        $page->legalMetadata()->update(['approval_status' => 'approved', 'approved_by' => $request->user('admin')->id, 'approved_at' => now(), 'approval_note' => $validated['approval_note']]);
        $this->audit->record('legal.approved', $request->user('admin'), $page, null, ['change_summary' => $validated['approval_note'], 'context' => ['document_version' => $page->legalMetadata->document_version]]);
        return back()->with('success', __('Legal document approved.'));
    }

    public function publish(Request $request, string $key)
    {
        $page = $this->page($request, $key);
        Gate::authorize('publish', $page);
        abort_unless($page->legalMetadata->approval_status === 'approved', 422, 'Legal document must be approved before publication.');
        $validated = $request->validate(['change_summary' => ['required', 'string', 'min:10', 'max:191']]);
        $this->publishing->publish($page, $request->user('admin'), $validated['change_summary']);
        return back()->with('success', __('Approved legal document published. Public rendering still follows CMS_ENABLED.'));
    }

    public function preview(string $key, CmsPage $page)
    {
        abort_unless(isset(self::DOCS[$key]) && $page->slug === $key && $page->page_type === 'legal', 404);
        Gate::authorize('view', $page);
        $page->load(['sections', 'legalMetadata']);
        $section = $page->sections->first();
        return response()->view('templates.' . config('site.template') . '.blades.admin.cms.legal.preview', compact('page', 'section'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function schedule(ScheduleHomepageRequest $request, string $key)
    {
        $page = $this->page($request, $key);
        Gate::authorize('schedule', $page);
        abort_unless($page->legalMetadata->approval_status === 'approved', 422, 'Legal document must be approved before scheduling.');
        $this->publishing->schedule($page, $request->user('admin'), Carbon::parse($request->validated('scheduled_at')));
        return back()->with('success', __('Approved legal document scheduled for publication.'));
    }

    public function unpublish(Request $request, string $key)
    {
        $page = $this->page($request, $key);
        Gate::authorize('publish', $page);
        $this->publishing->unpublish($page, $request->user('admin'));
        return back()->with('success', __('Legal CMS document unpublished. The legacy legal page remains available.'));
    }

    public function compare(Request $request, string $key, CmsRevision $revision)
    {
        $page = $this->page($request, $key);
        Gate::authorize('view', $page);
        abort_unless($revision->cms_page_id === $page->id, 404);
        $current = $this->revisions->snapshot($page);
        $page_title = __('Compare Legal Revision');
        return view('templates.' . config('site.template') . '.blades.admin.cms.legal.compare', compact('page_title', 'page', 'key', 'revision', 'current'));
    }

    public function restore(Request $request, string $key, CmsRevision $revision)
    {
        $page = $this->page($request, $key);
        Gate::authorize('restore', $page);
        abort_unless($revision->cms_page_id === $page->id, 404);
        $this->revisions->restore($revision, $request->user('admin'));
        return redirect()->route('admin.cms.legal.edit', ['key' => $key, 'locale' => $page->locale])
            ->with('success', __('Legal revision restored into a new draft and requires fresh approval.'));
    }

    private function page(Request $request, string $key): CmsPage
    {
        abort_unless(isset(self::DOCS[$key]), 404);
        [$title, $route] = self::DOCS[$key];
        $actor = $request->user('admin');
        $locale = (string) $request->query('locale', $request->session()->get('cms_editor_locale', config('cms.default_locale')));
        if (! array_key_exists($locale, config('languages', []))) $locale = config('cms.default_locale');
        $request->session()->put('cms_editor_locale', $locale);
        $page = CmsPage::firstOrCreate(['slug' => $key, 'locale' => $locale], ['title' => $title, 'route_name' => $route, 'page_type' => 'legal', 'status' => 'draft', 'created_by' => $actor->id, 'updated_by' => $actor->id]);
        $page->sections()->firstOrCreate(['section_key' => 'document'], ['component_type' => 'rich_text', 'name' => 'Legal Document', 'sort_order' => 10, 'is_enabled' => true, 'content' => ['heading' => $title, 'body' => ''], 'settings' => ['preset' => 'default']]);
        $page->legalMetadata()->firstOrCreate([], ['document_version' => '1.0', 'effective_date' => now()->toDateString(), 'approval_status' => 'draft']);
        return $page->fresh(['sections', 'legalMetadata', 'revisions']);
    }
}
