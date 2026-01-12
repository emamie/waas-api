<?php

namespace Hafez\Waas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerTagRequest extends FormRequest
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
        $tagId = $this->route('tag_id');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('waas_customer_tags', 'name')->ignore($tagId)],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('waas_customer_tags', 'slug')->ignore($tagId)],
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
