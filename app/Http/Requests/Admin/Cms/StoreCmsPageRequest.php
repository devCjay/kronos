<?php

namespace App\Http\Requests\Admin\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCmsPageRequest extends FormRequest
{
    public function authorize(): bool { return $this->user('admin')?->can('create', \App\Models\CmsPage::class) ?? false; }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:191'],
            'slug' => ['required', 'alpha_dash', 'max:191', Rule::unique('cms_pages')->where('locale', $this->input('locale', config('cms.default_locale')))],
            'route_name' => ['nullable', 'string', 'max:191'],
            'page_type' => ['required', Rule::in(config('cms.allowed_page_types'))],
            'status' => ['sometimes', Rule::in(config('cms.allowed_statuses'))],
            'locale' => ['required', 'string', 'max:12'],
            'meta_title' => ['nullable', 'string', 'max:191'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'robots_index' => ['boolean'],
            'robots_follow' => ['boolean'],
            'sections' => ['sometimes', 'array'],
            'sections.*.section_key' => ['required', 'alpha_dash', 'max:100'],
            'sections.*.component_type' => ['required', Rule::in(array_keys(config('cms.components')))],
            'sections.*.name' => ['required', 'string', 'max:191'],
            'sections.*.is_enabled' => ['boolean'],
            'sections.*.content' => ['nullable', 'array'],
            'sections.*.settings' => ['nullable', 'array'],
        ];
    }
}
