<?php

namespace App\Repositories\Contracts;

interface OtpRepositoryInterface
{
    public function store(array $data, string $code, string $ip);
    public function allowSendOtp(string $mobile);
    public function verify(array $data, string $ip);
}
