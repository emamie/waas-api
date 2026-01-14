<?php

namespace App\Http\Requests\Admin\V1\User;

use App\Enums\UserGenderEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class ListRequest extends FormRequest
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
            // Pagination
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            
            // Filters
            'filter.gender' => [
                'nullable',
                'string',
                Rule::in(['male', 'female', 'unknown'])
            ],
            'filter.status' => 'nullable|string',
            'filter.is_authenticated' => 'nullable|boolean',
            'filter.user_type' => [
                'nullable',
                'string',
                Rule::in(['user', 'admin'])
            ],
            'filter.is_active' => 'nullable|boolean',
            'filter.city_id' => 'nullable|integer|exists:cities,id',
            'filter.province_id' => 'nullable|integer|exists:provinces,id',
            'filter.age_min' => 'nullable|integer|min:0|max:150',
            'filter.age_max' => 'nullable|integer|min:0|max:150',
            'filter.created_at_from' => 'nullable|date_format:Y-m-d',
            'filter.created_at_to' => 'nullable|date_format:Y-m-d',
            'filter.noor_id_min' => 'nullable|integer|min:10000',
            'filter.noor_id_max' => 'nullable|integer|min:10000',
            'filter.national_code' => 'nullable|string|max:10',
            'filter.firstname' => 'nullable|string|max:255',
            'filter.lastname' => 'nullable|string|max:255',
            'filter.mobile' => 'nullable|string|max:20',
            'filter.shenasnameh_number' => 'nullable|string|max:255',
            'filter.with_trashed' => 'nullable|boolean',
            'filter.only_trashed' => 'nullable|boolean',
            'filter.q' => 'nullable|string|max:255',
            
            // Sorting
            'sort_by' => [
                'nullable',
                'string',
                Rule::in([
                    'firstname_asc', 'firstname_desc', 'lastname_asc', 'lastname_desc',
                    'mobile_asc', 'mobile_desc', 'city_asc', 'city_desc',
                    'age_asc', 'age_desc', 'birth_date_asc', 'birth_date_desc',
                    'created_at_asc', 'created_at_desc', 'updated_at_asc', 'updated_at_desc',
                    'noor_id_asc', 'noor_id_desc', 'national_code_asc', 'national_code_desc'
                ])
            ],
            'random_seed' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'filter.age_min.min' => 'Minimum age must be at least 0.',
            'filter.age_min.max' => 'Minimum age cannot exceed 150.',
            'filter.age_max.min' => 'Maximum age must be at least 0.',
            'filter.age_max.max' => 'Maximum age cannot exceed 150.',
            'filter.noor_id_min.min' => 'Minimum NOOR ID must be at least 10000.',
            'filter.noor_id_max.min' => 'Maximum NOOR ID must be at least 10000.',
            'per_page.max' => 'Per page cannot exceed 100 items.',
            'filter.city_id.exists' => 'The selected city does not exist.',
            'filter.province_id.exists' => 'The selected province does not exist.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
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

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Validate age range
        if ($this->has('filter.age_min') && $this->has('filter.age_max')) {
            $ageMin = (int) $this->input('filter.age_min');
            $ageMax = (int) $this->input('filter.age_max');
            
            if ($ageMin > $ageMax) {
                $this->merge(['filter' => array_merge(
                    $this->input('filter', []),
                    ['age_min' => $ageMax, 'age_max' => $ageMin]
                )]);
            }
        }

        // Validate NOOR ID range
        if ($this->has('filter.noor_id_min') && $this->has('filter.noor_id_max')) {
            $noorIdMin = (int) $this->input('filter.noor_id_min');
            $noorIdMax = (int) $this->input('filter.noor_id_max');
            
            if ($noorIdMin > $noorIdMax) {
                $this->merge(['filter' => array_merge(
                    $this->input('filter', []),
                    ['noor_id_min' => $noorIdMax, 'noor_id_max' => $noorIdMin]
                )]);
            }
        }

        // Validate date range
        if ($this->has('filter.created_at_from') && $this->has('filter.created_at_to')) {
            $fromDate = $this->input('filter.created_at_from');
            $toDate = $this->input('filter.created_at_to');
            
            if ($fromDate > $toDate) {
                $this->merge(['filter' => array_merge(
                    $this->input('filter', []),
                    ['created_at_from' => $toDate, 'created_at_to' => $fromDate]
                )]);
            }
        }
    }
}
