<?php

namespace App\Services;

use App\Services\Contracts\SendSmsServiceInterface;
use Illuminate\Support\Facades\Http;
use App\Helpers\OtpHelper;


/**
 * CodeGeneratorServiceInterface
 */
class NeginSendSmsService implements SendSmsServiceInterface
{
    public function send(string $mobile, string $message = ''): bool
    {
        $this->callNegin($mobile, $message);
        return true;
    }

    public function sendBulk(array $mobiles, string $message = ''): bool
    {
        return true;
    }

    protected function callNegin(string $mobile, string $message): bool
    {
        $post = Http::post('https://sms.3300.ir/api/wsSend.ashx', [
            'line' => config('sms.negin.line'),
            'username' => config('sms.negin.username'),
            'password' => config('sms.negin.password'),
            'mobile' => OtpHelper::mobile98($mobile),
            'message' => $message,
        ]);

        $response = $post->object();

        if (!isset($response->status) or $response->status !== -1) {
            throw new \Exception("Message didn't send");
        }

        return true;
    }
}
