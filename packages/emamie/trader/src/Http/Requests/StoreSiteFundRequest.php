<?php

namespace Emamie\Trader\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Emamie\Trader\Repositories\Contracts\SiteFundRepositoryInterface;
use Illuminate\Support\Facades\Log;

class StoreSiteFundRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // AuthorizeSiteOwner middleware handles authorization
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $data = $this->all();

        // Set default values if not provided
        if (!isset($data['title']) && isset($data['etf_id'])) {
            $etfName = $this->getEtfName($data['etf_id']);
            $data['title'] = $etfName ? "گنجینه {$etfName}" : 'گنجینه';
        }

        if (!isset($data['type'])) {
            $data['type'] = 3; // Default: Bitcoin
        }

        if (!isset($data['status'])) {
            $data['status'] = 2; // Default: Inactive
        }

        if (!isset($data['display_order'])) {
            // Calculate next available display_order (1-4)
            $siteId = $this->attributes->get('trader_site_id');
            if ($siteId) {
                try {
                    $repository = app(SiteFundRepositoryInterface::class);
                    $existingFunds = $repository->getSiteFundsBySiteId($siteId);
                    $usedOrders = $existingFunds->pluck('display_order')
                        ->filter(fn($order) => $order !== null && $order >= 1 && $order <= 4)
                        ->toArray();
                    
                    // Find next available order (1-4)
                    for ($i = 1; $i <= 4; $i++) {
                        if (!in_array($i, $usedOrders)) {
                            $data['display_order'] = $i;
                            break;
                        }
                    }
                    
                    // If all orders are used, default to 1
                    if (!isset($data['display_order'])) {
                        $data['display_order'] = 1;
                    }
                } catch (\Exception $e) {
                    // If repository call fails, default to 1
                    Log::warning('Failed to calculate display_order', [
                        'site_id' => $siteId,
                        'error' => $e->getMessage(),
                    ]);
                    $data['display_order'] = 1;
                }
            } else {
                $data['display_order'] = 1;
            }
        }

        $this->merge($data);
    }

    /**
     * Get ETF name from API (ETF/List returns name for each ETF)
     */
    protected function getEtfName(int $etfId): ?string
    {
        try {
            $apiService = app(OtoTraderApiServiceInterface::class);
            $token = $this->attributes->get('bearer_token');

            foreach (['USDT', 'TETHER'] as $pricing) {
                $response = $apiService->get(
                    '/api/ETF/List',
                    ['Pricing' => $pricing],
                    $token
                );

                if ($response->successful()) {
                    $etfs = $response->json();
                    if (is_array($etfs)) {
                        foreach ($etfs as $etf) {
                            if (isset($etf['id']) && (int) $etf['id'] === $etfId) {
                                return $etf['name'] ?? $etf['Name'] ?? $etf['description'] ?? null;
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to fetch ETF name for default title', [
                'etf_id' => $etfId,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'etf_id' => ['required', 'integer', 'min:1'],
            'title' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'integer', 'in:1,2,3'], // 1: Tether, 2: Gold, 3: Bitcoin
            'status' => ['nullable', 'integer', 'in:1,2,3'], // 1: Active, 2: Inactive, 3: ComingSoon
            'display_order' => ['nullable', 'integer', 'min:1', 'max:4'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'etf_id.required' => 'شناسه گنجینه ETF الزامی است.',
            'etf_id.integer' => 'شناسه گنجینه ETF باید عدد باشد.',
            'etf_id.min' => 'شناسه گنجینه ETF باید بزرگ‌تر از صفر باشد.',
            'title.max' => 'عنوان گنجینه نمی‌تواند بیشتر از 255 کاراکتر باشد.',
            'type.in' => 'نوع گنجینه معتبر نیست. مقادیر مجاز: 1 (تتر), 2 (گلد), 3 (بیت کوین).',
            'status.in' => 'وضعیت گنجینه معتبر نیست. مقادیر مجاز: 1 (فعال), 2 (غیرفعال), 3 (بزودی).',
            'display_order.integer' => 'ترتیب نمایش باید عدد باشد.',
            'display_order.min' => 'ترتیب نمایش باید بین 1 تا 4 باشد.',
            'display_order.max' => 'ترتیب نمایش باید بین 1 تا 4 باشد.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $errors = [];
        foreach ($validator->errors()->all() as $error) {
            $errors[] = $error;
        }

        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            ApiResponseClass::sendError('خطا در اعتبارسنجی داده‌ها', 422, $errors)
        );
    }
}
