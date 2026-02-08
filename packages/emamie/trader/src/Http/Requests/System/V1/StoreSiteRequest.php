<?php

namespace Emamie\Trader\Http\Requests\System\V1;

use Illuminate\Foundation\Http\FormRequest;
use Emamie\Trader\Classes\ApiResponseClass;

class StoreSiteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // SysAdmin middleware handles authorization
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'domain' => ['required', 'string', 'max:255', 'unique:trader_sites,domain'],
            'owner_id' => ['nullable', 'string', 'uuid'],
            'site_title' => ['nullable', 'string', 'max:255'],
            'main_slogan' => ['nullable', 'string'],
            'sub_slogan' => ['nullable', 'string'],
            'logo' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'primary_complementary_color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_complementary_color' => ['nullable', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'admin_mobile' => ['nullable', 'string', 'max:20'],
            'is_main_domain' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'domain.required' => 'دامنه الزامی است.',
            'domain.unique' => 'این دامنه قبلاً ثبت شده است.',
            'primary_color.regex' => 'فرمت رنگ اصلی معتبر نیست. از فرمت hex استفاده کنید (مثال: #FF5733).',
            'primary_complementary_color.regex' => 'فرمت رنگ مکمل اصلی معتبر نیست.',
            'secondary_color.regex' => 'فرمت رنگ ثانویه معتبر نیست.',
            'secondary_complementary_color.regex' => 'فرمت رنگ مکمل ثانویه معتبر نیست.',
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
