<?php

namespace Emamie\Base\OpenApi;

use OpenApi\Attributes as OA;


#[OA\Schema(
    schema: "nasim_token",
    description:"token nasimrezvan",
    type: "string",
    example: '12345:eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9',
)]


#[OA\Schema(
    schema: "access_token",
    description:"jwt access token",
    type: "string",
    example: 'eyJxxxxxxxxxxiJ9.eyJxxxxxxxxxxIn0.rNjxxxxxxxxxxbbc',
)]

#[OA\Schema(
    schema: "refresh_token",
    description:"jwt refresh token",
    type: "string",
    example: 'eyJxxxxxxxxxxiJ9.eyJxxxxxxxxxxIn0.rNjxxxxxxxxxxbbc',
)]

#[OA\Schema(
    schema: "expires_in",
    description:"number seconds until token expire",
    type: "number",
    example: 7776000,
)]

#[OA\Schema(
    schema: "token_type",
    description:"token type",
    type: "string",
    example: "Bearer",
)]

#[OA\Schema(
    schema: "tokens",
    description:"tokens",
    type: "object",
    properties: [
        new OA\Property(property: 'token_type', ref: "#/components/schemas/token_type" ),
        new OA\Property(property: 'expires_in', ref: "#/components/schemas/expires_in" ),
        new OA\Property(property: 'access_token', ref: "#/components/schemas/access_token" ),
        new OA\Property(property: 'refresh_token', ref: "#/components/schemas/refresh_token" ),
    ]
)]

#[OA\Schema(
    schema: "uuid",
    description: "A universally unique identifier (UUID)",
    type: "string",
    format: "uuid",
    example: "550e8400-e29b-41d4-a716-446655440000"
)]

#[OA\Schema(
    schema: "mobile",
    description:"mobile number",
    type: "string",
    example: '+989123456789',
)]

#[OA\Schema(
    schema: "code",
    description:"otp code",
    type: "string",
    example: '1234',
)]

#[OA\Schema(
    schema: "project",
    description:"project name",
    type: "string",
    enum: ["admin", "noorolhoda","ziarat", "quran", "khadem", "khademyar"],
    example: 'noorolhoda',
)]

#[OA\Schema(
    schema: "device",
    description:"device name",
    type: "string",
    enum: ["web", "android", "ios"],
    example: 'web',
)]

#[OA\Schema(
    schema: "ip",
    description:"user ip",
    type: "string",
    example: '127.0.0.1',
)]

#[OA\Schema(schema: 'PutMethod', type: 'string', example: 'PUT', description: "For [known issue](https://github.com/symfony/symfony/issues/9226) with PUT method & form-data request type. Value must be `PUT`")]
#[OA\Schema(schema: 'Pagination', type: 'object', properties: [
    new OA\Property(property: 'per_page', example: 10, type: 'integer'),
    new OA\Property(property: 'current_page', example: 1, type: 'integer'),
    new OA\Property(property: 'last_page', example: 100, type: 'integer'),
    new OA\Property(property: 'has_more_pages', example: true, type: 'boolean'),
    new OA\Property(property: 'total_count', example: 1150, type: 'integer'),
])]
// #[OA\Schema(schema: 'ContentTypes', type: 'array', items: new OA\Items(type: 'string', enum: OpenApiEnum::ContentTypes))]
// #[OA\Schema(schema: 'contentFileType', type: 'array', items: new OA\Items(type: 'string', enum: OpenApiEnum::ContentFileTypes))]
// #[OA\Schema(schema: 'TagSubjects', type: 'array', items: new OA\Items(type: 'string', enum: OpenApiEnum::TagSubjects))]
class OpenApiSchema {}
