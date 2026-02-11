<?php

namespace Hafez\Shop\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Hafez\Shop\Classes\ApiResponseClass;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'order_id' => ['required', 'uuid', 'exists:shop_orders,id', 'unique:shop_invoices,order_id'],
            'status' => ['nullable', 'string', 'in:draft,sent,viewed,paid,overdue,cancelled'],
            'due_date' => ['nullable', 'date'],
            'issued_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            ApiResponseClass::sendError('خطا در اعتبارسنجی داده‌ها', 422, $validator->errors()->all())
        );
    }
}
