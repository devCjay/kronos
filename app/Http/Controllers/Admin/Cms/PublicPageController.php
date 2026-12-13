<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Cms\UpdatePublicPageRequest;
use App\Http\Requests\Admin\Cms\ScheduleHomepageRequest;
use App\Models\CmsPage;
use App\Models\CmsRevision;
use App\Models\CmsMedia;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\CmsPublishingService;
use App\Services\Cms\CmsRevisionService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class PublicPageController extends Controller
{
    public function __construct(
        private readonly CmsPageService $pages,
        private readonly CmsPublishingService $publishing,
        private readonly CmsRevisionService $revisions,
    ) {}

    public function index()
    {
        Gate::authorize('viewAny', CmsPage::class);
        $page_title = __('Public Page CMS');
        $migrationReady = Schema::hasTable('cms_pages') && Schema::hasTable('cms_sections');
        $definitions = config('cms.public_pages', []);
        $records = $migrationReady ? CmsPage::whereIn('slug', array_keys($definitions))->get()->keyBy('slug') : collect();
        return view('templates.' . config('site.template') . '.blades.admin.cms.pages.index', compact('page_title', 'migrationReady', 'definitions', 'records'));
    }

    public function edit(Request $request, string $pageKey)
    {
        $definition = $this->definition($pageKey);
        abort_unless(Schema::hasTable('cms_pages') && Schema::hasTable('cms_sections'), 503, 'CMS migration required.');
        $page = $this->page($request, $pageKey, $definition);
        Gate::authorize('view', $page);
        $page_title = __($definition['title'] . ' CMS Editor');
        $currentLocale = $page->locale;
        $previewUrl = URL::temporarySignedRoute('admin.cms.pages.preview', now()->addMinutes(30), ['pageKey' => $pageKey, 'page' => $page->id]);
        $mediaAssets = Schema::hasTable('cms_media') ? CmsMedia::where('mime_type', 'like', 'image/%')->latest()->get() : collect();
        return view('templates.' . config('site.template') . '.blades.admin.cms.pages.edit', compact('page_title', 'page', 'pageKey', 'definition', 'currentLocale', 'previewUrl', 'mediaAssets'));
    }

    public function update(UpdatePublicPageRequest $request, string $pageKey)
    {
        $definition = $this->definition($pageKey);
        $page = $this->page($request, $pageKey, $definition);
        Gate::authorize('update', $page);
        if (! $page->updated_at->equalTo(Carbon::parse($request->validated('updated_at')))) {
            throw ValidationException::withMessages(['updated_at' => __('This draft changed after you opened it. Reload before saving.')]);
        }
        $sections = collect($request->validated('sections'))->sortBy('sort_order')->values()->map(function ($section, $index) {
            $section['sort_order'] = ($index + 1) * 10; $section['is_enabled'] = (bool) $section['is_enabled']; return $section;
        })->all();
        $this->pages->update($page, ['status' => 'draft', 'meta_title' => $request->validated('meta_title'), 'meta_description' => $request->validated('meta_description'), 'sections' => $sections], $request->user('admin'), $request->validated('change_summary') ?: "{$definition['title']} draft updated");
        return back()->with('success', __('Page draft saved. Existing public functionality was not changed.'));
    }

    public function publish(Request $request, string $pageKey)
    {
        $definition = $this->definition($pageKey);
        $page = $this->page($request, $pageKey, $definition);
        Gate::authorize('publish', $page);
        $validated = $request->validate([
            'change_summary' => ['required', 'string', 'min:5', 'max:191'],
        ]);

        $this->publishing->publish($page, $request->user('admin'), $validated['change_summary']);

        return back()->with('success', __('Published. The public site now uses this immutable revision when the CMS feature flag is enabled.'));
    }

    public function preview(string $pageKey, CmsPage $page)
    {
        $this->definition($pageKey);
        Gate::authorize('view', $page);
        abort_unless($page->slug === $pageKey, 404);
        $page->load('sections');
        return response()->view('templates.' . config('site.template') . '.blades.admin.cms.homepage.preview', compact('page'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function schedule(ScheduleHomepageRequest $request, string $pageKey)
    {
        $definition = $this->definition($pageKey);
        $page = $this->page($request, $pageKey, $definition);
        Gate::authorize('schedule', $page);
        $this->publishing->schedule($page, $request->user('admin'), Carbon::parse($request->validated('scheduled_at')));
        return back()->with('success', __('Page publication scheduled.'));
    }

    public function unpublish(Request $request, string $pageKey)
    {
        $definition = $this->definition($pageKey);
        $page = $this->page($request, $pageKey, $definition);
        Gate::authorize('publish', $page);
        $this->publishing->unpublish($page, $request->user('admin'));
        return back()->with('success', __('CMS content unpublished. The legacy page remains available.'));
    }

    public function compare(Request $request, string $pageKey, CmsRevision $revision)
    {
        $definition = $this->definition($pageKey);
        $page = $this->page($request, $pageKey, $definition);
        Gate::authorize('view', $page);
        abort_unless($revision->cms_page_id === $page->id, 404);
        $current = $this->revisions->snapshot($page);
        $page_title = __('Compare :page Revision', ['page' => $definition['title']]);
        return view('templates.' . config('site.template') . '.blades.admin.cms.pages.compare', compact('page_title', 'page', 'pageKey', 'revision', 'current'));
    }

    public function restore(Request $request, string $pageKey, CmsRevision $revision)
    {
        $definition = $this->definition($pageKey);
        $page = $this->page($request, $pageKey, $definition);
        Gate::authorize('restore', $page);
        abort_unless($revision->cms_page_id === $page->id, 404);
        $this->revisions->restore($revision, $request->user('admin'));
        return redirect()->route('admin.cms.pages.edit', ['pageKey' => $pageKey, 'locale' => $page->locale])
            ->with('success', __('Revision restored into a new draft. Published content was not changed.'));
    }

    private function definition(string $pageKey): array
    {
        $definition = config("cms.public_pages.$pageKey"); abort_unless(is_array($definition), 404); return $definition;
    }

    private function page(Request $request, string $key, array $definition): CmsPage
    {
        $actor = $request->user('admin');
        $locale = (string) $request->query('locale', $request->session()->get('cms_editor_locale', config('cms.default_locale')));
        if (! array_key_exists($locale, config('languages', []))) $locale = config('cms.default_locale');
        $request->session()->put('cms_editor_locale', $locale);
        $page = CmsPage::firstOrCreate(['slug' => $key, 'locale' => $locale], ['title' => $definition['title'], 'route_name' => $definition['route_name'], 'page_type' => 'standard', 'status' => 'draft', 'robots_index' => true, 'robots_follow' => true, 'created_by' => $actor->id, 'updated_by' => $actor->id]);
        foreach ($definition['sections'] as $sectionKey => $section) {
            $page->sections()->firstOrCreate(['section_key' => $sectionKey], ['component_type' => $section['type'], 'name' => $section['name'], 'sort_order' => $page->sections()->count() * 10 + 10, 'is_enabled' => true, 'content' => $section['content'], 'settings' => ['preset' => 'default']]);
        }
        return $page->fresh(['sections', 'revisions']);
    }
}
