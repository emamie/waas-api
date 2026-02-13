<?php

namespace Emamie\Trader\Http\Middleware;

use Closure;
use Emamie\Trader\Classes\ApiResponseClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;

class SysAdmin
{
    /**
     * System admin phone numbers
     */
    private const SYS_ADMIN_PHONES = [
        '09151089133',
        '09305022468',
    ];

    /**
     * Handle an incoming request.
     *
     * Check if the current user (from JWT token) is a system admin.
     * Blocks access with 401/403 if not authorized.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Get bearer token from request
            $token = $request->attributes->get('bearer_token');
            
            if (!$token) {
                $authHeader = $request->header('Authorization');
                if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
                    $token = trim($matches[1], '"\'');
                }
            } else {
                $token = trim($token, '"\'');
            }
            
            if (!$token) {
                Log::warning('SysAdmin: No token provided');
                return ApiResponseClass::sendError('توکن احراز هویت ارسال نشده است.', 401);
            }
            
            // Get mobile from Redis using token
            $mobile = $this->getMobileFromRedis($token);
            
            if (!$mobile) {
                Log::warning('SysAdmin: Mobile not found in Redis for token', [
                    'token_preview' => substr($token, 0, 20) . '...',
                ]);
                return ApiResponseClass::sendError('دسترسی به مدیریت سیستم امکان‌پذیر نیست. لطفاً مجدداً وارد شوید.', 403);
            }
            
            $normalizedMobile = $this->normalizeMobile($mobile);
            $isSysAdmin = $normalizedMobile && in_array($normalizedMobile, self::SYS_ADMIN_PHONES);
            
            if (!$isSysAdmin) {
                Log::warning('SysAdmin: Mobile not in sysadmin list', [
                    'mobile' => $normalizedMobile ?? $mobile,
                ]);
                return ApiResponseClass::sendError('شما دسترسی به مدیریت سیستم را ندارید.', 403);
            }
            
            // Add sysadmin status to request attributes
            $request->attributes->set('sysadmin', true);
            
            return $next($request);
        } catch (\Exception $e) {
            Log::warning('Failed to check sysadmin status', [
                'error' => $e->getMessage(),
            ]);
            
            return ApiResponseClass::sendError('خطا در بررسی دسترسی مدیریت سیستم.', 403);
        }
    }

    /**
     * Get mobile number from Redis using token
     */
    private function getMobileFromRedis(string $token): ?string
    {
        try {
            // Normalize token by removing quotes
            $normalizedToken = trim($token, '"\'');
            
            // Try to get mobile from Redis using token_mobile key
            $tokenMobileKey = "token_mobile:{$normalizedToken}";
            $mobile = Redis::get($tokenMobileKey);
            
            if ($mobile) {
                return $mobile;
            }
            
            // If not found, try searching through admin_session keys
            // This is a fallback for tokens that were stored before we added token_mobile mapping
            $pattern = "admin_session:*";
            $sessionKeys = Redis::keys($pattern);
            
            if ($sessionKeys === false || !is_array($sessionKeys)) {
                return null;
            }
            
            // Get Redis prefix to remove it from keys
            $redisPrefix = config('database.redis.options.prefix', '');
            
            foreach ($sessionKeys as $sessionKeyWithPrefix) {
                // Remove Redis prefix from key
                $sessionKey = $sessionKeyWithPrefix;
                if ($redisPrefix && strpos($sessionKey, $redisPrefix) === 0) {
                    $sessionKey = substr($sessionKey, strlen($redisPrefix));
                }
                
                $sessionToken = Redis::get($sessionKey);
                $normalizedSessionToken = trim($sessionToken ?? '', '"\'');
                
                // If session token matches current token, extract site ID and get mobile from site
                if ($normalizedSessionToken && $normalizedSessionToken === $normalizedToken) {
                    // Extract site ID from key (format: admin_session:{site_id})
                    $siteId = str_replace('admin_session:', '', $sessionKey);
                    
                    // Get site and return admin_mobile
                    $site = \Emamie\Trader\Models\Site::find($siteId);
                    if ($site && $site->admin_mobile) {
                        return $site->admin_mobile;
                    }
                }
            }
            
            return null;
        } catch (\Exception $e) {
            Log::debug('Failed to get mobile from Redis', [
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Normalize mobile number to 09xxxxxxxxx format
     */
    private function normalizeMobile(?string $mobile): ?string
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
        
        // Try fixMobile function if available
        if (function_exists('fixMobile')) {
            return fixMobile($mobile);
        }
        
        return null;
    }
}
