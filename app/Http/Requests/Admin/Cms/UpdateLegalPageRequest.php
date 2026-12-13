<?php

namespace App\Http\Requests\Admin\Cms;

use App\Services\Cms\CmsEditorialValidator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLegalPageRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'document_version' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9][A-Za-z0-9._-]*$/'],
            'effective_date' => ['required', 'date'],
            'heading' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:50000'],
            'change_summary' => ['required', 'string', 'min:10', 'max:191'],
        ];
    }
    public function after(): array
    {
        return [function ($validator) {
            foreach (app(CmsEditorialValidator::class)->validateLegal((string) $this->input('heading'), (string) $this->input('body')) as $field => $messages) foreach ($messages as $message) $validator->errors()->add($field, $message);
        }];
    }
}
