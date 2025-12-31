<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Parameter(
    parameter: "uuid",
    name: "uuid",
    in: "query",
    required: true,
    description: "user uuid",
    schema: new OA\Schema(ref: "#/components/schemas/uuid")
)]

#[OA\Parameter(
    parameter: "mobile",
    name: "mobile",
    in: "query",
    required: true,
    description: "user mobile number",
    schema: new OA\Schema(ref: "#/components/schemas/mobile")
)]

#[OA\Parameter(
    parameter: "code",
    name: "code",
    in: "query",
    required: true,
    description: "otp code",
    schema: new OA\Schema(ref: "#/components/schemas/code")
)]

#[OA\Parameter(
    parameter: "project",
    name: "project",
    in: "query",
    required: true,
    description: "project name",
    schema: new OA\Schema(ref: "#/components/schemas/project")
)]

#[OA\Parameter(
    parameter: "device",
    name: "device",
    in: "query",
    required: true,
    description: "device name",
    schema: new OA\Schema(ref: "#/components/schemas/device")
)]

#[OA\Parameter(
    parameter: "token",
    name: "token",
    in: "query",
    required: true,
    description: "token nasimrezvan",
    schema: new OA\Schema(ref: "#/components/schemas/nasim_token")
)]

#[OA\Parameter(
    name: 'search_value',
    description: 'Search query',
    in: 'query',
    required: false,
    schema: new OA\Schema(type: 'string'),
)]
#[OA\Parameter(
    name: 'sort_direction',
    description: 'Determines sort direction. (default=ASC)',
    in: 'query',
    required: false,
    schema: new OA\Schema(type: 'string', enum: ['ASC', 'DESC']),
)]
#[OA\Parameter(
    name: 'page',
    description: 'page number in pagination (default=1)',
    in: 'query',
    required: false,
    schema: new OA\Schema(type: 'integer'),
)]
#[OA\Parameter(
    name: 'per_page',
    description: 'records count per page in pagination',
    in: 'query',
    required: false,
    schema: new OA\Schema(type: 'integer'),
)]
#[OA\Parameter(
    name: 'key_type',
    description: 'default=jwk',
    in: 'query',
    required: false,
    schema: new OA\Schema(type: 'string', enum: ['jwk', 'pem']),
)]
class OpenApiParameter {}
