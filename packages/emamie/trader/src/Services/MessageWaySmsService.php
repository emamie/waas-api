<?php

namespace Emamie\Trader\Services;

use Emamie\Trader\Services\Contracts\MessageWaySmsServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class MessageWaySmsService implements MessageWaySmsServiceInterface
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $acceptLanguage;
    protected int $timeout;
    protected int $defaultProvider;
    protected ?int $defaultCountryCode;

    public function __construct()
    {
        $this->baseUrl = config('trader.sms.messageway.base_url', 'https://api.msgway.com');
        $this->apiKey = config('trader.sms.messageway.api_key', '');
        $this->acceptLanguage = config('trader.sms.messageway.accept_language', 'fa');
        $this->timeout = config('trader.sms.messageway.timeout', 30);
        $this->defaultProvider = config('trader.sms.messageway.default_provider', 1);
        $this->defaultCountryCode = config('trader.sms.messageway.default_country_code', null);
    }

    /**
     * Send SMS message
     *
     * @param string $mobile Mobile number
     * @param string $message Message content (for simple SMS) or template ID (for template-based SMS)
     * @param array $options Additional options (templateID, provider, params, etc.)
     * @return array Response array with status and referenceID
     */
    public function send(string $mobile, string $message = '', array $options = []): array
    {
        $data = [
            'method' => $options['method'] ?? 'sms',
            'mobile' => $mobile,
            'provider' => $options['provider'] ?? $this->defaultProvider,
        ];

        // If templateID is provided in options, use it; otherwise try to parse message as template ID
        if (isset($options['templateID'])) {
            $data['templateID'] = (int) $options['templateID'];
        } elseif (is_numeric($message) && !empty($message)) {
            // If message is numeric, treat it as template ID
            $data['templateID'] = (int) $message;
        } else {
            // For simple SMS without template, we need templateID - throw error if not provided
            throw new Exception('templateID is required for MessageWay SMS. Provide it in options or as numeric message.');
        }

        // Add optional parameters
        if (isset($options['code'])) {
            $data['code'] = $options['code'];
        }

        if (isset($options['countryCode'])) {
            $data['countryCode'] = (int) $options['countryCode'];
        } elseif ($this->defaultCountryCode !== null) {
            $data['countryCode'] = $this->defaultCountryCode;
        }

        if (isset($options['expireTime'])) {
            $data['expireTime'] = (int) $options['expireTime'];
        }

        if (isset($options['length'])) {
            $data['length'] = (int) $options['length'];
        }

        if (isset($options['params']) && is_array($options['params'])) {
            $data['params'] = $options['params'];
        }

        return $this->makeRequest('/send', $data);
    }

    /**
     * Send bulk SMS messages
     *
     * @param array $mobiles Array of mobile numbers
     * @param string $message Message content or template ID
     * @param array $options Additional options
     * @return bool Success status
     */
    public function sendBulk(array $mobiles, string $message = '', array $options = []): bool
    {
        $success = true;
        foreach ($mobiles as $mobile) {
            try {
                $result = $this->send($mobile, $message, $options);
                if ($result['status'] !== 'success') {
                    $success = false;
                    Log::warning('MessageWay bulk send failed', [
                        'mobile' => $mobile,
                        'response' => $result,
                    ]);
                }
            } catch (Exception $e) {
                $success = false;
                Log::error('MessageWay bulk send exception', [
                    'mobile' => $mobile,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $success;
    }

    /**
     * Send OTP via SMS
     *
     * @param string $mobile Mobile number
     * @param int $templateID Template ID from msgway.com
     * @param array $options Additional options (code, expireTime, length, params, etc.)
     * @return array Response array with status and referenceID
     */
    public function sendOtp(string $mobile, int $templateID, array $options = []): array
    {
        $data = [
            'method' => $options['method'] ?? 'sms',
            'mobile' => $mobile,
            'templateID' => $templateID,
            'provider' => $options['provider'] ?? $this->defaultProvider,
        ];

        // Add optional parameters
        if (isset($options['code'])) {
            $data['code'] = $options['code'];
        }

        if (isset($options['countryCode'])) {
            $data['countryCode'] = (int) $options['countryCode'];
        } elseif ($this->defaultCountryCode !== null) {
            $data['countryCode'] = $this->defaultCountryCode;
        }

        if (isset($options['expireTime'])) {
            $data['expireTime'] = (int) $options['expireTime'];
        }

        if (isset($options['length'])) {
            $data['length'] = (int) $options['length'];
        }

        if (isset($options['params']) && is_array($options['params'])) {
            $data['params'] = $options['params'];
        }

        return $this->makeRequest('/send', $data);
    }

    /**
     * Verify OTP
     *
     * @param string $mobile Mobile number
     * @param string $otp OTP code to verify
     * @param int|null $countryCode Country code (optional)
     * @return array Response array with status
     */
    public function verifyOtp(string $mobile, string $otp, ?int $countryCode = null): array
    {
        $data = [
            'mobile' => $mobile,
            'OTP' => $otp, // API expects uppercase OTP
        ];

        if ($countryCode !== null) {
            $data['countryCode'] = $countryCode;
        } elseif ($this->defaultCountryCode !== null) {
            $data['countryCode'] = $this->defaultCountryCode;
        }

        return $this->makeRequest('/otp/verify', $data);
    }

    /**
     * Get message status
     *
     * @param string $otpReferenceID Reference ID from send response
     * @return array Response array with OTP status and verification status
     */
    public function getStatus(string $otpReferenceID): array
    {
        $data = [
            'OTPReferenceID' => $otpReferenceID,
        ];

        return $this->makeRequest('/status', $data);
    }

    /**
     * Make HTTP request to MessageWay API
     *
     * @param string $endpoint API endpoint
     * @param array $data Request data
     * @return array Response array
     * @throws Exception
     */
    protected function makeRequest(string $endpoint, array $data): array
    {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'accept-language' => $this->acceptLanguage,
            'apiKey' => $this->apiKey,
        ];

        try {
            Log::info('MessageWay API Request', [
                'endpoint' => $endpoint,
                'url' => $url,
                'data' => $data,
            ]);

            $response = Http::timeout($this->timeout)
                ->withHeaders($headers)
                ->post($url, $data);

            $responseData = $response->json();

            Log::info('MessageWay API Response', [
                'endpoint' => $endpoint,
                'status_code' => $response->status(),
                'response' => $responseData,
            ]);

            if (!$response->successful()) {
                throw new Exception(
                    'MessageWay API request failed: ' . ($responseData['error']['message'] ?? $response->body())
                );
            }

            if (isset($responseData['status']) && $responseData['status'] === 'error') {
                $errorMessage = $responseData['error']['message'] ?? 'Unknown error';
                $errorCode = $responseData['error']['code'] ?? 'UNKNOWN';
                throw new Exception("MessageWay API error [{$errorCode}]: {$errorMessage}");
            }

            return $responseData;
        } catch (Exception $e) {
            Log::error('MessageWay API Exception', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
                'data' => $data,
            ]);

            throw $e;
        }
    }
}

