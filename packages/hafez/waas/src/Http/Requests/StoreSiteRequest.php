<?php

namespace Hafez\Waas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiteRequest extends FormRequest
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
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'site_title' => ['required', 'string', 'max:255'],
            'subdomain' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $domain = $this->domain;
                    
                    if ($domain === null) {
                        // Check if subdomain is unique among sites with null domain
                        $exists = \Hafez\Waas\Models\Site::where('subdomain', $value)
                            ->whereNull('domain')
                            ->exists();
                        
                        if ($exists) {
                            $fail('این زیردامنه قبلاً استفاده شده است.');
                        }
                    } else {
                        // Check if combination of subdomain + domain is unique
                        $exists = \Hafez\Waas\Models\Site::where('subdomain', $value)
                            ->where('domain', $domain)
                            ->exists();
                        
                        if ($exists) {
                            $fail('این ترکیب زیردامنه و دامنه قبلاً استفاده شده است.');
                        }
                    }
                },
            ],
            'domain' => ['nullable', 'string', 'max:255'],
            'customer_id' => ['nullable', 'uuid', 'exists:waas_customers,id'],
            'status' => ['nullable', 'integer', 'in:1,2,3'],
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
            'site_title.required' => 'عنوان سایت الزامی است.',
            'subdomain.required' => 'زیردامنه الزامی است.',
            'subdomain.unique' => 'این ترکیب زیردامنه و دامنه قبلاً استفاده شده است.',
            'customer_id.exists' => 'مشتری مورد نظر یافت نشد.',
            'status.in' => 'وضعیت نامعتبر است.',
        ];
    }
}
