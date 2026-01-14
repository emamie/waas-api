<?php

namespace Hafez\Waas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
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
            'subscription_id' => ['required', 'uuid', 'exists:waas_subscriptions,id'],
            'customer_id' => ['nullable', 'uuid', 'exists:waas_customers,id'],
            'payment_method' => ['required', 'integer', 'in:1,2,3,4,5,6,7,8,9'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['nullable', 'integer', 'in:1,2,3,4'],
            'transaction_ref' => ['nullable', 'string', 'max:255'],
            'gateway_response' => ['nullable', 'array'],
            'paid_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'payment_data' => ['nullable', 'array'],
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
            'subscription_id.required' => 'اشتراک الزامی است.',
            'subscription_id.uuid' => 'شناسه اشتراک نامعتبر است.',
            'subscription_id.exists' => 'اشتراک مورد نظر یافت نشد.',
            'customer_id.uuid' => 'شناسه مشتری نامعتبر است.',
            'customer_id.exists' => 'مشتری مورد نظر یافت نشد.',
            'payment_method.required' => 'روش پرداخت الزامی است.',
            'payment_method.in' => 'روش پرداخت نامعتبر است.',
            'amount.required' => 'مبلغ پرداخت الزامی است.',
            'amount.numeric' => 'مبلغ باید عدد باشد.',
            'amount.min' => 'مبلغ نمی‌تواند منفی باشد.',
            'status.in' => 'وضعیت پرداخت نامعتبر است.',
            'transaction_ref.max' => 'شماره تراکنش نمی‌تواند بیشتر از 255 کاراکتر باشد.',
            'gateway_response.array' => 'پاسخ درگاه باید آرایه باشد.',
            'paid_at.date' => 'تاریخ پرداخت نامعتبر است.',
            'payment_data.array' => 'اطلاعات پرداخت باید آرایه باشد.',
        ];
    }
}
