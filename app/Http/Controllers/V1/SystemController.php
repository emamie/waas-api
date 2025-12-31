<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\ApiResponseClass;
use OpenApi\Attributes as OA;

class SystemController extends Controller
{
    #[OA\Get(
        path: "/system/v1/genders",
        summary: "Get Genders List",
        description: "Retrieve a list of available genders",
        tags: ["System:"],
        operationId: "admin-v1-genders-list",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', properties: [
                                new OA\Property(property: "id", type: "integer", example: 1),
                                new OA\Property(property: "slug", type: "string", example: "male"),
                                new OA\Property(property: "name", type: "string", example: "مرد"),
                        ])),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]
    public function getGenders()
    {
        $genders = [
            [
                'id' => 1,
                'slug' => 'male',
                'name' => 'مرد',
            ],
            [
                'id' => 2,
                'slug' => 'female',
                'name' => 'زن',
            ],
            [
                'id' => 3,
                'slug' => 'unknown',
                'name' => 'نامشخص',
            ]
        ];

        return ApiResponseClass::sendResponse($genders, '', 200);
    }

    #[OA\Get(
        path: "/system/v1/age-groups",
        summary: "Get Age Groups List",
        description: "Retrieve a list of predefined age groups",
        tags: ["System:"],
        operationId: "admin-v1-age-groups-list",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', properties: [
                            new OA\Property(property: "id", type: "integer", example: 1),
                            new OA\Property(property: "slug", type: "string", example: "infant"),
                            new OA\Property(property: "name", type: "string", example: "نوزاد"),
                            new OA\Property(property: "title", type: "string", example: "نوزاد (0-3)"),
                            new OA\Property(property: "min_age", type: "integer", example: 0),
                            new OA\Property(property: "max_age", type: "integer", example: 3),
                        ])),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]
    public function getAgeGroups()
    {
        $ageGroups = [
            [
                'id' => 1,
                'slug' => 'infant',
                'name' => 'نوزاد',
                'title' => 'نوزاد (0-3)',
                'min_age' => 0,
                'max_age' => 3
            ],
            [
                'id' => 2,
                'slug' => 'toddler',
                'name' => 'خردسال',
                'title' => 'خردسال (3-7)',
                'min_age' => 3,
                'max_age' => 7
            ],
            [
                'id' => 3,
                'slug' => 'child',
                'name' => 'کودک',
                'title' => 'کودک (7-13)',
                'min_age' => 7,
                'max_age' => 13
            ],
            [
                'id' => 4,
                'slug' => 'teenager',
                'name' => 'نوجوان',
                'title' => 'نوجوان (13-18)',
                'min_age' => 13,
                'max_age' => 18
            ],
            [
                'id' => 5,
                'slug' => 'young_adult',
                'name' => 'جوان',
                'title' => 'جوان (18-25)',
                'min_age' => 18,
                'max_age' => 25
            ],
            [
                'id' => 6,
                'slug' => 'adult',
                'name' => 'بزرگسال',
                'title' => 'بزرگسال (25-60)',
                'min_age' => 25,
                'max_age' => 60
            ],
            [
                'id' => 7,
                'slug' => 'senior',
                'name' => 'سالمند',
                'title' => 'سالمند (60-120)',
                'min_age' => 60,
                'max_age' => 120
            ]
        ];

        return ApiResponseClass::sendResponse($ageGroups, '', 200);
    }

    #[OA\Get(
        path: "/admin/v1/permissions",
        summary: "Get System Permissions List",
        description: "Returns a JSON object containing all system permissions for services, waas-channels, waas-admins, waas-users, and waas-super-admins.",
        tags: ["Admin: Permissions List"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-permissions-list",
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    example: [
                        "services-read" => "مشاهده سرویس",
                        "services-create" => "ایجاد سرویس",
                        "services-update" => "بروزرسانی سرویس",
                        "services-delete" => "حذف سرویس"
                    ]
                )
            ),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]
    public function getPermissions()
    {
        $permissions = [
            // Services permissions
            'services-read' => 'مشاهده سرویس',
            'services-create' => 'ایجاد سرویس',
            'services-update' => 'بروزرسانی سرویس',
            'services-delete' => 'حذف سرویس',
            
            // WAAS-channels permissions
            'channels-read' => 'مشاهده کانال‌ها',
            'channels-create' => 'ایجاد کانال',
            'channels-update' => 'بروزرسانی کانال',
            'channels-delete' => 'حذف کانال',
            
            // admins permissions
            'admins-read' => 'مشاهده مدیران',
            'admins-create' => 'ایجاد مدیر',
            'admins-update' => 'بروزرسانی مدیر',
            'admins-delete' => 'حذف مدیر',
            
            // users permissions
            'users-read' => 'مشاهده کاربران',
            'users-create' => 'ایجاد کاربر',
            'users-update' => 'بروزرسانی کاربر',
            'users-delete' => 'حذف کاربر',
            
            // super-admins permissions
            'super-admins-read' => 'مشاهده مدیران ارشد',
            'super-admins-create' => 'ایجاد مدیر ارشد',
            'super-admins-update' => 'بروزرسانی مدیر ارشد',
            'super-admins-delete' => 'حذف مدیر ارشد',
        ];
        
        return ApiResponseClass::sendResponse($permissions);
    }
}
