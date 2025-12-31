<?php

namespace App\Repositories;

use App\Repositories\Contracts\OtpRepositoryInterface;

use App\Models\Otp;
use Carbon\Carbon;


class OtpRepository implements OtpRepositoryInterface
{

   protected $expireAfterMinutes = 2;

   public function store(array $data, string $code, string $ip)
   {

      $data['code'] = $code;
      $data['ip'] = $ip;
      $data['expire_at'] = $this->getExpireTime();

      return Otp::create($data);
   }

   public function allowSendOtp(string $mobile): bool
   {
      return Otp::where('mobile', $mobile)
      ->where('is_verify', 0)
      ->where('expire_at', '>', $this->getNow())
         ->first() ? false : true;
   }

   public function verify(array $data, string $ip)
   {
      return Otp::where('mobile', $data['mobile'])
         ->where('code', $data['code'])
         ->where('ip', $ip)
         ->where('is_verify', 0)
         ->where('expire_at', '>', $this->getNow())
         ->update(['is_verify' => 1]);
   }

   protected function getExpireTime(): string
   {
      return Carbon::now()->addMinutes($this->expireAfterMinutes);
   }

   protected function getNow(): string
   {
      return Carbon::now();
   }
}
