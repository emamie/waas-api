<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Exception;

class ShadService
{
    /**
     * Get JWT token from Shad API with caching until expiration
     * 
     * @return string|null
     */
    public function getJwtToken(): ?string
    {
        $landingId = config('auth.shad.landing_id');
        $username = config('auth.shad.username');
        $password = config('auth.shad.password');
        $apiUrl = config('auth.shad.api_url', 'https://shadapi.noyanet.com/api/v1');

        if (empty($landingId) || empty($username) || empty($password)) {
            throw new Exception('Shad API credentials are not configured in environment variables');
        }

        // Check cache first
        $cacheKey = 'shad_jwt_token';
        $cachedToken = Cache::get($cacheKey);
        
        if ($cachedToken) {
            return $cachedToken;
        }

        // Call API to get token
        $response = Http::withHeaders([
            'accept' => 'text/plain',
            'Content-Type' => 'application/json',
        ])->post("{$apiUrl}/Account/login", [
            'landingId' => $landingId,
            'username' => $username,
            'password' => $password,
        ]);

        if (!$response->ok()) {
            throw new Exception('Failed to get Shad JWT token: ' . $response->body());
        }

        $responseData = $response->json();
        
        // Check for both 'success' and 'isSuccess' fields
        $isSuccess = $responseData['success'] ?? $responseData['isSuccess'] ?? false;
        
        if (!$isSuccess || !isset($responseData['data'])) {
            throw new Exception('Invalid response from Shad API: ' . json_encode($responseData));
        }

        $token = $responseData['data'];

        // cache for 10 minutes
        Cache::put($cacheKey, $token, 600);

        return $token;
    }

    /**
     * Get user info from Shad API using token and userId
     * 
     * @param string $token
     * @param string $userId
     * @return array
     * @throws Exception
     */
    public function getUserInfo(string $token, string $userId): array
    {
        $apiUrl = config('auth.shad.api_url', 'https://shadapi.noyanet.com/api/v1');

        $response = Http::withHeaders([
            'accept' => 'text/plain',
            'Authorization' => 'Bearer ' . $token,
        ])->get("{$apiUrl}/ShadEvent", [
            'UserHashId' => $userId,
        ]);

        if (!$response->body()) {
            throw new Exception('Failed to get user info from Shad API');
        }

        $responseData = $response->json();
        
        // Check for error description (even if IsSuccess is true)
        if (isset($responseData['Description']) && !isset($responseData['data'])) {
            throw new Exception($responseData['Description']);
        }
        
        // Check for both 'success' and 'isSuccess' fields
        $isSuccess = $responseData['success'] ?? $responseData['isSuccess'] ?? false;
        
        if (!$isSuccess || !isset($responseData['data'])) {
            $errorMessage = $responseData['Description'] ?? $responseData['description'] ?? 'User not found or invalid userId';
            throw new Exception($errorMessage);
        }

        return $responseData['data'];
    }

}

