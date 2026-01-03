<?php

namespace Emamie\Trader\Http\Controllers\Proxy;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class ETFController extends Controller
{
    public function __construct(
        private readonly OtoTraderApiServiceInterface $apiService
    ) {
    }

    /**
     * Proxy GET /api/ETF/List
     */
    public function list(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/ETF/List',
                $request->query(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/ETFInfo
     * Supports both authenticated (with token) and unauthenticated (without token) requests
     */
    public function etfInfo(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            
            // If token exists, send it to the API; otherwise, call without token
            $response = $this->apiService->post(
                '/api/ETF/ETFInfo',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/ETFInfoUpdate
     */
    public function etfInfoUpdate(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ETF/ETFInfoUpdate',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/ETF/ETFAsset
     */
    public function etfAsset(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/ETF/ETFAsset',
                $request->query(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/InvestorTransaction
     */
    public function investorTransaction(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ETF/InvestorTransaction',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/GetHistory
     */
    public function getHistory(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ETF/GetHistory',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/DoSettlement
     */
    public function doSettlement(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ETF/DoSettlement',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/GetSettlementList
     */
    public function getSettlementList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ETF/GetSettlementList',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/SetPayment
     */
    public function setPayment(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ETF/SetPayment',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/GetPaymentList
     */
    public function getPaymentList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ETF/GetPaymentList',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ETF/CreateBill
     */
    public function createBill(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ETF/CreateBill',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/ETF/GetBill
     */
    public function getBill(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/ETF/GetBill',
                $request->query(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/ETF/BillList
     */
    public function billList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/ETF/BillList',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }
}

