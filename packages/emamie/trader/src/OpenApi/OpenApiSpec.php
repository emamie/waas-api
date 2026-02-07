<?php

namespace Emamie\Trader\OpenApi;

use OpenApi\Attributes as OA;

define("TRADER_APP_URL", config('app.url'));

// Note: @OA\Info() is defined in Emamie\Base\OpenApi\OpenApiSpec
// Only one @OA\Info() is allowed per OpenAPI specification

#[OA\ExternalDocumentation(
    description: "External documentation",
    url: "https://github.com/emamie/trader"
)]

#[OA\Server(
    description: 'Local Server',
    url: TRADER_APP_URL
)]
#[OA\Server(
    description: 'Production Server',
    url: "https://api.example.com"
)]

// Note: Security schemes are defined in Emamie\Base\OpenApi\OpenApiSpec
// (AdminToken, AppToken, SystemToken)

#[OA\Schema(
    schema: "Trade",
    description: "Trade model",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "user_id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "symbol", type: "string", example: "BTC/USD"),
        new OA\Property(property: "type", type: "string", example: "Buy"),
        new OA\Property(property: "status", type: "string", example: "Pending"),
        new OA\Property(property: "quantity", type: "number", format: "float", example: 0.5),
        new OA\Property(property: "price", type: "number", format: "float", example: 50000.00),
        new OA\Property(property: "total_amount", type: "number", format: "float", example: 25010.00),
        new OA\Property(property: "fee", type: "number", format: "float", example: 10.00),
        new OA\Property(property: "notes", type: "string", nullable: true, example: "Optional notes"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time"),
    ]
)]

#[OA\Schema(
    schema: "Site",
    description: "Site model",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "uuid", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "domain", type: "string", example: "example.com"),
        new OA\Property(property: "site_title", type: "string", example: "Example Site"),
        new OA\Property(property: "logo", type: "string", nullable: true, example: "https://example.com/logo.png"),
        new OA\Property(property: "primary_color", type: "string", nullable: true, example: "#FF5733"),
        new OA\Property(property: "secondary_color", type: "string", nullable: true, example: "#33FF57"),
        new OA\Property(property: "whatsapp_number", type: "string", nullable: true, example: "+989123456789"),
        new OA\Property(property: "is_main_domain", type: "boolean", example: true),
        new OA\Property(property: "owner_id", type: "string", format: "uuid", nullable: true, example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "created_at", type: "string", format: "date-time", nullable: true, example: "2024-01-01T00:00:00.000000Z"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time", nullable: true, example: "2024-01-01T00:00:00.000000Z"),
    ]
)]

#[OA\Response(
    response: "trade-response",
    description: "Trade response",
    content: new OA\JsonContent(
        type: "object",
        properties: [
            new OA\Property(property: "status", type: "string", example: "success"),
            new OA\Property(property: "data", ref: "#/components/schemas/Trade"),
        ]
    )
)]

#[OA\Response(
    response: "trade-list-response",
    description: "Trade list response",
    content: new OA\JsonContent(
        type: "object",
        properties: [
            new OA\Property(property: "status", type: "string", example: "success"),
            new OA\Property(
                property: "data",
                type: "object",
                properties: [
                    new OA\Property(
                        property: "data",
                        type: "array",
                        items: new OA\Items(ref: "#/components/schemas/Trade")
                    ),
                    new OA\Property(
                        property: "pagination",
                        type: "object",
                        properties: [
                            new OA\Property(property: "current_page", type: "integer", example: 1),
                            new OA\Property(property: "last_page", type: "integer", example: 10),
                            new OA\Property(property: "per_page", type: "integer", example: 15),
                            new OA\Property(property: "total", type: "integer", example: 150),
                        ]
                    ),
                ]
            ),
        ]
    )
)]

#[OA\Response(
    response: "site-info-response",
    description: "Site information response",
    content: new OA\JsonContent(
        type: "object",
        properties: [
            new OA\Property(property: "status", type: "string", example: "success"),
            new OA\Property(property: "code", type: "integer", example: 200),
            new OA\Property(property: "message", type: "string", example: "Site information retrieved successfully"),
            new OA\Property(property: "data", ref: "#/components/schemas/Site"),
        ]
    )
)]

// Note: @OA\Response(response: "500") is defined in Emamie\Base\OpenApi\OpenApiResponse
// Common error responses should be defined in the base package to avoid duplicates

class OpenApiSpec
{
}

