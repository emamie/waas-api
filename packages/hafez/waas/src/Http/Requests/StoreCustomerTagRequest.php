<?php

namespace Hafez\Waas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerTagRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:waas_customer_tags,name'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:waas_customer_tags,slug'],
            'color' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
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
            'name.required' => 'نام تگ الزامی است.',
            'name.unique' => 'این نام تگ قبلاً استفاده شده است.',
            'slug.unique' => 'این slug قبلاً استفاده شده است.',
        ];
    }
}
