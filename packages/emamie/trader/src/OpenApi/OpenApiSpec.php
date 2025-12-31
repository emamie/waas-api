<?php

namespace Emamie\Trader\OpenApi;

use OpenApi\Attributes as OA;

define("TRADER_APP_URL", config('app.url'));

#[OA\Info(
    title: "Trader API",
    version: "1.0.0",
    description: "API documentation for the Trader package"
)]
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

#[OA\SecurityScheme(
    securityScheme: 'AppToken',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
#[OA\SecurityScheme(
    securityScheme: 'AdminToken',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
#[OA\SecurityScheme(
    securityScheme: "SystemToken",
    in: "header",
    name: "X-API-KEY",
    type: "apiKey"
)]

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
    response: "500",
    description: "Internal server error",
    content: new OA\JsonContent(
        type: "object",
        properties: [
            new OA\Property(property: "status", type: "string", example: "error"),
            new OA\Property(
                property: "error",
                type: "object",
                properties: [
                    new OA\Property(property: "code", type: "integer", example: 500),
                    new OA\Property(property: "message", type: "array", items: new OA\Items(type: "string", example: "Something went wrong!")),
                ]
            ),
        ]
    )
)]

class OpenApiSpec
{
}

