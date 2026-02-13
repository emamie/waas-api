<?php

namespace Emamie\Trader\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Emamie\Trader\Classes\ApiResponseClass;

class ReorderSiteFundRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'fund_ids' => ['required', 'array', 'min:1', 'max:4'],
            'fund_ids.*' => ['required', 'string', 'uuid', 'exists:trader_site_funds,id'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'fund_ids.required' => 'ترتیب گنجینه‌ها الزامی است.',
            'fund_ids.array' => 'ترتیب گنجینه‌ها باید آرایه باشد.',
            'fund_ids.min' => 'حداقل یک گنجینه باید در ترتیب قرار گیرد.',
            'fund_ids.max' => 'حداکثر 4 گنجینه در ترتیب مجاز است.',
            'fund_ids.*.uuid' => 'شناسه گنجینه معتبر نیست.',
            'fund_ids.*.exists' => 'یکی از گنجینه‌ها یافت نشد.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $errors = [];
        foreach ($validator->errors()->all() as $error) {
            $errors[] = $error;
        }

        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            ApiResponseClass::sendError('خطا در اعتبارسنجی داده‌ها', 422, $errors)
        );
    }
}
