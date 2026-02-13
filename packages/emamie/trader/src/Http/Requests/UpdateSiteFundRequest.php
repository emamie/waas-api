<?php

namespace Emamie\Trader\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Emamie\Trader\Classes\ApiResponseClass;

class UpdateSiteFundRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // AuthorizeSiteOwner middleware handles authorization
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'etf_id' => ['sometimes', 'integer', 'min:1'],
            'title' => ['sometimes', 'string', 'max:255'],
            'type' => ['sometimes', 'integer', 'in:1,2,3'], // 1: Tether, 2: Gold, 3: Bitcoin
            'status' => ['sometimes', 'integer', 'in:1,2,3'], // 1: Active, 2: Inactive, 3: ComingSoon
            'display_order' => ['sometimes', 'integer', 'min:1', 'max:4'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'etf_id.integer' => 'شناسه گنجینه ETF باید عدد باشد.',
            'etf_id.min' => 'شناسه گنجینه ETF باید بزرگ‌تر از صفر باشد.',
            'title.max' => 'عنوان گنجینه نمی‌تواند بیشتر از 255 کاراکتر باشد.',
            'type.in' => 'نوع گنجینه معتبر نیست. مقادیر مجاز: 1 (تتر), 2 (گلد), 3 (بیت کوین).',
            'status.in' => 'وضعیت گنجینه معتبر نیست. مقادیر مجاز: 1 (فعال), 2 (غیرفعال), 3 (بزودی).',
            'display_order.integer' => 'ترتیب نمایش باید عدد باشد.',
            'display_order.min' => 'ترتیب نمایش باید بین 1 تا 4 باشد.',
            'display_order.max' => 'ترتیب نمایش باید بین 1 تا 4 باشد.',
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
