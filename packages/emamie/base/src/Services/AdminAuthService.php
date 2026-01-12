<?php

namespace Emamie\Base\Services;

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AdminAuthService {

    public static function get_payload(): array {

        JWT::$leeway = config('auth.admin.leeway', 60);

        $token = request()->bearerToken();

        throw_if(!$token, new HttpException(401, 'دسترسی به این بخش نیازمند ورود به حساب کاربری می‌باشد.'));

        // 1. check JWT structures
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new HttpException(401, 'Invalid token structure.');
        }

        list($header, $payload, $signature) = $parts;

        // 2. Decode header و payload
        $decodedHeader = json_decode(base64_decode($header), true);
        $decodedPayload = json_decode(base64_decode($payload), true);

        if (!$decodedHeader || !$decodedPayload) {
            throw new HttpException(401, 'Invalid token format.');
        }

        // 3. بررسی الگوریتم مورد استفاده در امضا (باید RS256 باشد)
        if ($decodedHeader['alg'] !== 'RS256') {
            throw new HttpException(401, 'Invalid algorithm. Expected RS256.');
        }

        // 5. بررسی امضای دیجیتال توکن
        $jwks = self::getPublicKeys();
        $keys = JWK::parseKeySet($jwks);

        $leeway = intval(config('auth.admin.leeway', 60)) ?? 120;

        try {
            JWT::$leeway = $leeway;
            JWT::decode($token, $keys);
        } catch (\Exception $e) {
            throw new HttpException(401, $e->getMessage());
        }

        // 6. بررسی claim های استاندارد
        self::validateClaims($decodedPayload);

        return $decodedPayload;
    }

    //===================================

    private static function getPublicKeys(): array {

        $keysUrl = config('auth.admin.base_url');
        $cacheKeysTtl = intval(config('auth.admin.cache_keys_ttl', 36000));

        // بررسی کش برای دریافت گواهی‌ها
        return Cache::remember('waas_admin_keys', $cacheKeysTtl, function() use($keysUrl) {
            $response = Http::get($keysUrl . '/admin/v1/keys');
            throw_if($response->failed(), new \Exception('Failed to retrieve public keys!'));
            return $response->json()['data'];
        });
    }

    private static function validateClaims($payload): void {

        $currentTimestamp = time();
        $clientId = config('auth.admin.client_id');
        $issuer = config('auth.admin.issuer', 'https://login.razavi.ir');

        // بررسی زمان انقضای توکن
        if ($payload['exp'] < $currentTimestamp) {
            throw new HttpException(401, 'Token has expired.');
        }

        // بررسی issuer (iss)
        // if ($payload['iss'] !== $issuer) {
        //     throw new HttpException(401, 'Invalid token issuer.');
        // }

        // بررسی audience (aud)
        // if ((is_array($payload['aud']) && !in_array($clientId, $payload['aud'])) || 
        //     (is_string($payload['aud']) && $payload['aud'] !== $clientId)) {
        //     throw new HttpException(401, 'Invalid token audience.');
        // }

        // user uuid
        if (!isset($payload['sub'])) {
            throw new HttpException(401, 'Invalid token uuid.');
        }

    }

}
