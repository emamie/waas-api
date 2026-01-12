<?php

namespace Emamie\Storage\Http\Requests\System\V1;

use Illuminate\Foundation\Http\FormRequest;

class BulkUpdateFilesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'files' => ['required', 'array', 'min:1'],
            'files.*.id' => ['required', 'string', 'uuid'],
            'files.*.name' => ['nullable', 'string', 'max:255'],
            'files.*.category' => ['nullable', 'string', 'max:255'],
            'files.*.metadata' => ['nullable', 'array'],
            'files.*.order' => ['nullable', 'integer', 'min:0'],
            'files.*.fileable_type' => ['nullable', 'string'],
            'files.*.fileable_id' => ['nullable', 'string', 'required_with:files.*.fileable_type'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'files.required' => 'فایل‌ها الزامی است.',
            'files.array' => 'فایل‌ها باید به صورت آرایه ارسال شوند.',
            'files.min' => 'حداقل یک فایل الزامی است.',
            'files.*.id.required' => 'شناسه فایل الزامی است.',
            'files.*.id.uuid' => 'شناسه فایل باید UUID معتبر باشد.',
        ];
    }
}
