<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsMedia;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CmsEditorialValidator
{
    private const UNSAFE = '/<\?php|@(?:php|endphp|include|extends|section|yield)|\{!!|\{\{|<\s*script\b|\bon\w+\s*=|javascript\s*:|data\s*:\s*text\/html/i';
    private const ALLOWED_PLACEHOLDERS = ['site_name'];

    public function validateSections(array $sections, array $definitions): array
    {
        $errors = [];
        foreach (array_values($sections) as $index => $section) {
            $key = (string) ($section['section_key'] ?? '');
            $definition = $definitions[$key] ?? null;
            if (! $definition) continue;
            $expected = $definition['content'] ?? [];
            if (($section['component_type'] ?? null) === 'hero') $expected = ['media_id' => null] + $expected;
            $content = $section['content'] ?? [];
            foreach (array_diff(array_keys($content), array_keys($expected)) as $field) {
                $errors["sections.$index.content.$field"][] = __('This field is not allowed for the selected component.');
            }
            foreach (array_keys($expected) as $field) {
                if (! array_key_exists($field, $content)) {
                    $errors["sections.$index.content.$field"][] = __('This component field is required.');
                    continue;
                }
                $this->validateValue($errors, "sections.$index.content.$field", $field, $content[$field], $expected[$field]);
            }
            $allowedSettings = array_keys($definition['settings'] ?? ['preset' => 'default']);
            foreach (array_diff(array_keys($section['settings'] ?? []), $allowedSettings) as $setting) {
                $errors["sections.$index.settings.$setting"][] = __('This presentation setting is not allowed.');
            }
        }
        return $errors;
    }

    public function assertPageValid(CmsPage $page): void
    {
        $page->loadMissing(['sections', 'legalMetadata']);
        if ($page->page_type === 'legal') {
            $section = $page->sections->firstWhere('section_key', 'document');
            $errors = $this->validateLegal((string) data_get($section, 'content.heading'), (string) data_get($section, 'content.body'));
        } else {
            $definitions = $page->slug === 'home'
                ? config('cms.homepage_sections', [])
                : config("cms.public_pages.{$page->slug}.sections", []);
            $normalized = collect($definitions)->map(fn ($definition) => [
                'content' => $definition['content'] ?? [],
                'settings' => $definition['settings'] ?? ['preset' => 'default'],
            ])->all();
            $errors = $this->validateSections($page->sections->toArray(), $normalized);
        }
        if ($errors) throw ValidationException::withMessages($errors);
    }

    public function validateLegal(string $heading, string $body): array
    {
        $errors = [];
        $this->validateText($errors, 'heading', $heading, 191);
        $this->validateText($errors, 'body', $body, 50000);
        return $errors;
    }

    public function validateMetadata(?string $title, ?string $description): array
    {
        $errors = [];
        $this->validateText($errors, 'meta_title', (string) $title, 191);
        $this->validateText($errors, 'meta_description', (string) $description, 500);
        return $errors;
    }

    private function validateValue(array &$errors, string $path, string $field, mixed $value, mixed $expected): void
    {
        if ($field === 'media_id' || str_ends_with($field, '_media_id')) {
            if ($value === null || $value === '') return;
            if (filter_var($value, FILTER_VALIDATE_INT) === false || (int) $value < 1 || ! Schema::hasTable('cms_media') || ! CmsMedia::whereKey($value)->where('mime_type', 'like', 'image/%')->exists()) {
                $errors[$path][] = __('Select a valid image from the media library.');
            }
            return;
        }
        if ($field === 'limit') {
            if (filter_var($value, FILTER_VALIDATE_INT) === false || (int) $value < 1 || (int) $value > 50) $errors[$path][] = __('Display limits must be between 1 and 50.');
            return;
        }
        if ($field === 'source') {
            if (! is_string($value) || ! hash_equals((string) $expected, $value)) $errors[$path][] = __('The protected dynamic source cannot be changed.');
            return;
        }
        if (str_ends_with($field, '_url')) {
            if (! $this->safeUrl((string) $value)) $errors[$path][] = __('Use an approved internal path, page anchor, or HTTPS URL.');
            return;
        }
        if (is_array($value)) $value = implode(' | ', $value);
        $max = match (true) {
            str_ends_with($field, '_label') => 80,
            in_array($field, ['title', 'heading', 'eyebrow', 'highlighted_title'], true) => 191,
            in_array($field, ['description', 'body', 'disclosure', 'phrases'], true) => 2000,
            default => 500,
        };
        $this->validateText($errors, $path, (string) $value, $max);
    }

    private function validateText(array &$errors, string $path, string $value, int $max): void
    {
        if (mb_strlen($value) > $max) $errors[$path][] = __('This content may not exceed :max characters.', ['max' => $max]);
        if (preg_match(self::UNSAFE, $value) || preg_match('/<\/?[a-z][^>]*>/i', $value)) $errors[$path][] = __('Executable templates, scripts, and HTML are not allowed.');
        preg_match_all('/:([a-zA-Z_][a-zA-Z0-9_]*)/', $value, $matches);
        foreach (array_unique($matches[1] ?? []) as $placeholder) {
            if (! in_array($placeholder, self::ALLOWED_PLACEHOLDERS, true)) $errors[$path][] = __('Unsupported placeholder: :placeholder', ['placeholder' => ':' . $placeholder]);
        }
    }

    private function safeUrl(string $url): bool
    {
        $url = trim($url);
        if ($url === '') return true;
        if (str_starts_with($url, '#')) return (bool) preg_match('/^#[A-Za-z][A-Za-z0-9_-]*$/', $url);
        if (str_starts_with($url, '/')) return ! str_starts_with($url, '//') && ! preg_match('/[\s<>]/', $url);
        return filter_var($url, FILTER_VALIDATE_URL) !== false && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https';
    }
}
