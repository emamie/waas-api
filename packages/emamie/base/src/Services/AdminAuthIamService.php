<?php

namespace Emamie\Base\Services;

use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\Cache;
use Firebase\JWT\JWT;
use Firebase\JWT\JWK;
use Firebase\JWT\Key;

class AdminAuthIamService
{
    protected $authTokenUrl;
    protected $authJwkUrl;
    protected $authAuthorizeUrl;
    protected $authIssuer;
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;
    protected $claims;

    public function __construct()
    {
        $this->authTokenUrl = config('iam.token_url');
        $this->authJwkUrl = config('iam.jwk_url');
        $this->authAuthorizeUrl = config('iam.authorize_url');
        $this->authIssuer = config('iam.issuer');
        $this->clientId = config('iam.client_id');
        $this->clientSecret = config('iam.clinet_secret');
        $this->redirectUri = config('iam.redirect_uri');
        $this->claims = array_fill_keys(config('iam.requested_claims'), null);
        $this->leeway = config('iam.leeway', 60);
    }

    public function getPublicKeys()
    {
        // بررسی کش برای دریافت گواهی‌ها
        return Cache::remember('iam_public_keys', 36000, function () {
            $response = Http::get($this->authJwkUrl);

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception('Failed to retrieve public keys.');
        });
    }

    public function validateToken($token)
    {
        JWT::$leeway = $this->leeway;

        // 1. check JWT structures
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new HttpException(400, 'Invalid token structure.');
        }

        list($header, $payload, $signature) = $parts;

        // 2. Decode header و payload
        $decodedHeader = json_decode(base64_decode($header), true);
        $decodedPayload = json_decode(base64_decode($payload), true);

        if (!$decodedHeader || !$decodedPayload) {
            throw new HttpException(400, 'Invalid token format.');
        }

        // 3. بررسی الگوریتم مورد استفاده در امضا (باید RS256 باشد)
        if ($decodedHeader['alg'] !== 'RS256') {
            throw new HttpException(400, 'Invalid algorithm. Expected RS256.');
        }

        // 5. بررسی امضای دیجیتال توکن
        $jwks = $this->getPublicKeys();
        try {
            // Add leeway for clock skew
            JWT::decode($token, JWK::parseKeySet($jwks));
        } catch (\Exception $e) {
            throw new HttpException(400, $e->getMessage());
        }

        // 6. بررسی claim های استاندارد
        $this->validateClaims($decodedPayload);

        return $decodedPayload;
    }

    // متد اعتبارسنجی claim های استاندارد
    private function validateClaims($payload)
    {
        $currentTimestamp = time();

        // بررسی زمان انقضای توکن
        if ($payload['exp'] < $currentTimestamp) {
            throw new HttpException(400, 'Token has expired.');
        }

        // بررسی issuer (iss)
        if ($payload['iss'] !== $this->authIssuer) {
            throw new HttpException(400, 'Invalid token issuer.');
        }

        // بررسی audience (aud)
        if ((is_array($payload['aud']) && !in_array($this->clientId, $payload['aud'])) || 
            (is_string($payload['aud']) && $payload['aud'] !== $this->clientId)) {
            throw new HttpException(400, 'Invalid token audience.');
        }
    }

    public function getRedirectUri($redirectUri=null)
    {
        $state = \Str::random(80);

        $redirect_url = $this->authAuthorizeUrl . '?' . http_build_query([
            'client_id' => $this->clientId,
            'redirect_uri' => $redirectUri ?? $this->redirectUri,
            'scope' => 'openid profile',
            'response_type' => 'code',
            'state' => $state, 
            'claims' => json_encode([
                'id_token' => $this->claims,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ]);

        $response = [
            'url' => $redirect_url,
            'state' => $state,
        ];
        
        return $response;
    }

    public function getAccessToken($authorizationCode, $redirectUri=null)
    {
        try {
            $response = Http::asForm()->post($this->authTokenUrl, [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type' => 'authorization_code',
                'code' => $authorizationCode,
                'redirect_uri' => $redirectUri ?? $this->redirectUri,
            ]);

            if ($response->status() !== 200) {
                throw new HttpException(
                    $response->status(), 
                    $response->json('error') ?? 'An error occurred with the request.'
                );
            }

            return $response->json();

        } catch (\Exception $e) {
            \Log::error('Error in getAccessToken: ' . $e->getMessage());

            throw new HttpException(
                500, 
                $e->getMessage() ?? 'An error occurred with the request.'
            );
        }
    }

    public function refreshTokens($refreshTokens)
    {
        try {
            $response = Http::asForm()->post($this->authTokenUrl, [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type' => 'refresh_token',
                'refresh_token' => $refreshTokens,
            ]);

            if ($response->status() !== 200) {
                throw new HttpException(
                    $response->status(), 
                    $response->json('error') ?? 'An error occurred with the request.'
                );
            }

            return $response->json();

        } catch (\Exception $e) {
            \Log::error('Error in getAccessToken: ' . $e->getMessage());
            throw new HttpException(
                500, 
                $e->getMessage() ?? 'An error occurred with the request.'
            );
        }
    }
}
