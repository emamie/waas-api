<?php

namespace Emamie\Base\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\Cache;
use Firebase\JWT\JWT;
use Firebase\JWT\JWK;
use Firebase\JWT\Key;
use App\Repositories\Contracts\UserRepositoryInterface;

class AppAuthServerService
{
    protected $publicKey;
    protected $privateKey;
    protected $passphrase;
    protected $issuer;
    protected $jwtTTL;
    protected $refreshTokenService; 
    
    public function __construct(
        private UserRepositoryInterface $userRepositoryInterface
    )
    {
        $this->publicKey = config('auth.app.public_key');
        $this->privateKey = config('auth.app.private_key');
        $this->passphrase = config('auth.app.private_key_passphrase');
        $this->issuer = config('auth.app.issuer');
        $this->jwtTTL = (int)config('auth.app.jwt_ttl');
        $this->refreshTokenService = new AppRefreshTokenService();
    }

    function createToken($user) {
        
        $privateKey = $this->getPrivateKey();
    
        $payload = [
            'iss' => $this->issuer,  // url سایت تولید کننده توکن
            'iat' => time(),                   // زمان ایجاد توکن
            'exp' => time() + $this->jwtTTL,             // زمان انقضا
            'nbf' => time(),                   // غیر معتبر قبل از این زمان
            'jti' => uniqid('', true),       // شناسه‌ی منحصربه‌فرد توکن
            'sub' => $user->id,                // آی‌دی کاربر
            'prv' => 'haram-api',                // شناسه‌ی ارائه‌دهنده یا داده‌ی مورد نظر
            'mobile' => $user->mobile,                // موبایل کاربر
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

    function createRefreshToken($user) {
        
        return $this->refreshTokenService->generateRefreshToken($user);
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
    public function revokeAllUserRefreshTokens(string $userId): bool
    {
        return $this->refreshTokenService->revokeAllUserRefreshTokens($userId);
    }

    public function getPrivateKey()
    {
        return Cache::remember('waas_app_private_key', 3600, function () {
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
        return Cache::remember('waas_app_kid', 3600, function () {
            $publicKeyPem = base64_decode($this->publicKey);
            return sha1($publicKeyPem);
        });
    }

    public function createTokens($mobile, $project): array
    {
        $user = $this->userRepositoryInterface->firstOrCreate($mobile, $project);

        $access_token = $this->createToken($user);
        $refresh_token = $this->createRefreshToken($user);

        return [$access_token, $refresh_token];
    }
}
