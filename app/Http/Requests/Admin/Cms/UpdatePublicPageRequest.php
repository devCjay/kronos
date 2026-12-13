<?php

namespace App\Http\Requests\Admin\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePublicPageRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        $key = (string) $this->route('pageKey');
        $sectionKeys = array_keys(config("cms.public_pages.$key.sections", []));
        return [
            'updated_at' => ['required', 'date'], 'change_summary' => ['nullable', 'string', 'max:191'],
            'meta_title' => ['nullable', 'string', 'max:191'], 'meta_description' => ['nullable', 'string', 'max:500'],
            'sections' => ['required', 'array', 'size:' . count($sectionKeys)],
            'sections.*.section_key' => ['required', Rule::in($sectionKeys), 'distinct'],
            'sections.*.component_type' => ['required', Rule::in(array_keys(config('cms.components', [])))],
            'sections.*.name' => ['required', 'string', 'max:191'], 'sections.*.sort_order' => ['required', 'integer', 'min:0', 'distinct'],
            'sections.*.is_enabled' => ['required', 'boolean'], 'sections.*.content' => ['required', 'array'],
            'sections.*.settings' => ['required', 'array'], 'sections.*.settings.preset' => ['required', Rule::in(config('cms.presentation_presets', []))],
        ];
    }
}
