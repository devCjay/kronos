<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Services\Cms\CmsPageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class LegalPageController extends Controller
{
    private const DOCS = [
        'privacy-policy' => ['Privacy Policy', 'privacy-policy'],
        'terms-and-conditions' => ['Terms & Conditions', 'terms-and-conditions'],
        'risk-disclosure' => ['Risk Disclosure', 'risk-disclosure'],
    ];

    public function __construct(private readonly CmsPageService $pages) {}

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
        return view('templates.' . config('site.template') . '.blades.admin.cms.legal.edit', compact('page_title', 'page', 'key', 'currentLocale'));
    }

    public function update(Request $request, string $key)
    {
        $page = $this->page($request, $key);
        Gate::authorize('update', $page);
        $validated = $request->validate([
            'document_version' => ['required', 'string', 'max:30'], 'effective_date' => ['required', 'date'],
            'heading' => ['required', 'string', 'max:191'], 'body' => ['required', 'string', 'max:50000'],
            'change_summary' => ['required', 'string', 'min:10', 'max:191'],
        ]);
        $this->pages->update($page, ['status' => 'draft', 'sections' => [[
            'section_key' => 'document', 'component_type' => 'rich_text', 'name' => 'Legal Document', 'sort_order' => 10,
            'is_enabled' => true, 'content' => ['heading' => $validated['heading'], 'body' => $validated['body']], 'settings' => ['preset' => 'default'],
        ]]], $request->user('admin'), $validated['change_summary']);
        $page->legalMetadata()->update(['document_version' => $validated['document_version'], 'effective_date' => $validated['effective_date'], 'approval_status' => 'in_review', 'approved_by' => null, 'approved_at' => null]);
        return back()->with('success', __('Legal draft saved and submitted for approval.'));
    }

    public function approve(Request $request, string $key)
    {
        $page = $this->page($request, $key);
        Gate::authorize('publish', $page);
        $validated = $request->validate(['approval_note' => ['required', 'string', 'min:10', 'max:1000']]);
        $page->legalMetadata()->update(['approval_status' => 'approved', 'approved_by' => $request->user('admin')->id, 'approved_at' => now(), 'approval_note' => $validated['approval_note']]);
        return back()->with('success', __('Legal document approved.'));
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
