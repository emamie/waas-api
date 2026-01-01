<?php

namespace Emamie\Trader\Services\Contracts;

use Illuminate\Http\Client\Response;

interface OtoTraderApiServiceInterface
{
    /**
     * Make a GET request to the external API
     */
    public function get(string $endpoint, array $query = [], ?string $token = null): Response;

    /**
     * Make a POST request to the external API
     */
    public function post(string $endpoint, array $data = [], ?string $token = null): Response;

    /**
     * Make a PUT request to the external API
     */
    public function put(string $endpoint, array $data = [], ?string $token = null): Response;

    /**
     * Make a DELETE request to the external API
     */
    public function delete(string $endpoint, array $data = [], ?string $token = null): Response;

    /**
     * Get the base URL of the external API
     */
    public function getBaseUrl(): string;
}

