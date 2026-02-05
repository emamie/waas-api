<?php

namespace Hafez\Shop\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerAccountRequest extends FormRequest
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
        $accountId = $this->route('account_id');

        return [
            'customer_id' => ['sometimes', 'required', 'uuid', 'exists:shop_customers,id'],
            'account_number' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('shop_customer_accounts', 'account_number')->ignore($accountId)],
            'account_type' => ['nullable', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:34'],
            'card_number' => ['nullable', 'string', 'max:19'],
            'is_default' => ['nullable', 'boolean'],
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
            'customer_id.required' => 'شناسه مشتری الزامی است.',
            'customer_id.exists' => 'مشتری مورد نظر یافت نشد.',
            'account_number.required' => 'شماره حساب الزامی است.',
            'account_number.unique' => 'این شماره حساب قبلاً استفاده شده است.',
        ];
    }
}
