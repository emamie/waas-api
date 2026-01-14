<?php

namespace App\Http\Requests;

use App\Helpers\OtpHelper;
use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Contracts\Validation\Validator;

use Illuminate\Http\Exceptions\HttpResponseException;

class VerifyOtpRequest extends FormRequest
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
            'mobile' => ['required', 'regex:/^(\\+98|0)?9\\d{9}$/'],
            'code' => ['required', 'numeric', 'min:1'],
            'project' => ['required', 'in:admin,noorolhoda,ziarat,quran,khadem,khademyar'],
            'device' => ['required', 'in:web,android,ios'],
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = [];
        foreach ($validator->errors()->all() as $error) {
            $errors[] = $error;
        }
        
        throw new HttpResponseException(response()->json([
            'status' => 'error',
            'code' => 422,
            'message' => 'خطا در اعتبارسنجی داده‌ها',
            'errors' => $errors
        ], 200));
    }

    protected function prepareForValidation()
    {
        $this->merge(['mobile' => OtpHelper::prefixMobile($this->mobile)]);
    }
}
