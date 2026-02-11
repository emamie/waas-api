<?php

namespace Hafez\Shop\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Hafez\Shop\Classes\ApiResponseClass;

class UpdateTimecardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'staff_id' => ['sometimes', 'required', 'uuid', 'exists:shop_staff,id'],
            'clock_in_at' => ['sometimes', 'required', 'date'],
            'clock_out_at' => ['nullable', 'date', 'after_or_equal:clock_in_at'],
            'break_duration' => ['nullable', 'integer', 'min:0'],
            'total_hours' => ['nullable', 'numeric', 'min:0'],
            'status' => ['sometimes', 'required', 'string', 'in:clocked_in,on_break,clocked_out,approved,rejected'],
            'approved_by' => ['nullable', 'uuid', 'exists:shop_staff,id'],
            'approved_at' => ['nullable', 'date'],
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
