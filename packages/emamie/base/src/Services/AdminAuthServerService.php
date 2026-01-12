<?php

namespace Emamie\Base\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\Cache;
use Firebase\JWT\JWT;
use Firebase\JWT\JWK;
use Firebase\JWT\Key;

class AdminAuthServerService
{
    protected $publicKey;
    protected $privateKey;
    protected $passphrase;
    protected $issuer;
    protected $jwtTTL;
    protected $jwtRefreshTTL;
    protected $refreshTokenService;

    public function __construct()
    {
        $this->publicKey = config('auth.admin.public_key');
        $this->privateKey = config('auth.admin.private_key');
        $this->passphrase = config('auth.admin.private_key_passphrase');
        $this->issuer = config('auth.admin.issuer');
        $this->jwtTTL = (int)config('auth.admin.jwt_ttl');
        $this->jwtRefreshTTL = (int)config('auth.admin.jwt_refresh_ttl');
        $this->refreshTokenService = new AdminRefreshTokenService();
    }

    function createToken($admin) {
        
        $privateKey = $this->getPrivateKey();
    
        $payload = [
            'iss' => $this->issuer,  // url سایت تولید کننده توکن
            'iat' => time(),                   // زمان ایجاد توکن
            'exp' => time() + $this->jwtTTL,             // زمان انقضا
            'nbf' => time(),                   // غیر معتبر قبل از این زمان
            'jti' => uniqid('', true),       // شناسه‌ی منحصربه‌فرد توکن
            'sub' => $admin->id,                // آی‌دی کاربر
            'prv' => 'haram-api',                // شناسه‌ی ارائه‌دهنده یا داده‌ی مورد نظر
            'username' => $admin->username,                // موبایل کاربر
        ];
    
        // هدر سفارشی
        $headers = [
            'alg' => 'RS256',
            'typ' => 'JWT',
            'kid' => $this->getKid()  // شناسه کلید منحصر به فرد
        ];
    
        // تولید توکن
        $jwt = JWT::encode($payload, $privateKey, 'RS256', null, $headers);
        return $jwt;
    }

    function createRefreshToken($admin) {
        // Use Redis-based refresh token service
        return $this->refreshTokenService->generateRefreshToken($admin);
    }

    /**
     * Validate refresh token using Redis
     */
    public function validateRefreshToken(string $refreshToken): ?array
    {
        return $this->refreshTokenService->validateRefreshToken($refreshToken);
    }

    /**
     * Generate new access token from refresh token
     */
    public function generateAccessTokenFromRefreshToken(string $refreshToken): ?array
    {
        return $this->refreshTokenService->generateAccessTokenFromRefreshToken($refreshToken, $this);
    }

    /**
     * Revoke refresh token
     */
    public function revokeRefreshToken(string $tokenId): bool
    {
        return $this->refreshTokenService->revokeRefreshToken($tokenId);
    }

    /**
     * Revoke all refresh tokens for admin
     */
    public function revokeAllAdminRefreshTokens(string $adminId): bool
    {
        return $this->refreshTokenService->revokeAllAdminRefreshTokens($adminId);
    }

    public function getPrivateKey()
    {
        return Cache::remember('waas_admin_server_private_key', 3600, function () {
            $openSSLAsymmetricKey = openssl_pkey_get_private(base64_decode($this->privateKey), $this->passphrase);
            
            if ($openSSLAsymmetricKey) {
                openssl_pkey_export($openSSLAsymmetricKey, $privateKey);
                return $privateKey;
            }
            
            throw new Exception("Failed to load private key with passphrase");

        });
    }

    public function getKid()
    {
        return Cache::remember('waas_admin_server_kid', 3600, function () {
            $publicKeyPem = base64_decode($this->publicKey);
            return sha1($publicKeyPem);
        });
    }
}
