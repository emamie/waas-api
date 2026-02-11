<?php

namespace Hafez\Shop\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Hafez\Shop\Classes\ApiResponseClass;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'payment_method' => ['sometimes', 'required', 'string', 'in:card,cash,link,wallet,bank_transfer'],
            'amount' => ['sometimes', 'required', 'numeric', 'min:0'],
            'status' => ['sometimes', 'required', 'string', 'in:pending,processing,completed,failed,refunded,cancelled'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'processed_at' => ['nullable', 'date'],
            'refunded_at' => ['nullable', 'date'],
            'refund_reason' => ['nullable', 'string'],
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
