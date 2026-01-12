<?php

namespace Emamie\Storage\Http\Requests\System\V1;

use Illuminate\Foundation\Http\FormRequest;

class BulkUploadFilesRequest extends FormRequest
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
        $maxSize = config('storage.max_file_size', 10240); // Default 10MB in KB
        $allowedMimes = config('storage.allowed_mimes', ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf']);

        // Convert MIME types to file extensions for mimes rule
        $mimeToExtension = [
            'image/jpeg' => 'jpeg,jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'image/svg+xml' => 'svg',
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'text/plain' => 'txt',
            'text/csv' => 'csv',
        ];

        $extensions = [];
        foreach ($allowedMimes as $mime) {
            if (isset($mimeToExtension[$mime])) {
                $extensions[] = $mimeToExtension[$mime];
            }
        }
        $extensionsString = implode(',', array_unique(explode(',', implode(',', $extensions))));

        return [
            'files' => [
                'required',
                'array',
                'min:1',
                'max:' . config('storage.max_bulk_files', 10),
            ],
            'files.*' => [
                'required',
                'file',
                'max:' . $maxSize,
                'mimes:' . $extensionsString,
            ],
            'fileable_type' => ['nullable', 'string'],
            'fileable_id' => ['nullable', 'string', 'required_with:fileable_type'],
            'category' => ['nullable', 'string', 'max:255'],
            'metadata' => ['nullable', 'array'],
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
            'files.required' => 'حداقل یک فایل الزامی است.',
            'files.array' => 'فایل‌ها باید به صورت آرایه ارسال شوند.',
            'files.min' => 'حداقل یک فایل الزامی است.',
            'files.max' => 'حداکثر ' . config('storage.max_bulk_files', 10) . ' فایل می‌توانید آپلود کنید.',
            'files.*.required' => 'فایل الزامی است.',
            'files.*.file' => 'فایل معتبر نیست.',
            'files.*.max' => 'حجم فایل نباید بیشتر از ' . config('storage.max_file_size', 10240) . ' کیلوبایت باشد.',
            'fileable_id.required_with' => 'شناسه موجودیت الزامی است زمانی که نوع موجودیت مشخص شده است.',
        ];
    }
}
