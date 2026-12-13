<?php

namespace Tests\Unit;

use App\Services\Cms\CmsEditorialValidator;
use Tests\TestCase;

class CmsEditorialValidatorTest extends TestCase
{
    private array $definitions = [
        'hero' => ['content' => ['title' => 'Default', 'primary_cta_url' => '/register', 'description' => 'Default'], 'settings' => ['preset' => 'default']],
    ];

    public function test_it_accepts_safe_editorial_content_and_internal_links(): void
    {
        $errors = app(CmsEditorialValidator::class)->validateSections([[
            'section_key' => 'hero',
            'content' => ['title' => 'Trade with :site_name', 'primary_cta_url' => '#strategies', 'description' => 'Review the available strategies.'],
            'settings' => ['preset' => 'default'],
        ]], $this->definitions);
        $this->assertSame([], $errors);
    }

    public function test_it_rejects_scripts_blade_directives_and_unsafe_urls(): void
    {
        $errors = app(CmsEditorialValidator::class)->validateSections([[
            'section_key' => 'hero',
            'content' => ['title' => '{{ config("app.key") }}', 'primary_cta_url' => 'javascript:alert(1)', 'description' => '<script>alert(1)</script>'],
            'settings' => ['preset' => 'default'],
        ]], $this->definitions);
        $this->assertArrayHasKey('sections.0.content.title', $errors);
        $this->assertArrayHasKey('sections.0.content.primary_cta_url', $errors);
        $this->assertArrayHasKey('sections.0.content.description', $errors);
    }

    public function test_it_rejects_unknown_fields_and_placeholders(): void
    {
        $errors = app(CmsEditorialValidator::class)->validateSections([[
            'section_key' => 'hero',
            'content' => ['title' => 'Hello :secret', 'primary_cta_url' => '/register', 'description' => 'Safe', 'unexpected' => 'value'],
            'settings' => ['preset' => 'default'],
        ]], $this->definitions);
        $this->assertArrayHasKey('sections.0.content.title', $errors);
        $this->assertArrayHasKey('sections.0.content.unexpected', $errors);
    }
}
