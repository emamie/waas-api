<?php

namespace Emamie\Trader\Services\Contracts;

interface MessageWaySmsServiceInterface
{
    /**
     * Send SMS message
     *
     * @param string $mobile Mobile number
     * @param string $message Message content (for simple SMS) or template ID (for template-based SMS)
     * @param array $options Additional options (templateID, provider, params, etc.)
     * @return array Response array with status and referenceID
     */
    public function send(string $mobile, string $message = '', array $options = []): array;

    /**
     * Send bulk SMS messages
     *
     * @param array $mobiles Array of mobile numbers
     * @param string $message Message content or template ID
     * @param array $options Additional options
     * @return bool Success status
     */
    public function sendBulk(array $mobiles, string $message = '', array $options = []): bool;

    /**
     * Send OTP via SMS
     *
     * @param string $mobile Mobile number
     * @param int $templateID Template ID from msgway.com
     * @param array $options Additional options (code, expireTime, length, params, etc.)
     * @return array Response array with status and referenceID
     */
    public function sendOtp(string $mobile, int $templateID, array $options = []): array;

    /**
     * Verify OTP
     *
     * @param string $mobile Mobile number
     * @param string $otp OTP code to verify
     * @param int|null $countryCode Country code (optional)
     * @return array Response array with status
     */
    public function verifyOtp(string $mobile, string $otp, ?int $countryCode = null): array;

    /**
     * Get message status
     *
     * @param string $otpReferenceID Reference ID from send response
     * @return array Response array with OTP status and verification status
     */
    public function getStatus(string $otpReferenceID): array;
}

