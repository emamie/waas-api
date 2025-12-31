<?php

namespace App\Services;

use App\Helpers\OtpHelper;
use Illuminate\Support\Facades\Http;

class GapService
{

    public static function getMobile($token): ?string
    {
        list($user_id) = explode(':', $token);

        $response = Http::withHeaders([
            'app-version' => 'web',
            'project' => 'nasimrezvan',
            'api-version' => 'v1',
            'token' => $token,
        ])->get("https://gaplication.com/contact/{$user_id}.json");

        if ($response->ok()) {

            $response_data = $response->collect('data');

            return !empty($response_data['mobile']) ? self::fixMobile($response_data['mobile']) : null;
        }

        return null;
    }

    private static function fixMobile($mobile): ?string {
        $pattern = '/(\+98|0)?9\d{9}/';
        $matches = array();
        preg_match($pattern, $mobile, $matches);
        if (count($matches) > 0) {
            return '+98'.substr($matches[0], -10);
        }
        return null;
    }
}
