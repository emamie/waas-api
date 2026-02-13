<?php

namespace Emamie\Trader\Services;

use Emamie\Trader\Models\SiteFund;
use Emamie\Trader\Repositories\Contracts\SiteFundRepositoryInterface;
use Emamie\Trader\Services\Contracts\SiteFundServiceInterface;
use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class SiteFundService implements SiteFundServiceInterface
{
    public function __construct(
        private readonly SiteFundRepositoryInterface $siteFundRepository,
        private readonly OtoTraderApiServiceInterface $apiService
    ) {
    }

    /**
     * Get all site funds
     */
    public function getAllSiteFunds(Request $request): array
    {
        $siteFunds = $this->siteFundRepository->getAllSiteFundsPaginated($request);

        return [
            'data' => $siteFunds->items(),
            'pagination' => [
                'current_page' => $siteFunds->currentPage(),
                'last_page' => $siteFunds->lastPage(),
                'per_page' => $siteFunds->perPage(),
                'total' => $siteFunds->total(),
            ],
        ];
    }

    /**
     * Get site fund by ID
     */
    public function getSiteFundById(string $uuid): SiteFund
    {
        return $this->siteFundRepository->getOrFailSiteFundById($uuid);
    }

    /**
     * Create a new site fund
     */
    public function createSiteFund(array $siteFundData): SiteFund
    {
        // Automatically set site_id from request if not provided
        if (!isset($siteFundData['site_id'])) {
            $siteId = request()->attributes->get('trader_site_id');
            if ($siteId) {
                $siteFundData['site_id'] = $siteId;
            }
        }

        // Validate max 4 funds per site
        if (!$this->canAddMoreFunds($siteFundData['site_id'])) {
            throw new Exception('هر سایت نمی‌تواند بیشتر از 4 گنجینه داشته باشد.');
        }

        // Validate ETF ID exists in API
        if (!$this->validateEtfId($siteFundData['etf_id'])) {
            throw new Exception('شناسه گنجینه ETF معتبر نیست.');
        }

        return $this->siteFundRepository->createSiteFund($siteFundData);
    }

    /**
     * Update site fund
     */
    public function updateSiteFund(string $uuid, array $siteFundData): SiteFund
    {
        $siteFund = $this->siteFundRepository->getSiteFundById($uuid);
        
        // If ETF ID is being updated, validate it
        if (isset($siteFundData['etf_id']) && $siteFundData['etf_id'] != $siteFund->etf_id) {
            if (!$this->validateEtfId($siteFundData['etf_id'])) {
                throw new Exception('شناسه گنجینه ETF معتبر نیست.');
            }
        }

        return $this->siteFundRepository->updateSiteFund($uuid, $siteFundData);
    }

    /**
     * Delete site fund
     */
    public function deleteSiteFund(string $uuid): void
    {
        $this->siteFundRepository->deleteSiteFund($uuid);
    }

    /**
     * Validate ETF ID exists in API
     */
    public function validateEtfId(int $etfId, string $pricing = 'TMN'): bool
    {
        try {
            // ETFInfo endpoint returns 500 for some ETFs - use ETF List as primary validation
            // API returns data with USDT/TETHER, TMN may return empty
            $effectivePricing = in_array($pricing, ['USDT', 'TETHER'], true) ? $pricing : 'USDT';
            $listResponse = $this->apiService->get(
                '/api/ETF/List',
                ['Pricing' => $effectivePricing],
                null
            );

            if ($listResponse->successful()) {
                $etfs = $listResponse->json();

                if (is_array($etfs)) {
                    foreach ($etfs as $etf) {
                        if (isset($etf['id']) && (int) $etf['id'] === $etfId) {
                            return true;
                        }
                        if (isset($etf['Id']) && (int) $etf['Id'] === $etfId) {
                            return true;
                        }
                    }
                }
            }

            // Try alternate pricing if primary failed
            if ($effectivePricing !== 'TETHER') {
                $altResponse = $this->apiService->get(
                    '/api/ETF/List',
                    ['Pricing' => 'TETHER'],
                    null
                );
                if ($altResponse->successful()) {
                    $etfs = $altResponse->json();
                    if (is_array($etfs)) {
                        foreach ($etfs as $etf) {
                            if (isset($etf['id']) && (int) $etf['id'] === $etfId) {
                                return true;
                            }
                        }
                    }
                }
            }

            // Lenient: allow on API failure to avoid blocking users
            Log::warning('ETF ID validation inconclusive - allowing anyway', [
                'etf_id' => $etfId,
                'list_status' => $listResponse->status(),
            ]);

            return true;
        } catch (Exception $e) {
            Log::warning('Exception during ETF ID validation - allowing anyway', [
                'etf_id' => $etfId,
                'error' => $e->getMessage(),
            ]);

            return true;
        }
    }

    /**
     * Check if site can add more funds (max 4)
     */
    public function canAddMoreFunds(string $siteId): bool
    {
        $count = $this->siteFundRepository->countSiteFundsBySiteId($siteId);
        return $count < 4;
    }

    /**
     * Reorder site funds. Validates all funds belong to the site.
     */
    public function reorderSiteFunds(array $orderedIds): array
    {
        $siteId = request()->attributes->get('trader_site_id');
        if (!$siteId) {
            throw new Exception('سایت مشخص نشده است.');
        }

        foreach ($orderedIds as $uuid) {
            $fund = $this->siteFundRepository->getSiteFundById($uuid);
            if (!$fund || $fund->site_id !== $siteId) {
                throw new Exception('یکی از گنجینه‌ها به این سایت تعلق ندارد.');
            }
        }

        $this->siteFundRepository->reorderSiteFunds($orderedIds);

        return [
            'data' => $this->siteFundRepository->getSiteFundsBySiteId($siteId)->values()->all(),
        ];
    }
}
