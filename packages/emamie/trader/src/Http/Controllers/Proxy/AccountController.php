<?php

namespace Emamie\Trader\Http\Controllers\Proxy;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Emamie\Trader\Services\Contracts\MessageWaySmsServiceInterface;
use Emamie\Trader\Models\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Exception;
use Firebase\JWT\JWT;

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

            $responseBody = trim($response->body());
            $statusCode = $response->status();

            // If login was successful, responseBody is the JWT token itself (as string)
            // If it's not a string or empty, it means an error occurred
            if ($statusCode === 200 && is_string($responseBody) && !empty($responseBody)) {
                try {
                    // Extract mobile from username sent by user
                    $mobile = null;
                    if ($username && function_exists('fixMobile')) {
                        $mobile = fixMobile($username);
                    } elseif ($username) {
                        // Fallback: try to normalize mobile format manually
                        $mobile = $this->normalizeMobile($username);
                    }
                    
                    // Check if user is sysadmin
                    $isSysAdmin = $this->isSysAdmin($mobile);
                    
                    // Store token to mobile mapping in Redis for middleware to use
                    if ($mobile) {
                        $tokenToStore = trim($responseBody, '"\'');
                        $tokenMobileKey = "token_mobile:{$tokenToStore}";
                        $ttl = config('trader.admin_session_ttl', 86400);
                        Redis::setex($tokenMobileKey, $ttl, $mobile);
                        
                        Log::debug('Token to mobile mapping stored in Redis', [
                            'token_mobile_key' => $tokenMobileKey,
                            'mobile' => $mobile,
                        ]);
                    }
                    
                    if ($mobile) {
                        Log::info('LoginTwoFactor: Starting admin session setup', [
                            'mobile' => $mobile,
                            'username' => $username,
                        ]);
                        
                        // Get current host
                        $currentHost = $request->getHost();
                        $currentPort = $request->getPort();
                        $currentDomain = $currentHost . ($currentPort && !in_array($currentPort, [80, 443]) ? ':' . $currentPort : '');
                        
                        Log::info('LoginTwoFactor: Domain constructed', [
                            'current_host' => $currentHost,
                            'current_port' => $currentPort,
                            'current_domain' => $currentDomain,
                        ]);
                        
                        // Check if mobile matches any site admin mobile
                        // Compare mobile in normalized format (handle both 09xxxxxxxxx and 989xxxxxxxxx formats)
                        // Pass domain to avoid duplicates when same mobile is used in multiple sites
                        $site = $this->findSiteByAdminMobile($mobile, $currentDomain);
                        
                        Log::info('LoginTwoFactor: Site lookup result', [
                            'mobile' => $mobile,
                            'current_domain' => $currentDomain,
                            'site_found' => $site !== null,
                            'site_id' => $site?->id,
                            'site_domain' => $site?->domain,
                            'site_admin_mobile' => $site?->admin_mobile,
                        ]);
                        
                        if ($site) {
                            // Verify that current host matches site domain
                            if ($site->domain !== $currentDomain) {
                                Log::warning('LoginTwoFactor: Domain mismatch', [
                                    'site_domain' => $site->domain,
                                    'current_domain' => $currentDomain,
                                    'mobile' => $mobile,
                                    'domain_match' => false,
                                ]);
                                // Return error if domain doesn't match
                                //return ApiResponseClass::sendResponse([], 'دامنه درخواست با دامنه سایت ثبت شده مطابقت ندارد.', 403);
                            } else {
                                Log::info('LoginTwoFactor: Domain match confirmed, storing admin session', [
                                    'site_domain' => $site->domain,
                                    'current_domain' => $currentDomain,
                                ]);
                            
                                // Store JWT in Redis as admin session
                                $sessionKey = "admin_session:{$site->id}";
                                // Store JWT with expiration (default 24 hours = 86400 seconds)
                                // Remove quotes from token if present
                                $tokenToStore = trim($responseBody, '"\'');
                                $ttl = config('trader.admin_session_ttl', 86400);
                                
                                Log::info('LoginTwoFactor: Storing admin session in Redis', [
                                    'session_key' => $sessionKey,
                                    'token_preview' => substr($tokenToStore, 0, 20) . '...',
                                    'token_length' => strlen($tokenToStore),
                                    'ttl' => $ttl,
                                ]);
                                
                                Redis::setex($sessionKey, $ttl, $tokenToStore);
                                
                                Log::info('LoginTwoFactor: Admin session stored successfully', [
                                    'site_id' => $site->id,
                                    'mobile' => $mobile,
                                    'username' => $username,
                                    'session_key' => $sessionKey,
                                    'domain' => $currentDomain,
                                ]);
                            }
                        } else {
                            Log::warning('LoginTwoFactor: No site found for mobile', [
                                'mobile' => $mobile,
                            ]);
                        }
                    } else {
                        Log::warning('LoginTwoFactor: Mobile is null or empty', [
                            'username' => $username,
                        ]);
                    }
                    
                    // If user is sysadmin, return JSON response with is_sysadmin field
                    if ($isSysAdmin) {
                        return response()->json([
                            'token' => $responseBody,
                            'is_sysadmin' => true,
                        ], $statusCode);
                    }
                } catch (Exception $e) {
                    // Log error but don't fail the request
                    Log::warning('Failed to store admin session', [
                        'error' => $e->getMessage(),
                        'username' => $username,
                    ]);
                }
            }

            // Return the response body as-is (it's the JWT token string)
            // Create JsonResponse with the token string as JSON-encoded string
            // The token will be returned as a JSON string value (quoted)
            return new JsonResponse($responseBody, $statusCode);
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

            $responseData = $response->json();
            $statusCode = $response->status();

            // Check if user is admin (has active session in Redis)
            $isAdmin = false;
            $mobile = null;
            if ($token && $responseData !== null) {
                try {
                    Log::info('GetProfile: Starting admin check', [
                        'has_token' => !empty($token),
                        'token_preview' => substr($token ?? '', 0, 20) . '...',
                    ]);
                    
                    // Extract mobile from GetProfile response data
                    $mobile = null;
                    
                    // Try different possible field names for mobile in response
                    if (is_array($responseData)) {
                        $mobile = $responseData['mobile'] ?? $responseData['phone'] ?? $responseData['userName'] ?? $responseData['username'] ?? null;
                    } elseif (is_object($responseData)) {
                        $mobile = $responseData->mobile ?? $responseData->phone ?? $responseData->userName ?? $responseData->username ?? null;
                    }
                    
                    Log::info('GetProfile: Mobile extracted from response', [
                        'mobile_raw' => $mobile,
                        'response_keys' => is_array($responseData) ? array_keys($responseData) : 'object',
                    ]);
                    
                    // Normalize mobile format
                    if ($mobile && function_exists('fixMobile')) {
                        $mobile = fixMobile($mobile);
                    } elseif ($mobile) {
                        $mobile = $this->normalizeMobile($mobile);
                    }
                    
                    Log::info('GetProfile: Mobile normalized', [
                        'mobile_normalized' => $mobile,
                    ]);
                    
                    // Store token_mobile in Redis for SysAdmin middleware (and refresh if expired)
                    if ($mobile) {
                        $tokenToStore = trim($token ?? '', '"\'');
                        if ($tokenToStore) {
                            $tokenMobileKey = "token_mobile:{$tokenToStore}";
                            $ttl = config('trader.admin_session_ttl', 86400);
                            Redis::setex($tokenMobileKey, $ttl, $mobile);
                            Log::debug('GetProfile: Token to mobile mapping stored in Redis', [
                                'token_mobile_key' => $tokenMobileKey,
                                'mobile' => $mobile,
                            ]);
                        }
                    }
                    
                    if ($mobile) {
                        // Get current host
                        $currentHost = $request->getHost();
                        $currentPort = $request->getPort();
                        $currentDomain = $currentHost . ($currentPort && !in_array($currentPort, [80, 443]) ? ':' . $currentPort : '');
                        
                        Log::info('GetProfile: Domain constructed', [
                            'current_host' => $currentHost,
                            'current_port' => $currentPort,
                            'current_domain' => $currentDomain,
                        ]);
                        
                        // Check if mobile matches any site admin mobile
                        // Compare mobile in normalized format (handle both 09xxxxxxxxx and 989xxxxxxxxx formats)
                        // Pass domain to avoid duplicates when same mobile is used in multiple sites
                        $site = $this->findSiteByAdminMobile($mobile, $currentDomain);
                        
                        Log::info('GetProfile: Site lookup result', [
                            'mobile' => $mobile,
                            'current_domain' => $currentDomain,
                            'site_found' => $site !== null,
                            'site_id' => $site?->id,
                            'site_domain' => $site?->domain,
                            'site_admin_mobile' => $site?->admin_mobile,
                        ]);
                        
                        if ($site) {
                            // Verify that current host matches site domain
                            if ($site->domain !== $currentDomain) {
                                Log::warning('GetProfile: Domain mismatch', [
                                    'site_domain' => $site->domain,
                                    'current_domain' => $currentDomain,
                                    'mobile' => $mobile,
                                    'domain_match' => false,
                                ]);
                                // Don't set is_admin if domain doesn't match, but don't fail the request
                                // The user is not admin if domain doesn't match
                            } else {
                                Log::info('GetProfile: Domain match confirmed', [
                                    'site_domain' => $site->domain,
                                    'current_domain' => $currentDomain,
                                ]);
                                
                                // Check if active session exists in Redis
                                $sessionKey = "admin_session:{$site->id}";
                                $sessionToken = Redis::get($sessionKey);
                                
                                Log::info('GetProfile: Redis session check', [
                                    'session_key' => $sessionKey,
                                    'session_exists' => $sessionToken !== null,
                                    'session_token_preview' => $sessionToken ? substr($sessionToken, 0, 20) . '...' : null,
                                ]);
                                
                                // Normalize tokens by removing quotes for comparison
                                $normalizedToken = trim($token ?? '', '"\'');
                                $normalizedSessionToken = trim($sessionToken ?? '', '"\'');
                                
                                Log::info('GetProfile: Token comparison', [
                                    'normalized_token_preview' => substr($normalizedToken, 0, 20) . '...',
                                    'normalized_session_token_preview' => $normalizedSessionToken ? substr($normalizedSessionToken, 0, 20) . '...' : null,
                                    'tokens_match' => $normalizedSessionToken && $normalizedSessionToken === $normalizedToken,
                                    'token_length' => strlen($normalizedToken),
                                    'session_token_length' => $normalizedSessionToken ? strlen($normalizedSessionToken) : 0,
                                ]);
                                
                                // User is admin if session exists and matches current token
                                if ($normalizedSessionToken && $normalizedSessionToken === $normalizedToken) {
                                    $isAdmin = true;
                                    Log::info('GetProfile: Admin status set to true', [
                                        'site_id' => $site->id,
                                        'mobile' => $mobile,
                                    ]);
                                } else {
                                    Log::warning('GetProfile: Admin status remains false', [
                                        'reason' => $normalizedSessionToken ? 'token_mismatch' : 'no_session',
                                        'site_id' => $site->id,
                                        'mobile' => $mobile,
                                    ]);
                                }
                            }
                        } else {
                            Log::warning('GetProfile: No site found for mobile', [
                                'mobile' => $mobile,
                            ]);
                        }
                    } else {
                        Log::warning('GetProfile: Mobile is null or empty', [
                            'response_data_type' => gettype($responseData),
                        ]);
                    }
                } catch (Exception $e) {
                    // Log error but don't fail the request
                    Log::error('GetProfile: Failed to check admin status', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            } else {
                Log::warning('GetProfile: Skipping admin check', [
                    'has_token' => !empty($token),
                    'has_response_data' => $responseData !== null,
                ]);
            }

            // Get sysadmin status (from middleware if available, or check mobile from response)
            $isSysAdmin = $request->attributes->get('sysadmin', false);
            if (!$isSysAdmin && isset($mobile) && $mobile) {
                $isSysAdmin = $this->isSysAdmin($mobile);
            }

            // Add is_admin and is_sysadmin fields to response if it's an array or object
            if (is_array($responseData)) {
                $responseData['is_admin'] = $isAdmin;
                $responseData['is_sysadmin'] = $isSysAdmin;
            } elseif (is_object($responseData)) {
                $responseData->is_admin = $isAdmin;
                $responseData->is_sysadmin = $isSysAdmin;
            }

            return response()->json($responseData, $statusCode);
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

    /**
     * Normalize mobile number format
     */
    private function normalizeMobile(string $mobile): ?string
    {
        // Remove any non-digit characters except +
        $mobile = preg_replace('/[^\d+]/', '', $mobile);
        
        // Pattern to match Iranian mobile numbers
        $pattern = '/(\+98|0)?9\d{9}/';
        $matches = [];
        
        if (preg_match($pattern, $mobile, $matches)) {
            // Return in format: 09xxxxxxxxx
            return '0' . substr($matches[0], -10);
        }
        
        return null;
    }

    /**
     * Normalize mobile to 09xxxxxxxxx format (handles 989xxxxxxxxx, 09xxxxxxxxx, 9xxxxxxxxx)
     */
    private function normalizeMobileTo09(string $mobile): ?string
    {
        if (!$mobile) {
            return null;
        }
        
        // Remove any non-digit characters
        $mobile = preg_replace('/[^\d]/', '', $mobile);
        
        // If starts with 989, remove 98 and add 0
        if (strlen($mobile) === 12 && strpos($mobile, '989') === 0) {
            return '0' . substr($mobile, 2);
        }
        
        // If starts with 98, remove 98 and add 0
        if (strlen($mobile) === 12 && strpos($mobile, '98') === 0) {
            return '0' . substr($mobile, 2);
        }
        
        // If starts with 09, return as is
        if (strpos($mobile, '09') === 0 && strlen($mobile) === 11) {
            return $mobile;
        }
        
        // If starts with 9 and has 10 digits, add 0
        if (strpos($mobile, '9') === 0 && strlen($mobile) === 10) {
            return '0' . $mobile;
        }
        
        // Try fixMobile as fallback
        if (function_exists('fixMobile')) {
            return fixMobile($mobile);
        }
        
        return $this->normalizeMobile($mobile);
    }

    /**
     * Find site by admin mobile and domain (handles both 09xxxxxxxxx and 989xxxxxxxxx formats)
     * 
     * @param string $mobile Admin mobile number
     * @param string|null $domain Current domain (optional, but recommended to avoid duplicates)
     * @return Site|null
     */
    private function findSiteByAdminMobile(string $mobile, ?string $domain = null): ?Site
    {
        // Normalize the input mobile to 09xxxxxxxxx format
        $normalizedMobile = $this->normalizeMobileTo09($mobile);
        
        if (!$normalizedMobile) {
            return null;
        }
        
        // Build query with mobile match
        $query = Site::where(function ($q) use ($normalizedMobile, $mobile) {
            $q->where('admin_mobile', $normalizedMobile)
              ->orWhere('admin_mobile', $mobile);
        });
        
        // If domain is provided, also filter by domain to avoid duplicates
        if ($domain) {
            $query->where('domain', $domain);
        }
        
        // Try direct match first
        $site = $query->first();
        if ($site) {
            return $site;
        }
        
        // If domain was provided but no match found, try without domain filter
        // (fallback for cases where domain might be slightly different)
        if ($domain) {
            $queryWithoutDomain = Site::where(function ($q) use ($normalizedMobile, $mobile) {
                $q->where('admin_mobile', $normalizedMobile)
                  ->orWhere('admin_mobile', $mobile);
            });
            
            $site = $queryWithoutDomain->first();
            if ($site) {
                return $site;
            }
        }
        
        // Try matching by normalizing database mobile values (fallback)
        $sites = Site::whereNotNull('admin_mobile')->get();
        
        foreach ($sites as $siteItem) {
            $dbMobile = $siteItem->admin_mobile;
            if (!$dbMobile) {
                continue;
            }
            
            // Normalize database mobile to 09xxxxxxxxx format
            $normalizedDbMobile = $this->normalizeMobileTo09($dbMobile);
            
            // Compare normalized values
            $mobileMatch = $normalizedDbMobile === $normalizedMobile || $dbMobile === $normalizedMobile || $normalizedDbMobile === $mobile;
            
            if ($mobileMatch) {
                // If domain is provided, also check domain match
                if ($domain && $siteItem->domain !== $domain) {
                    continue;
                }
                return $siteItem;
            }
        }
        
        return null;
    }

    /**
     * Check if mobile number belongs to a system admin
     */
    private function isSysAdmin(?string $mobile): bool
    {
        if (!$mobile) {
            return false;
        }
        
        // Normalize mobile to 09xxxxxxxxx format
        $normalizedMobile = $this->normalizeMobileTo09($mobile);
        
        if (!$normalizedMobile) {
            return false;
        }
        
        // System admin phone numbers
        $sysAdminPhones = [
            '09151089133',
            '09305022468',
        ];
        
        return in_array($normalizedMobile, $sysAdminPhones);
    }

}

