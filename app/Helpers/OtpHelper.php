<?php

namespace App\Helpers;

class OtpHelper
{
    public static function generateOtp(int $length = 4): string
    {
        $digits = '123456789';
        $otp = '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= $digits[rand(0, strlen($digits) - 1)];
        }
        return $otp;
    }

    public static function prefixMobile(string $mobile): string
    {
        if (strpos($mobile, "09") === 0) {
            $mobile = "+989" . substr($mobile, 2);
        }

        return $mobile;
    }

    public static function mobile09($mobile): ?string {
        $pattern = '/(\+98|0)?9\d{9}/';
        $matches = array();
        preg_match($pattern, $mobile, $matches);
        if (count($matches) > 0) {
            return '0'.substr($matches[0], -10);
        }
        return null;
    }

    public static function mobile98($mobile): ?string {
        $pattern = '/(\+98|0)?9\d{9}/';
        $matches = array();
        preg_match($pattern, $mobile, $matches);
        if (count($matches) > 0) {
            return '+98'.substr($matches[0], -10);
        }
        return null;
    }
}