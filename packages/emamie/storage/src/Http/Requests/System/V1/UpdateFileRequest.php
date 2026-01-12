<?php

namespace Emamie\Storage\Http\Requests\System\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFileRequest extends FormRequest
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
            'name' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'metadata' => ['nullable', 'array'],
            'order' => ['nullable', 'integer', 'min:0'],
            'fileable_type' => ['nullable', 'string'],
            'fileable_id' => ['nullable', 'string', 'required_with:fileable_type'],
        ];
    }
}
