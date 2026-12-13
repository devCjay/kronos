<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use Illuminate\Support\Facades\Cache;

class CmsContentResolver
{
    public function bySlug(string $slug, ?string $locale = null): ?CmsPage
    {
        if (!config('cms.enabled')) return null;
        $locale ??= app()->getLocale() ?: config('cms.default_locale');

        return Cache::remember(self::cacheKey($slug, $locale), config('cms.cache_ttl'), fn () =>
            CmsPage::published()->with(['enabledSections', 'socialImage'])->where('slug', $slug)->where('locale', $locale)->first()
        );
    }

    public function byRoute(string $routeName, ?string $locale = null): ?CmsPage
    {
        if (!config('cms.enabled')) return null;
        $locale ??= app()->getLocale() ?: config('cms.default_locale');

        return Cache::remember(self::routeCacheKey($routeName, $locale), config('cms.cache_ttl'), fn () =>
            CmsPage::published()->with(['enabledSections', 'socialImage'])->where('route_name', $routeName)->where('locale', $locale)->first()
        );
    }

    public static function cacheKey(string $slug, string $locale): string { return "cms.page.slug.$locale.$slug"; }
    public static function routeCacheKey(string $route, string $locale): string { return "cms.page.route.$locale.$route"; }
}
