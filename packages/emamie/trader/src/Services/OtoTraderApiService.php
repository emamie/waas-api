<?php

namespace Emamie\Trader\Services;

use Emamie\Trader\Services\Contracts\OtoTraderApiServiceInterface;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class OtoTraderApiService implements OtoTraderApiServiceInterface
{
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('trader.external_api.url', 'https://api.ototrader.ir');
        $this->timeout = config('trader.external_api.timeout', 30);
    }

    /**
     * Get the base URL of the external API
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * Make a GET request to the external API
     */
    public function get(string $endpoint, array $query = [], ?string $token = null): Response
    {
        return $this->makeRequest('GET', $endpoint, $query, null, $token);
    }

    /**
     * Make a POST request to the external API
     */
    public function post(string $endpoint, array $data = [], ?string $token = null): Response
    {
        return $this->makeRequest('POST', $endpoint, [], $data, $token);
    }

    /**
     * Make a PUT request to the external API
     */
    public function put(string $endpoint, array $data = [], ?string $token = null): Response
    {
        return $this->makeRequest('PUT', $endpoint, [], $data, $token);
    }

    /**
     * Make a DELETE request to the external API
     */
    public function delete(string $endpoint, array $data = [], ?string $token = null): Response
    {
        return $this->makeRequest('DELETE', $endpoint, [], $data, $token);
    }

    /**
     * Make HTTP request to external API
     */
    protected function makeRequest(
        string $method,
        string $endpoint,
        array $query = [],
        ?array $data = null,
        ?string $token = null
    ): Response {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        // Add Bearer token if provided
        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        try {
            $request = Http::timeout($this->timeout)
                ->withOptions(['version' => 1.1])
                ->withHeaders($headers);

            // Log request for debugging
            Log::info('OtoTrader API Request', [
                'method' => $method,
                'url' => $url,
                'query' => $query,
                'data' => $data,
                'has_token' => !empty($token),
            ]);

            switch (strtoupper($method)) {
                case 'GET':
                    $response = $request->get($url, $query);
                    break;
                case 'POST':
                    $response = $request->post($url, $data ?? []);
                    break;
                case 'PUT':
                    $response = $request->put($url, $data ?? []);
                    break;
                case 'DELETE':
                    $response = $request->delete($url, $data ?? []);
                    break;
                default:
                    throw new Exception("Unsupported HTTP method: {$method}");
            }

            // Log response for debugging
            Log::info('OtoTrader API Response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return $response;

        } catch (Exception $e) {
            Log::error('OtoTrader API Error', [
                'method' => $method,
                'url' => $url,
                'error' => $e->getMessage(),
            ]);

            throw new Exception("Failed to communicate with OtoTrader API: " . $e->getMessage());
        }
    }
}

