<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Cms\UpdateHomepageRequest;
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

class HomepageController extends Controller
{
    public function __construct(
        private readonly CmsPageService $pages,
        private readonly CmsPublishingService $publishing,
        private readonly CmsRevisionService $revisions,
    ) {}

    public function edit(Request $request)
    {
        Gate::authorize('viewAny', CmsPage::class);
        $page_title = __('Homepage CMS Editor');
        $migrationReady = Schema::hasTable('cms_pages') && Schema::hasTable('cms_sections');
        $page = null;

        if ($migrationReady) {
            $page = $this->homepage($request);
        }
        $previewUrl = $page ? URL::temporarySignedRoute('admin.cms.homepage.preview', now()->addMinutes(30), ['page' => $page->id]) : null;
        $currentLocale = $page?->locale ?? config('cms.default_locale');
        $mediaAssets = $migrationReady && Schema::hasTable('cms_media') ? CmsMedia::where('mime_type', 'like', 'image/%')->latest()->get() : collect();
        return view('templates.' . config('site.template') . '.blades.admin.cms.homepage.edit', compact('page_title', 'migrationReady', 'page', 'previewUrl', 'currentLocale', 'mediaAssets'));
    }

    public function update(UpdateHomepageRequest $request)
    {
        $page = $this->homepage($request);
        Gate::authorize('update', $page);
        if (! $page->updated_at->equalTo(Carbon::parse($request->validated('updated_at')))) {
            throw ValidationException::withMessages(['updated_at' => __('This draft changed after you opened it. Reload the editor before saving.')]);
        }

        $sections = collect($request->validated('sections'))->sortBy('sort_order')->values()->map(function ($section, $position) {
            $section['sort_order'] = ($position + 1) * 10;
            $section['is_enabled'] = (bool) $section['is_enabled'];
            return $section;
        })->all();

        $this->pages->update($page, ['status' => 'draft', 'sections' => $sections], $request->user('admin'), $request->validated('change_summary') ?: 'Homepage draft updated');
        return back()->with('success', __('Homepage draft saved. The live homepage was not changed.'));
    }

    public function reset(Request $request)
    {
        $page = $this->homepage($request);
        Gate::authorize('update', $page);
        $this->pages->update($page, ['status' => 'draft', 'sections' => $this->defaultSections()], $request->user('admin'), 'Homepage reset to approved defaults');
        return back()->with('success', __('Homepage draft reset to defaults. The live homepage was not changed.'));
    }

    public function preview(Request $request, CmsPage $page)
    {
        Gate::authorize('view', $page);
        abort_unless($page->slug === 'home', 404);
        $page->load('sections');
        return response()->view('templates.' . config('site.template') . '.blades.admin.cms.homepage.preview', compact('page'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function publish(Request $request)
    {
        $page = $this->homepage($request);
        Gate::authorize('publish', $page);
        $summary = trim((string) $request->input('change_summary', ''));
        $this->publishing->publish($page, $request->user('admin'), $summary ?: 'Homepage published');
        return back()->with('success', __('Homepage CMS content published. CMS rendering becomes public only when CMS_ENABLED is enabled.'));
    }

    public function schedule(ScheduleHomepageRequest $request)
    {
        $page = $this->homepage($request);
        Gate::authorize('schedule', $page);
        $this->publishing->schedule($page, $request->user('admin'), Carbon::parse($request->validated('scheduled_at')));
        return back()->with('success', __('Homepage publication scheduled.'));
    }

    public function unpublish(Request $request)
    {
        $page = $this->homepage($request);
        Gate::authorize('publish', $page);
        $this->publishing->unpublish($page, $request->user('admin'));
        return back()->with('success', __('Homepage CMS content returned to draft.'));
    }

    public function compare(Request $request, CmsRevision $revision)
    {
        $page = $this->homepage($request);
        Gate::authorize('view', $page);
        abort_unless($revision->cms_page_id === $page->id, 404);
        $current = $this->revisions->snapshot($page);
        $page_title = __('Compare Homepage Revision');
        return view('templates.' . config('site.template') . '.blades.admin.cms.homepage.compare', compact('page_title', 'page', 'revision', 'current'));
    }

    public function restore(Request $request, CmsRevision $revision)
    {
        $page = $this->homepage($request);
        Gate::authorize('restore', $page);
        abort_unless($revision->cms_page_id === $page->id, 404);
        $this->revisions->restore($revision, $request->user('admin'));
        return redirect()->route('admin.cms.homepage.edit')->with('success', __('Revision restored into a new draft. The live homepage was not changed.'));
    }

    private function homepage(Request $request): CmsPage
    {
        $actor = $request->user('admin');
        $page = CmsPage::firstOrCreate(
            ['slug' => 'home', 'locale' => $this->editorLocale($request)],
            ['title' => 'Homepage', 'route_name' => 'home', 'page_type' => 'home', 'status' => 'draft', 'robots_index' => true, 'robots_follow' => true, 'created_by' => $actor->id, 'updated_by' => $actor->id]
        );
        foreach ($this->defaultSections() as $section) {
            $page->sections()->firstOrCreate(['section_key' => $section['section_key']], $section);
        }
        return $page->fresh(['sections', 'revisions']);
    }

    private function defaultSections(): array
    {
        $sections = [];
        foreach (config('cms.homepage_sections', []) as $key => $definition) {
            $sections[] = ['section_key' => $key, 'component_type' => $definition['component_type'], 'name' => $definition['name'], 'sort_order' => count($sections) * 10 + 10, 'is_enabled' => true, 'content' => $definition['content'], 'settings' => $definition['settings']];
        }
        return $sections;
    }
    private function editorLocale(Request $request): string
    {
        $locale=(string)$request->query('locale',$request->session()->get('cms_editor_locale',config('cms.default_locale')));
        if(!array_key_exists($locale,config('languages',[])))$locale=config('cms.default_locale');
        $request->session()->put('cms_editor_locale',$locale); return $locale;
    }
}
