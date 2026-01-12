<?php

namespace Emamie\Base\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Parameter(
    parameter: 'mobile',
    name: 'mobile',
    description: 'Mobile number',
    in: 'query',
    required: true,
    schema: new OA\Schema(
        type: 'string',
        example: '+989123456789',
        pattern: '^(\+98|0)?9\d{9}$'
    )
)]

#[OA\Parameter(
    parameter: 'code',
    name: 'code',
    description: 'OTP verification code',
    in: 'query',
    required: true,
    schema: new OA\Schema(
        type: 'string',
        example: '1234'
    )
)]

#[OA\Parameter(
    parameter: 'project',
    name: 'project',
    description: 'Project name',
    in: 'query',
    required: true,
    schema: new OA\Schema(
        type: 'string',
        enum: ['admin', 'noorolhoda', 'ziarat', 'quran', 'khadem', 'khademyar'],
        example: 'noorolhoda'
    )
)]

#[OA\Parameter(
    parameter: 'device',
    name: 'device',
    description: 'Device type',
    in: 'query',
    required: true,
    schema: new OA\Schema(
        type: 'string',
        enum: ['web', 'android', 'ios'],
        example: 'web'
    )
)]

#[OA\Parameter(
    parameter: 'key_type',
    name: 'key_type',
    description: 'Key format type',
    in: 'query',
    required: false,
    schema: new OA\Schema(
        type: 'string',
        enum: ['jwk', 'pem'],
        example: 'jwk',
        default: 'jwk'
    )
)]

#[OA\Parameter(
    parameter: 'token',
    name: 'token',
    description: 'Nasim token',
    in: 'query',
    required: true,
    schema: new OA\Schema(
        type: 'string',
        example: '12345:eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9'
    )
)]

class OpenApiParameters {}
