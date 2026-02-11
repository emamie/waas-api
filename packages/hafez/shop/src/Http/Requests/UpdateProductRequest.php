<?php

namespace Hafez\Shop\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Hafez\Shop\Classes\ApiResponseClass;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $modifiers = $this->input('modifiers');
        if (is_array($modifiers)) {
            $normalized = [];
            foreach ($modifiers as $item) {
                if (is_string($item)) {
                    $normalized[] = ['id' => $item, 'is_required' => false, 'sort_order' => count($normalized)];
                } elseif (is_array($item) && isset($item['id'])) {
                    $normalized[] = $item;
                }
            }
            $this->merge(['modifiers' => $normalized]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sku' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'uuid', 'exists:shop_categories,id'],
            'unit_id' => ['nullable', 'uuid', 'exists:shop_units,id'],
            'tax_rate' => ['nullable', 'numeric', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'track_inventory' => ['nullable', 'boolean'],
            'modifiers' => ['nullable', 'array'],
            'modifiers.*' => ['required'],
            'modifiers.*.id' => ['required', 'uuid', 'exists:shop_modifiers,id'],
            'modifiers.*.is_required' => ['nullable', 'boolean'],
            'modifiers.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            ApiResponseClass::sendError('خطا در اعتبارسنجی داده‌ها', 422, $validator->errors()->all())
        );
    }
}
