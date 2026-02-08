<?php

namespace Emamie\Trader\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Emamie\Trader\Models\Site;
use Emamie\Trader\Classes\ApiResponseClass;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthorizeSiteOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Get JWT token from request - handle both bearerToken() and manual extraction
            $token = $request->bearerToken();
            
            // If bearerToken() doesn't work, try manual extraction (handles quotes in header)
            if (!$token) {
                $authHeader = $request->header('Authorization');
                if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
                    $token = $matches[1];
                }
            }
            
            if (!$token) {
                throw new HttpException(401, 'دسترسی به این بخش نیازمند ورود به حساب کاربری می‌باشد.');
            }

            // Find site by checking Redis sessions
            // Search for session key that matches this token using Redis pattern matching
            $site = null;
            
            // Normalize token by removing quotes (consistent with AccountController)
            // Handle case where token might have quotes from Authorization header
            $normalizedToken = trim($token, '"\'');
            
            // Get all admin session keys from Redis
            $pattern = "admin_session:*";
            $sessionKeys = Redis::keys($pattern);
            
            // Handle case where keys() returns false or empty array
            if ($sessionKeys === false) {
                $sessionKeys = [];
            }
            if (!is_array($sessionKeys)) {
                $sessionKeys = [];
            }
            
            // Get Redis prefix to remove it from keys returned by Redis::keys()
            $redisPrefix = config('database.redis.options.prefix', '');
            
            Log::debug('AuthorizeSiteOwner: Searching for site', [
                'token_length' => strlen($normalizedToken),
                'token_preview' => substr($normalizedToken, 0, 20) . '...',
                'session_keys_count' => count($sessionKeys),
                'session_keys' => $sessionKeys,
                'redis_prefix' => $redisPrefix,
            ]);
            
            foreach ($sessionKeys as $sessionKeyWithPrefix) {
                // Remove Redis prefix from key before using Redis::get()
                // Redis::keys() returns keys with prefix, but Redis::get() adds prefix again
                $sessionKey = $sessionKeyWithPrefix;
                if ($redisPrefix && strpos($sessionKey, $redisPrefix) === 0) {
                    $sessionKey = substr($sessionKey, strlen($redisPrefix));
                }
                
                $sessionToken = Redis::get($sessionKey);
                
                // Normalize session token by removing quotes for comparison
                $normalizedSessionToken = trim($sessionToken ?? '', '"\'');

                Log::debug('AuthorizeSiteOwner: Checking session', [
                    'session_key_with_prefix' => $sessionKeyWithPrefix,
                    'session_key_without_prefix' => $sessionKey,
                    'session_token_length' => strlen($normalizedSessionToken ?? ''),
                    'session_token_preview' => substr($normalizedSessionToken ?? '', 0, 20) . '...',
                    'tokens_match' => $normalizedSessionToken === $normalizedToken,
                ]);

                // If session exists and matches current token, extract site ID
                if ($normalizedSessionToken && $normalizedSessionToken === $normalizedToken) {
                    // Extract site ID from key (format: admin_session:{site_id})
                    // sessionKey is already without prefix at this point
                    $siteId = $sessionKey;
                    if (strpos($siteId, 'admin_session:') !== false) {
                        $siteId = str_replace('admin_session:', '', $siteId);
                    } else {
                        // Fallback: try to extract UUID or numeric ID
                        $siteId = preg_replace('/[^a-zA-Z0-9\-]/', '', $siteId);
                    }
                    
                    Log::debug('AuthorizeSiteOwner: Token matched, looking for site', [
                        'extracted_site_id' => $siteId,
                    ]);
                    
                    $site = Site::find($siteId);
                    
                    if ($site) {
                        Log::debug('AuthorizeSiteOwner: Site found', [
                            'site_id' => $site->id,
                            'site_domain' => $site->domain,
                        ]);
                        break;
                    }
                }
            }

            if (!$site) {
                Log::warning('AuthorizeSiteOwner: Site not found', [
                    'token_length' => strlen($normalizedToken),
                    'session_keys_checked' => count($sessionKeys),
                    'current_domain' => $request->getHost() . ($request->getPort() && !in_array($request->getPort(), [80, 443]) ? ':' . $request->getPort() : ''),
                ]);
                throw new HttpException(403, 'شما دسترسی به این سایت را ندارید.');
            }

            // Verify that current host matches site domain
            $currentHost = $request->getHost();
            $currentPort = $request->getPort();
            $currentDomain = $currentHost . ($currentPort && !in_array($currentPort, [80, 443]) ? ':' . $currentPort : '');
            
            if ($site->domain !== $currentDomain) {
                throw new HttpException(403, 'دامنه درخواست با دامنه سایت ثبت شده مطابقت ندارد.');
            }

            // Store site in request attributes for use in controller
            $request->attributes->set('trader_site', $site);
            $request->attributes->set('trader_site_id', $site->id);

            return $next($request);
        } catch (HttpException $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), $e->getStatusCode());
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse([], $e->getMessage(), 500);
        }
    }

}

