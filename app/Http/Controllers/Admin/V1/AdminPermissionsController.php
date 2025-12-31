<?php

namespace App\Http\Controllers\Admin\V1;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;
use Illuminate\Http\Request;

class AdminPermissionsController extends Controller
{

    #[OA\Get(
        path: "/admin/v1/my-permissions",
        summary: "Get Authenticated Admin Permissions",
        description: "Returns the permission structure for the authenticated admin across departments, services, and languages.",
        tags: ["Admin: Admins Auth"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-my-permissions",
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful response',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'departments',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '276d6f67-eab4-4d81-8c66-5795cad90bbb'),
                                            new OA\Property(property: 'title', type: 'string', example: 'Department 1'),
                                            new OA\Property(property: 'channel_title', type: 'string', example: 'Ziarat'),
                                            new OA\Property(
                                                property: 'services',
                                                type: 'object',
                                                example: '{
                                                    "point": {
                                                        "fa": {
                                                        "point-perm": "point Permission"
                                                        }
                                                    },
                                                    "ziarat": {
                                                        "all": "*"
                                                    }
                                                }'
                                            )
                                        ]
                                    )
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]
    
    public function getPermissions(Request $request)
    {
        $adminId = $request->get('waas_uuid');


        $superAdminServices = DB::table('service_super_admins')
            ->where('admin_id', $adminId)
            ->get();

        $extraSuperAdminRows = collect();

        foreach ($superAdminServices as $superAdmin) {
            $channelId = $superAdmin->channel_id;
            $serviceId = $superAdmin->service_id;

            $service = DB::table('services')->where('id', $serviceId)->first();
            $channel = DB::table('channels')->where('id', $channelId)->first();

            $departmentsInChannel = DB::table('departments')
                ->where('channel_id', $channelId)
                ->get();

            foreach ($departmentsInChannel as $dept) {
                $extraSuperAdminRows->push((object)[
                    'department_id' => $dept->id,
                    'department_title' => $dept->title,
                    'channel_title' => $channel->title ?? '',
                    'service_slug' => $service->slug ?? '',
                    'language_code' => null,
                    'permissions' => '*',
                    'role_permissions' => null,
                ]);
            }
        }

        
        $departments = DB::table('admin_admin_role as aar')
            ->join('departments as d', 'aar.department_id', '=', 'd.id')
            ->join('channels as c', 'd.channel_id', '=', 'c.id')
            ->join('admin_roles as ar', 'aar.admin_role_id', '=', 'ar.id')
            ->join('services as s', 'ar.service_id', '=', 's.id')
            ->where('aar.admin_id', $adminId)
            ->select(
                'd.id as department_id', 'd.title as department_title',
                'c.title as channel_title',
                's.slug as service_slug',
                'aar.language_code',
                'ar.permissions as role_permissions'
            )
            ->get();

        $superAdmins = DB::table('service_super_admins as sa')
            ->join('services as s', 'sa.service_id', '=', 's.id')
            ->join('channels as c', 'sa.channel_id', '=', 'c.id')
            ->join('departments as d', 'c.id', '=', 'd.channel_id')
            ->where('sa.admin_id', $adminId)
            ->select(
                'd.id as department_id', 'd.title as department_title',
                'c.title as channel_title',
                's.slug as service_slug',
                DB::raw("'*' as permissions"),
                DB::raw("null as language_code")
            )
            ->get();

        $grouped = [];

        foreach ($departments->merge($superAdmins)->merge($extraSuperAdminRows) as $row) {
            $deptId = $row->department_id;
            $lang = $row->language_code;

            if (!isset($grouped[$deptId])) {
                $grouped[$deptId] = [
                    'id' => $deptId,
                    'title' => $row->department_title,
                    'channel_title' => $row->channel_title,
                    'services' => []
                ];
            }

            if (!isset($grouped[$deptId]['services'][$row->service_slug])) {
                $grouped[$deptId]['services'][$row->service_slug] = [];
            }

            if (isset($row->permissions) && $row->permissions === '*') {
                // Because extraSuperAdminRows is merged after general permissions, if there is a super admin permission for this service, we can replace the previous permission with 'all' => '*'
                // Super admin: overwrite all with wildcard
                $grouped[$deptId]['services'][$row->service_slug] = ['all' => '*'];
            } else {
                // Only set if not already overwritten by super admin
                if (!isset($grouped[$deptId]['services'][$row->service_slug]['all'])) {
                    $perms = json_decode($row->role_permissions, true);
                    if ($perms && $lang) {
                        $grouped[$deptId]['services'][$row->service_slug][$lang] = $perms;
                    }
                }
            }
        }

        $permissions = [
            'departments' => array_values($grouped)
        ];

        return ApiResponseClass::sendResponse($permissions);
    }

}
