<?php

namespace Emamie\Trader\Http\Controllers\Proxy;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Emamie\Trader\Services\Contracts\MessageWaySmsServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Exception;

class AccountController extends Controller
{
    public function __construct(
        private readonly OtoTraderApiServiceInterface $apiService,
        private readonly MessageWaySmsServiceInterface $smsService
    ) {
    }

    /**
     * Proxy POST /api/Account/Login
     */
    public function login(Request $request): JsonResponse
    {
        try {
            $requestData = $request->all();
            $username = $requestData['userName'] ?? $requestData['username'] ?? null;
            $password = $requestData['password'] ?? null;
            $mobile = $requestData['mobile'] ?? $requestData['phone'] ?? $username; // Assume username might be mobile

            $response = $this->apiService->post(
                '/api/Account/Login',
                $requestData
            );

            $responseData = $response->json();
            $responseBody = trim($response->body());

            // Check if response is a numeric code (like "243404")
            // The response might be a plain numeric string, quoted string, or wrapped in JSON
            $code = null;
            
            // First, try to detect if response body is directly a numeric code
            if (preg_match('/^"?(\d+)"?$/', $responseBody, $matches)) {
                $code = $matches[1];
            } elseif (is_array($responseData)) {
                // Check common JSON response fields
                if (isset($responseData['code']) && is_numeric($responseData['code'])) {
                    $code = (string) $responseData['code'];
                } elseif (isset($responseData['data']) && is_numeric($responseData['data'])) {
                    $code = (string) $responseData['data'];
                } elseif (isset($responseData['token']) && is_numeric($responseData['token'])) {
                    $code = (string) $responseData['token'];
                } elseif (count($responseData) === 1) {
                    // If response has single element, check if it's numeric
                    $firstValue = reset($responseData);
                    if (is_numeric($firstValue)) {
                        $code = (string) $firstValue;
                    }
                }
            } elseif (is_string($responseData) && preg_match('/^"?(\d+)"?$/', $responseData, $matches)) {
                $code = $matches[1];
            }

            // If we got a numeric code, store it in Redis and send SMS
            if ($code && $username && $password) {
                // Store username+code as key, password as value, expire in 1 minute (60 seconds)
                $redisKey = "ototrader_login:{$username}:{$code}";
                Redis::setex($redisKey, 60, $password);

                Log::info('OtoTrader Login Code Stored', [
                    'username' => $username,
                    'code' => $code,
                    'redis_key' => $redisKey,
                ]);

                // TEMPORARILY DISABLED: Send SMS via MessageWay
                // try {
                //     // Get template ID from config or use default
                //     $templateID = config('trader.sms.messageway.otp_pattern');
                //     
                //     if ($templateID) {
                //         $this->smsService->sendOtp($mobile, (int) $templateID, [
                //             'code' => $code,
                //         ]);
                //     } else {
                //         // Fallback: send as regular SMS with code in message
                //         // Note: MessageWay requires templateID, so we'll log a warning if not configured
                //         Log::warning('MessageWay OTP template not configured', [
                //             'mobile' => $mobile,
                //             'code' => $code,
                //         ]);
                //     }
                // } catch (Exception $smsException) {
                //     Log::error('Failed to send SMS via MessageWay', [
                //         'mobile' => $mobile,
                //         'code' => $code,
                //         'error' => $smsException->getMessage(),
                //     ]);
                //     // Don't fail the request if SMS fails
                // }

                // TEMPORARILY: Return code in response instead of sending SMS
                return response()->json([
                    'success' => true,
                    'message' => 'Verification code (SMS disabled for testing)',
                    'code' => $code,
                ], 200);
            }

            // If not a numeric code, return the original response
            return response()->json($responseData, $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Account/LoginTwoFactor
     */
    public function loginTwoFactor(Request $request): JsonResponse
    {
        try {
            $requestData = $request->all();
            $username = $requestData['userName'] ?? $requestData['username'] ?? null;
            $token = $requestData['token'] ?? $requestData['code'] ?? null;

            if (!$username || !$token) {
                return ApiResponseClass::sendResponse([], 'Username and token are required', 400);
            }

            // Check if username+token key exists in Redis
            $redisKey = "ototrader_login:{$username}:{$token}";
            $password = Redis::get($redisKey);

            if (!$password) {
                return ApiResponseClass::sendResponse([], 'Invalid or expired verification code', 400);
            }

            // Prepare request with token, username, and password
            $loginData = [
                'userName' => $username,
                'token' => $token,
                'password' => $password,
            ];

            // Merge with any other fields from original request
            $loginData = array_merge($requestData, $loginData);

            Log::info('OtoTrader LoginTwoFactor', [
                'username' => $username,
                'has_password' => !empty($password),
            ]);

            $response = $this->apiService->post(
                '/api/Account/LoginTwoFactor',
                $loginData
            );

            // Delete the Redis key after successful login attempt
            Redis::del($redisKey);

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Account/Register
     */
    public function register(Request $request): JsonResponse
    {
        try {
            $response = $this->apiService->post(
                '/api/Account/Register',
                $request->all()
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Account/GetProfile
     */
    public function getProfile(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Account/GetProfile',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Account/EditProfile
     */
    public function editProfile(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Account/EditProfile',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Account/ChangePassword
     */
    public function changePassword(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->post(
                '/api/Account/ChangePassword',
                $request->all(),
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Account/ForgotPassword
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        try {
            $response = $this->apiService->post(
                '/api/Account/ForgotPassword',
                $request->all()
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy POST /api/Account/ResetPassword
     */
    public function resetPassword(Request $request): JsonResponse
    {
        try {
            $response = $this->apiService->post(
                '/api/Account/ResetPassword',
                $request->all()
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

    /**
     * Proxy GET /api/Account/GetUserRoles
     */
    public function getUserRoles(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('bearer_token');
            $response = $this->apiService->get(
                '/api/Account/GetUserRoles',
                [],
                $token
            );

            return response()->json($response->json(), $response->status());
        } catch (Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }
}

