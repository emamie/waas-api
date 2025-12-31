<?php

namespace App\OpenApi;

use \OpenApi\Attributes as OA;

define("APP_URL", config('app.url'));

#[OA\Info(title: "User Authentication Service Api", version: "1", description: 'Description about Authentication')]
#[OA\ExternalDocumentation(description: "External doc", url: "http://swagger.io")]

#[OA\Server(description: 'Local Server', url: APP_URL)]
#[OA\Server(description: 'Test Server', url: "https://haram-api-dev.razavi.ir/auth")]
#[OA\Server(description: 'Production Server', url: "https://haram-api.razavi.ir/auth")]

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

class OpenApiSpec
{
}