<?php

namespace Emamie\Storage\Http\Requests\System\V1;

use Illuminate\Foundation\Http\FormRequest;

class BulkDeleteFilesRequest extends FormRequest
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
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'uuid'],
            'force' => ['nullable', 'boolean'],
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
            'ids.required' => 'شناسه‌های فایل الزامی است.',
            'ids.array' => 'شناسه‌ها باید به صورت آرایه ارسال شوند.',
            'ids.min' => 'حداقل یک شناسه الزامی است.',
            'ids.*.required' => 'شناسه فایل الزامی است.',
            'ids.*.uuid' => 'شناسه فایل باید UUID معتبر باشد.',
        ];
    }
}
