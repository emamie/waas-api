<?php

namespace Emamie\Base\OpenApi;

use \OpenApi\Attributes as OA;

define("APP_URL", config('app.url'));

#[OA\Info(title: "API Docs", version: "1", description: 'API Documentation for the project')]

#[OA\Server(description: 'Local Server', url: APP_URL)]

#[OA\SecurityScheme(
    securityScheme: 'AdminToken',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
#[OA\SecurityScheme(
    securityScheme: 'AppToken',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
#[OA\SecurityScheme(
    securityScheme:"SystemToken",
    in:"header",
    name:"X-API-KEY",
    type:"apiKey"
)]
#[OA\SecurityScheme(
    securityScheme: 'SysAdminToken',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Bearer token for system administrators'
)]

class OpenApiSpec
{
}
