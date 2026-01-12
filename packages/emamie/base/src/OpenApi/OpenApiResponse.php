<?php

namespace Emamie\Base\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Response(
    response: 204,
    description: 'Success (No Content!)',
)]
#[OA\Response(
    response: 400,
    description: 'Bad Request',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'status', type: 'string', example: 'error'),
            new OA\Property(
                property: 'error',
                type: 'object',
                properties: [
                    new OA\Property(property: 'code', type: 'integer', example: 400),
                    new OA\Property(property: 'message', type: 'array', items: new OA\Items(type: 'string', example: 'متن توضیحی خطا')),
                ]
            ),
        ],
    )
)]
#[OA\Response(
    response: 404,
    description: 'Model not found',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'status', type: 'string', example: 'error'),
            new OA\Property(
                property: 'error',
                type: 'object',
                properties: [
                    new OA\Property(property: 'code', type: 'integer', example: 404),
                    new OA\Property(property: 'message', type: 'array', items: new OA\Items(type: 'string', example: 'رکورد مورد نظر یافت نشد')),
                ]
            ),
        ],
    )
)]
#[OA\Response(
    response: 422,
    description: 'Validation Failed',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'status', type: 'string', example: 'error'),
            new OA\Property(
                property: 'error',
                type: 'object',
                properties: [
                    new OA\Property(property: 'code', type: 'integer', example: 422),
                    new OA\Property(
                        property: 'message',
                        type: 'array',
                        items: new OA\Items(
                            type: 'string',
                            example: 'Validation Error 1'
                        ),
                        example: ['Validation Error 1', 'Validation Error 2']
                    ),
                ]
            ),
        ],
    )
)]
#[OA\Response(
    response: 500,
    description: 'Server Error!',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'status', type: 'string', example: 'error'),
            new OA\Property(
                property: 'error',
                type: 'object',
                properties: [
                    new OA\Property(property: 'code', type: 'integer', example: 500),
                    new OA\Property(property: 'message', type: 'array', items: new OA\Items(type: 'string', example: 'Server Error')),
                ]
            ),
        ],
    )
)]

#[OA\Response(
    response: "app-user-profile-response",
    description: 'Get user profile',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'status', type: 'string', example: 'success'),
            new OA\Property(property: 'data', type: 'object', properties: [
                new OA\Property(property: "uuid", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                new OA\Property(property: "noor_id", type: "integer", nullable: true, example: 123),
                new OA\Property(property: "firstname", type: "string", example: "Ali"),
                new OA\Property(property: "lastname", type: "string", example: "Ahmadi"),
                new OA\Property(property: "gender", type: "string", nullable: true, example: 'male'),
                new OA\Property(property: "status", type: "string", nullable: true, example: 'active'),
                new OA\Property(property: "birth_date", type: "string", format: "date", nullable: true, example: "1400-01-01"),
                new OA\Property(property: "mobile", type: "string", example: "09123456789"),
                new OA\Property(property: "nationality", type: "string", example: "IR"),
                new OA\Property(property: "father_name", type: "string", nullable: true, example: 'Ali'),
                new OA\Property(property: "national_code", type: "string", nullable: true, example: 'Hosseini'),
                new OA\Property(property: "shenasnameh_number", type: "string", nullable: true, example: '123'),
                new OA\Property(property: "province_id", type: "integer", nullable: true, example: 1),
                new OA\Property(property: "city_id", type: "integer", nullable: true, example: 1),
                new OA\Property(property: "city_title", type: "string", nullable: true, example: 'مشهد'),
                new OA\Property(property: "postal_code", type: "string", nullable: true, example: '1234567890'),
                new OA\Property(property: "address", type: "string", nullable: true, example: 'خیابان یک کوچه دو'),
                new OA\Property(property: "is_authenticated", type: "boolean", example: false),
                new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2025-02-10T11:57:32.000000Z"),
            ])
        ]
    )
)]

// Deprecated Response
#[OA\Response(
    response: 'deprecated-send-otp',
    description: 'Create Successful',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'success', type: 'boolean', example: true),
            new OA\Property(property: 'message', type: 'string', example: 'Create Successful'),
            // new OA\Property(property: 'data', type: 'object', ref: "#/components/schemas/Otp"),
        ],
    )
)]

// Deprecated Response
#[OA\Response(
    response: 'deprecated-return-tokens',
    description: 'Create Successful',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'success', type: 'boolean', example: true),
            new OA\Property(property: 'message', type: 'string', example: ''),
            new OA\Property(property: 'data', type: 'object', ref: "#/components/schemas/tokens"),
        ],
    )
)]

// Deprecated Response
#[OA\Response(
    response: 'deprecated-validation',
    description: 'validation',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'success', type: 'boolean', example: false),
            new OA\Property(property: 'message', type: 'string', example: 'Validation errors'),
            new OA\Property(property: 'data', type: 'object', properties: [
                    new OA\Property(property: 'field1', type: 'string', example: "field1 format is invalid." ),
                    new OA\Property(property: 'field2', type: 'string', example: "field2 format is invalid."),
            ]),
        ],
    )
)]

// Deprecated Response
#[OA\Response(
    response: 'deprecated-invalid',
    description: 'invalid',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'success', type: 'boolean', example: false),
            new OA\Property(property: 'message', type: 'string', example: 'invalid'),
        ],
    )
)]

// Deprecated Response
#[OA\Response(
    response: 'deprecated-server-error',
    description: 'Server Error!',
    content: new OA\JsonContent(
        type: 'object',
        properties: [
            new OA\Property(property: 'success', type: 'boolean', example: false),
            new OA\Property(property: 'message', type: 'string', example: 'server error !'),
        ],
    )
)]

class OpenApiResponse {}
