<?php

namespace App\Http\Requests\Admin\Cms;

use Illuminate\Validation\Rule;

class UpdateCmsPageRequest extends StoreCmsPageRequest
{
    public function authorize(): bool
    {
        $page = $this->route('cms_page') ?? $this->route('page');
        return $page instanceof \App\Models\CmsPage && ($this->user('admin')?->can('update', $page) ?? false);
    }

    public function rules(): array
    {
        $rules = parent::rules();
        $page = $this->route('cms_page') ?? $this->route('page');
        $rules['slug'] = ['required', 'alpha_dash', 'max:191', Rule::unique('cms_pages')->where('locale', $this->input('locale', config('cms.default_locale')))->ignore($page?->id)];
        return $rules;
    }
}
