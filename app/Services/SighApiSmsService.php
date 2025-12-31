<?php

namespace App\Services;

use App\Services\Contracts\SendSmsServiceInterface;
use Illuminate\Support\Facades\Http;
use App\Helpers\OtpHelper;



/**
 * CodeGeneratorServiceInterface
 */
class SighApiSmsService implements SendSmsServiceInterface
{
    public function send(string $mobile, string $message = ''): bool
    {
        $this->callApi($mobile, $message);
        return true;
    }

    public function sendBulk(array $mobiles, string $message = ''): bool
    {
        return true;
    }

    protected function callApi(string $mobile, string $message): bool
    {
        $response = Http::post('https://siagh-api.razavi.ir/api/SMS/SendMessage', [
            'isDevelopment' => false,
            'add_to_log' => true,
            'provider' => config('sms.siaghapi.provider'), // 8800
            'apiUser' => config('sms.siaghapi.user'),
            'apiKey' => config('sms.siaghapi.key'),
            'subject' => 'haram auth',
            'description' => 'haram auth',
            'mobiles' => [OtpHelper::mobile09($mobile)],
            'messages' => [$message],
        ]);

        $response->object();
        
        if (!$response->successful()) {
            throw new \Exception("Message didn't send");
        }

        return true;
    }
}
