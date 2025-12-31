<?php

namespace App\Services\Contracts;


/**
 * CodeGeneratorServiceInterface
 */
interface SendSmsServiceInterface
{
    public function send(string $mobile, string $message = ''): bool;

    public function sendBulk(array $mobiles, string $message = ''): bool;
}