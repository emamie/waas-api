<?php

namespace Emamie\Trader\Http\Controllers\Proxy;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class ApiInfoController extends Controller
{
    public function __construct(
        private readonly OtoTraderApiServiceInterface $apiService
    ) {
    }

    /**
     * Proxy POST /api/ApiInfo/Insert
     */
    public function insert(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ApiInfo/Insert',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/ApiInfo/Update
     */
    public function update(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/ApiInfo/Update',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/ApiInfo/Get
     */
    public function get(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/ApiInfo/Get',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/ApiInfo/GetWallet
     */
    public function getWallet(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/ApiInfo/GetWallet',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }
}

