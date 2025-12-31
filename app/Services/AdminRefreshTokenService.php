<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;
use Exception;
use Carbon\Carbon;

class AdminRefreshTokenService
{
    protected $refreshTokenTTL;
    protected $redisPrefix;

    public function __construct()
    {
        $this->refreshTokenTTL = (int)config('auth.admin.jwt_refresh_ttl', 2592000); // 30 days default
        $this->redisPrefix = config('cache.prefix', 'laravel_database_') . 'admin_refresh_tokens:';
    }

    /**
     * Generate a new refresh token and store it in Redis
     */
    public function generateRefreshToken($admin): string
    {
        // Generate a secure random token (128 characters)
        $refreshToken = bin2hex(random_bytes(64));
        $expiresAt = time() + $this->refreshTokenTTL;
        
        // Store refresh token metadata in Redis
        $tokenData = [
            'admin_id' => $admin->id,
            'username' => $admin->username,
            'created_at' => time(),
            'expires_at' => $expiresAt,
            'is_active' => true,
            'last_used_at' => time(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ];

        // Store with TTL using the token as key
        Redis::setex(
            $this->redisPrefix . $refreshToken,
            $this->refreshTokenTTL,
            json_encode($tokenData)
        );

        // Also store by admin ID for easy cleanup
        Redis::sadd($this->redisPrefix . 'admin:' . $admin->id, $refreshToken);
        Redis::expire($this->redisPrefix . 'admin:' . $admin->id, $this->refreshTokenTTL);

        return $refreshToken;
    }

    /**
     * Validate refresh token and return admin data
     */
    public function validateRefreshToken(string $refreshToken): ?array
    {
        try {
            // Check if token exists in Redis
            $tokenData = Redis::get($this->redisPrefix . $refreshToken);
            
            if (!$tokenData) {
                return null;
            }

            $tokenInfo = json_decode($tokenData, true);
            
            // Check if token is still active
            if (!$tokenInfo['is_active'] || $tokenInfo['expires_at'] < time()) {
                // Clean up expired token
                $this->revokeRefreshToken($refreshToken);
                return null;
            }

            // Update last used timestamp
            $tokenInfo['last_used_at'] = time();
            Redis::setex(
                $this->redisPrefix . $refreshToken,
                $this->refreshTokenTTL,
                json_encode($tokenInfo)
            );

            return [
                'admin_id' => $tokenInfo['admin_id'],
                'username' => $tokenInfo['username'],
                'token' => $refreshToken
            ];

        } catch (Exception $e) {
            \Log::error('Refresh token validation failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Revoke a specific refresh token
     */
    public function revokeRefreshToken(string $refreshToken): bool
    {
        try {
            // Get token data to find admin ID
            $tokenData = Redis::get($this->redisPrefix . $refreshToken);
            
            if ($tokenData) {
                $tokenInfo = json_decode($tokenData, true);
                $adminId = $tokenInfo['admin_id'];
                
                // Remove from admin's token set
                Redis::srem($this->redisPrefix . 'admin:' . $adminId, $refreshToken);
            }
            
            // Remove the token
            Redis::del($this->redisPrefix . $refreshToken);
            
            return true;
        } catch (Exception $e) {
            \Log::error('Failed to revoke refresh token: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Revoke all refresh tokens for a specific admin
     */
    public function revokeAllAdminRefreshTokens(string $adminId): bool
    {
        try {
            $refreshTokens = Redis::smembers($this->redisPrefix . 'admin:' . $adminId);
            
            foreach ($refreshTokens as $refreshToken) {
                Redis::del($this->redisPrefix . $refreshToken);
            }
            
            Redis::del($this->redisPrefix . 'admin:' . $adminId);
            
            return true;
        } catch (Exception $e) {
            \Log::error('Failed to revoke all admin refresh tokens: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate new access token using refresh token
     */
    public function generateAccessTokenFromRefreshToken(string $refreshToken, $adminAuthServerService): ?array
    {
        $adminData = $this->validateRefreshToken($refreshToken);
        
        if (!$adminData) {
            return null;
        }

        // Create admin object for existing createToken method
        $admin = (object)[
            'id' => $adminData['admin_id'],
            'username' => $adminData['username']
        ];

        // Generate new access token using existing method
        $accessToken = $adminAuthServerService->createToken($admin);
        
        // Update the existing refresh token with new expiration time and content
        $this->updateRefreshToken($refreshToken, $adminData);

        return [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken, // Return the same refresh token
            'token_type' => 'Bearer',
            'expires_in' => (int)config('auth.admin.jwt_ttl')
        ];
    }

    /**
     * Update existing refresh token with new content and expiration time
     */
    private function updateRefreshToken(string $refreshToken, array $adminData): bool
    {
        try {
            $expiresAt = time() + $this->refreshTokenTTL;
            
            // Update refresh token metadata in Redis
            $tokenData = [
                'admin_id' => $adminData['admin_id'],
                'username' => $adminData['username'],
                'created_at' => $adminData['created_at'] ?? time(), // Keep original creation time
                'expires_at' => $expiresAt,
                'is_active' => true,
                'last_used_at' => time(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ];

            // Update with new TTL using the same token as key
            Redis::setex(
                $this->redisPrefix . $refreshToken,
                $this->refreshTokenTTL,
                json_encode($tokenData)
            );

            return true;
        } catch (Exception $e) {
            \Log::error('Failed to update refresh token: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate new refresh token for existing admin (for token rotation)
     */
    private function generateRefreshTokenById(string $adminId, string $username): string
    {
        $admin = (object)['id' => $adminId, 'username' => $username];
        return $this->generateRefreshToken($admin);
    }


    /**
     * Get active refresh tokens for an admin
     */
    public function getAdminActiveRefreshTokens(string $adminId): array
    {
        try {
            $refreshTokens = Redis::smembers($this->redisPrefix . 'admin:' . $adminId);
            $tokens = [];
            
            foreach ($refreshTokens as $refreshToken) {
                $tokenData = Redis::get($this->redisPrefix . $refreshToken);
                if ($tokenData) {
                    $tokenInfo = json_decode($tokenData, true);
                    if ($tokenInfo['is_active'] && $tokenInfo['expires_at'] > time()) {
                        $tokens[] = [
                            'token' => $refreshToken,
                            'created_at' => Carbon::createFromTimestamp($tokenInfo['created_at']),
                            'last_used_at' => Carbon::createFromTimestamp($tokenInfo['last_used_at']),
                            'expires_at' => Carbon::createFromTimestamp($tokenInfo['expires_at']),
                            'ip_address' => $tokenInfo['ip_address'],
                            'user_agent' => $tokenInfo['user_agent']
                        ];
                    }
                }
            }
            
            return $tokens;
        } catch (Exception $e) {
            \Log::error('Failed to get admin refresh tokens: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Clean up expired tokens
     */
    public function cleanupExpiredTokens(): int
    {
        try {
            $pattern = $this->redisPrefix . '*';
            $keys = Redis::keys($pattern);
            $cleaned = 0;
            
            foreach ($keys as $key) {
                // Skip admin index keys
                if (strpos($key, ':admin:') !== false) {
                    continue;
                }
                
                $tokenData = Redis::get($key);
                if ($tokenData) {
                    $tokenInfo = json_decode($tokenData, true);
                    if ($tokenInfo['expires_at'] < time()) {
                        $refreshToken = str_replace($this->redisPrefix, '', $key);
                        $this->revokeRefreshToken($refreshToken);
                        $cleaned++;
                    }
                }
            }
            
            return $cleaned;
        } catch (Exception $e) {
            \Log::error('Failed to cleanup expired tokens: ' . $e->getMessage());
            return 0;
        }
    }

}
