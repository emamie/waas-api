<?php

namespace Hafez\Waas\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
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
            'customer_id' => ['nullable', 'uuid', 'exists:waas_customers,id'],
            'plan_id' => ['nullable', 'uuid', 'exists:waas_plans,id'],
            'duration_days' => ['required', 'integer', 'in:30,90,180,365'],
            'site_id' => ['nullable', 'uuid', 'exists:waas_sites,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'payment_status' => ['nullable', 'integer', 'in:1,2,3,4'],
            'is_active' => ['nullable', 'boolean'],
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
            'duration_days.required' => 'مدت (روز) الزامی است.',
            'duration_days.in' => 'مدت باید یکی از مقادیر 30، 90، 180 یا 365 باشد.',
            'customer_id.exists' => 'مشتری مورد نظر یافت نشد.',
            'plan_id.exists' => 'پلن مورد نظر یافت نشد.',
            'site_id.exists' => 'سایت مورد نظر یافت نشد.',
            'start_date.date' => 'تاریخ شروع نامعتبر است.',
            'end_date.date' => 'تاریخ پایان نامعتبر است.',
            'end_date.after_or_equal' => 'تاریخ پایان باید بعد از یا برابر با تاریخ شروع باشد.',
            'amount.numeric' => 'مبلغ باید عدد باشد.',
            'amount.min' => 'مبلغ نمی‌تواند منفی باشد.',
            'payment_status.in' => 'وضعیت پرداخت نامعتبر است.',
            'is_active.boolean' => 'فعال/غیرفعال باید true یا false باشد.',
        ];
    }
}
