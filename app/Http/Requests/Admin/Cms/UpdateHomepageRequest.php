<?php

namespace App\Http\Requests\Admin\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Services\Cms\CmsEditorialValidator;

class UpdateHomepageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $sectionKeys = array_keys(config('cms.homepage_sections', []));
        return [
            'updated_at' => ['required', 'date'],
            'change_summary' => ['nullable', 'string', 'max:191'],
            'sections' => ['required', 'array', 'size:' . count($sectionKeys)],
            'sections.*.section_key' => ['required', 'string', Rule::in($sectionKeys), 'distinct'],
            'sections.*.component_type' => ['required', Rule::in(array_keys(config('cms.components', [])))],
            'sections.*.name' => ['required', 'string', 'max:120'],
            'sections.*.sort_order' => ['required', 'integer', 'min:0', 'max:1000', 'distinct'],
            'sections.*.is_enabled' => ['required', 'boolean'],
            'sections.*.content' => ['required', 'array'],
            'sections.*.content.*' => ['nullable'],
            'sections.*.settings' => ['required', 'array'],
            'sections.*.settings.preset' => ['required', Rule::in(config('cms.presentation_presets', []))],
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            $definitions = collect(config('cms.homepage_sections', []))->map(fn ($definition) => ['content' => $definition['content'] ?? [], 'settings' => $definition['settings'] ?? ['preset' => 'default']])->all();
            foreach (app(CmsEditorialValidator::class)->validateSections($this->input('sections', []), $definitions) as $field => $messages) foreach ($messages as $message) $validator->errors()->add($field, $message);
        }];
    }
}
