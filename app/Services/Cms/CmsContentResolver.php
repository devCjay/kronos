<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsSection;
use App\Models\CmsLegalMetadata;
use App\Models\CmsMedia;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class CmsContentResolver
{
    public function bySlug(string $slug, ?string $locale = null): ?CmsPage
    {
        if (! $this->isReady()) return null;
        $locale ??= app()->getLocale() ?: config('cms.default_locale');

        return Cache::remember(self::cacheKey($slug, $locale), config('cms.cache_ttl'), fn () =>
            $this->publishedSnapshot(CmsPage::with('socialImage')->where('slug', $slug)->where('locale', $locale)->first())
        );
    }

    public function byRoute(string $routeName, ?string $locale = null): ?CmsPage
    {
        if (! $this->isReady()) return null;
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
            $attributes['content'] = $this->resolveTokens($attributes['content'] ?? []);
            $section = new CmsSection($attributes);
            $section->setRelation('page', $page);
            return $section;
        })->values();
        $page->setRelation('enabledSections', $sections);
        if (! empty($snapshot['legal_metadata'])) {
            $metadata = new CmsLegalMetadata($snapshot['legal_metadata']);
            $metadata->setRelation('page', $page);
            $page->setRelation('legalMetadata', $metadata);
        }
        return $page;
    }

    public static function cacheKey(string $slug, string $locale): string { return "cms.page.slug.$locale.$slug"; }
    public static function routeCacheKey(string $route, string $locale): string { return "cms.page.route.$locale.$route"; }

    private function isReady(): bool
    {
        return config('cms.enabled')
            && Schema::hasTable('cms_pages')
            && Schema::hasTable('cms_revisions');
    }

    private function resolveTokens(array $content): array
    {
        array_walk_recursive($content, function (&$value) {
            if (is_string($value)) $value = str_replace(':site_name', (string) getSetting('name'), $value);
        });
        if (! empty($content['media_id']) && Schema::hasTable('cms_media')) {
            $media = CmsMedia::find($content['media_id']);
            if ($media && str_starts_with($media->mime_type, 'image/')) {
                $content['media_url'] = Storage::disk($media->disk)->url($media->path);
                $content['media_alt'] = $media->alt_text ?: $media->filename;
            }
        }
        return $content;
    }
}
