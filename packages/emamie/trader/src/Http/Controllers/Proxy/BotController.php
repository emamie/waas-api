<?php

namespace Emamie\Trader\Http\Controllers\Proxy;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class BotController extends Controller
{
    public function __construct(
        private readonly OtoTraderApiServiceInterface $apiService
    ) {
    }

    /**
     * Proxy GET /api/Bot/SmartBotReport
     */
    public function smartBotReport(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/SmartBotReport',
                $request->query(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/DashboardInfo
     */
    public function dashboardInfo(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/DashboardInfo',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/WalletBalance
     */
    public function walletBalance(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/WalletBalance',
                $request->query(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/AgentUsersInfo
     */
    public function agentUsersInfo(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/AgentUsersInfo',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/SmartBotTransaction
     */
    public function smartBotTransaction(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/SmartBotTransaction',
                $request->query(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/InsertBot
     */
    public function insertBot(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/InsertBot',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/InsertSmartTrade
     */
    public function insertSmartTrade(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/InsertSmartTrade',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/InsertScalper
     */
    public function insertScalper(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/InsertScalper',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/InsertSmartGrid
     */
    public function insertSmartGrid(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/InsertSmartGrid',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/SmartGridDetail
     */
    public function smartGridDetail(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/SmartGridDetail',
                $request->query(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/Simulate
     */
    public function simulate(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/Simulate',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/UserTotalPNL
     */
    public function userTotalPNL(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/UserTotalPNL',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/UserDailyTotalPNL
     */
    public function userDailyTotalPNL(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/UserDailyTotalPNL',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/SmartBotList
     */
    public function smartBotList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/SmartBotList',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/BotDailyPNL
     */
    public function botDailyPNL(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/BotDailyPNL',
                $request->query(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/BotTransactionList
     */
    public function botTransactionList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/BotTransactionList',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/BotSuspendedList
     */
    public function botSuspendedList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/BotSuspendedList',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/BotOutOfRangeList
     */
    public function botOutOfRangeList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/BotOutOfRangeList',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/BotTransactionReport
     */
    public function botTransactionReport(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/BotTransactionReport',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Bot/BestBotList
     */
    public function bestBotList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Bot/BestBotList',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/GetBasketItems
     */
    public function getBasketItems(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/GetBasketItems',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/SetBasketBots
     */
    public function setBasketBots(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/SetBasketBots',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/GetBasketList
     */
    public function getBasketList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/GetBasketList',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Bot/GetBasketBotList
     */
    public function getBasketBotList(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Bot/GetBasketBotList',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }
}

