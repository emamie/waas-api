<?php

namespace App\Services\Contracts;

/**
 * CodeGeneratorServiceInterface
 */
interface OtpServiceInterface
{
    public function generate(int $length=4): string;
}