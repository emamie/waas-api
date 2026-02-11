<?php

namespace Hafez\Shop\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Hafez\Shop\Classes\ApiResponseClass;

class StoreStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:shop_staff,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'role_id' => ['required', 'uuid', 'exists:shop_roles,id'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:active,inactive,suspended,terminated'],
            'hire_date' => ['nullable', 'date'],
            'termination_date' => ['nullable', 'date'],
            'employee_id' => ['nullable', 'string', 'max:50', 'unique:shop_staff,employee_id'],
            'address' => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'array'],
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
