<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsSection;
use Illuminate\Support\Facades\Cache;

class CmsContentResolver
{
    public function bySlug(string $slug, ?string $locale = null): ?CmsPage
    {
        if (!config('cms.enabled')) return null;
        $locale ??= app()->getLocale() ?: config('cms.default_locale');

        return Cache::remember(self::cacheKey($slug, $locale), config('cms.cache_ttl'), fn () =>
            $this->publishedSnapshot(CmsPage::with('socialImage')->where('slug', $slug)->where('locale', $locale)->first())
        );
    }

    public function byRoute(string $routeName, ?string $locale = null): ?CmsPage
    {
        if (!config('cms.enabled')) return null;
        $locale ??= app()->getLocale() ?: config('cms.default_locale');

        return Cache::remember(self::routeCacheKey($routeName, $locale), config('cms.cache_ttl'), fn () =>
            $this->publishedSnapshot(CmsPage::with('socialImage')->where('route_name', $routeName)->where('locale', $locale)->first())
        );
    }

    private function publishedSnapshot(?CmsPage $page): ?CmsPage
    {
        if (! $page || $page->status === 'archived') return null;
        $revision = $page->revisions()->whereNotNull('published_at')->latest('revision_number')->first();
        if (! $revision) return null;

        $snapshot = $revision->snapshot;
        $page->forceFill($snapshot['page'] ?? []);
        $sections = collect($snapshot['sections'] ?? [])->where('is_enabled', true)->sortBy('sort_order')->map(function ($attributes) use ($page) {
            $section = new CmsSection($attributes);
            $section->setRelation('page', $page);
            return $section;
        })->values();
        $page->setRelation('enabledSections', $sections);
        return $page;
    }

    public static function cacheKey(string $slug, string $locale): string { return "cms.page.slug.$locale.$slug"; }
    public static function routeCacheKey(string $route, string $locale): string { return "cms.page.route.$locale.$route"; }
}
