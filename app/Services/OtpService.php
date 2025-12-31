<?php

namespace App\Services;

use App\Services\Contracts\OtpServiceInterface;

/**
 * CodeGeneratorServiceInterface
 */
class OtpService implements OtpServiceInterface
{
    public function generate(int $length = 4): string
    {
        $start = $length > 1 ? pow(10, $length - 1) : 1;
        $end = $length > 1 ? pow(10, $length) - 1 : 9;

        return (string)rand($start, $end);
    }
}
