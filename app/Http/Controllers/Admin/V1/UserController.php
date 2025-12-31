<?php

namespace App\Http\Controllers\Admin\V1;

use App\Classes\ApiResponseClass;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Enums\UserGenderEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Traits\NationalCodeValidator;
use App\Http\Resources\Admin\UserResource;
use App\Repositories\Contracts\GroupRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Exceptions\InvalidUserInfoException;
use App\Http\Resources\Admin\UserBulkResource;
use App\Http\Resources\Admin\UserResourceDetailed;
use App\Http\Requests\Admin\V1\User\ListRequest;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class UserController extends Controller {

    use NationalCodeValidator;

    private ?string $user_id = null;
    private array $form = [];
    private bool $is_edit_mode = false;

    public function __construct(
        private readonly GroupRepositoryInterface $groupRepository,
        private readonly UserRepositoryInterface $userRepository,
    ) {}
    

    #[OA\Get(
        path: "/admin/v1/users",
        summary: "Get a paginated list of users",
        description: "Retrieves a paginated list of users with their details. Supports comprehensive filtering, searching, and sorting.",
        tags: ["Admin: Users"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-users-list",
        parameters: [
            new OA\Parameter(
                name: "page",
                description: "Page number for pagination",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
            new OA\Parameter(
                name: "per_page",
                description: "Number of items per page",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 10),
            ),
            new OA\Parameter(
                name: "filter[gender]",
                description: "Filter users by gender",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["male", "female", "unknown"], example: "male"),
            ),
            new OA\Parameter(
                name: "filter[status]",
                description: "Filter users by status (can be multiple values separated by comma)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "active,pending"),
            ),
            new OA\Parameter(
                name: "filter[is_authenticated]",
                description: "Filter users by authentication status",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "boolean", example: true),
            ),
            new OA\Parameter(
                name: "filter[user_type]",
                description: "Filter users by user type",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", enum: ["user", "admin"], example: "user"),
            ),
            new OA\Parameter(
                name: "filter[is_active]",
                description: "Filter users by active status",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "boolean", example: true),
            ),
            new OA\Parameter(
                name: "filter[city_id]",
                description: "Filter users by city ID",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
            new OA\Parameter(
                name: "filter[province_id]",
                description: "Filter users by province ID (through city relationship)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 1),
            ),
            new OA\Parameter(
                name: "filter[age_min]",
                description: "Minimum age for filtering (calculated from birth_date)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 18),
            ),
            new OA\Parameter(
                name: "filter[age_max]",
                description: "Maximum age for filtering (calculated from birth_date)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 65),
            ),
            new OA\Parameter(
                name: "filter[created_at_from]",
                description: "Filter users created from this date (YYYY-MM-DD)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", format: "date", example: "2024-01-01"),
            ),
            new OA\Parameter(
                name: "filter[created_at_to]",
                description: "Filter users created until this date (YYYY-MM-DD)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", format: "date", example: "2024-12-31"),
            ),
            new OA\Parameter(
                name: "filter[noor_id_min]",
                description: "Minimum NOOR ID for filtering",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 10000),
            ),
            new OA\Parameter(
                name: "filter[noor_id_max]",
                description: "Maximum NOOR ID for filtering",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "integer", example: 99999),
            ),
            new OA\Parameter(
                name: "filter[national_code]",
                description: "Filter users by exact national code",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "1234567890"),
            ),
            new OA\Parameter(
                name: "filter[firstname]",
                description: "Filter users by firstname (partial match)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "احمد"),
            ),
            new OA\Parameter(
                name: "filter[lastname]",
                description: "Filter users by lastname (partial match)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "احمدی"),
            ),
            new OA\Parameter(
                name: "filter[mobile]",
                description: "Filter users by mobile number (partial match)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "09123456789"),
            ),
            new OA\Parameter(
                name: "filter[shenasnameh_number]",
                description: "Filter users by shenasnameh number (partial match)",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "123456789"),
            ),
            new OA\Parameter(
                name: "filter[with_trashed]",
                description: "Include soft-deleted users in results",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "boolean", example: false),
            ),
            new OA\Parameter(
                name: "filter[only_trashed]",
                description: "Show only soft-deleted users",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "boolean", example: false),
            ),
            new OA\Parameter(
                name: "filter[q]",
                description: "Search query - searches in firstname, lastname, and mobile fields",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "احمد"),
            ),
            new OA\Parameter(
                name: "sort_by",
                description: "Sort field and direction",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", enum: [
                    "firstname_asc", "firstname_desc", "lastname_asc", "lastname_desc",
                    "mobile_asc", "mobile_desc", "city_asc", "city_desc",
                    "age_asc", "age_desc", "birth_date_asc", "birth_date_desc",
                    "created_at_asc", "created_at_desc", "updated_at_asc", "updated_at_desc",
                    "noor_id_asc", "noor_id_desc", "national_code_asc", "national_code_desc"
                ], example: "firstname_asc"),
            ),
            new OA\Parameter(
                name: "random_seed",
                description: "Seed for random sorting (required when sort_by is 'random')",
                in: "query",
                required: false,
                schema: new OA\Schema(type: "string", example: "random_seed_value"),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(
                                property: "users",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "id", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                                        new OA\Property(property: "noor_id", type: "integer", example: 98765),
                                        new OA\Property(property: "firstname", type: "string", example: "Mahdi"),
                                        new OA\Property(property: "lastname", type: "string", example: "Hosseini"),
                                        new OA\Property(property: "status", type: "string", example: "active"),
                                        new OA\Property(property: "gender", type: "string", example: "male"),
                                        new OA\Property(property: "age", type: "integer", example: 30),
                                        new OA\Property(property: "mobile", type: "string", example: "09123456789"),
                                        new OA\Property(property: "national_code", type: "string", example: "1234567890"),
                                        new OA\Property(property: "is_trashed", type: "boolean", example: false),
                                    ]
                                ),
                            ),
                            new OA\Property(
                                property: 'pagination',
                                type: 'object',
                                properties: [
                                    new OA\Property(property: "current_page", type: "integer", example: 1),
                                    new OA\Property(property: "per_page", type: "integer", example: 10),
                                    new OA\Property(property: "total_count", type: "integer", example: 100),
                                    new OA\Property(property: "last_page", type: "integer", example: 10),
                                    new OA\Property(property: "has_more_pages", type: "boolean", example: false),
                                ]
                            ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function list(ListRequest $request): JsonResponse {

        try{
            // Apply additional filters that are not handled by the model's filterSearchSort method
            $this->applyAdditionalFilters($request);
            
            $users = $this->userRepository->getAllUsersPaginated($request);
            return ApiResponseClass::sendResponse([
                'users' => UserResource::collection($users),
                ...get_pagination_info($users),
            ]);

        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), 500);
        }
    }

    /**
     * Apply additional filters that are not handled by the model's filterSearchSort method
     */
    private function applyAdditionalFilters(ListRequest $request): void
    {
        // Handle province filtering through city relationship
        if ($request->has('filter.province_id')) {
            $provinceId = $request->input('filter.province_id');
            
            // Get cities for the specified province
            $cityIds = \App\Models\City::where('province_id', $provinceId)
                ->pluck('id')
                ->toArray();
            
            // Add city_id filter to the request
            if (!empty($cityIds)) {
                $request->merge(['filter' => array_merge(
                    $request->input('filter', []),
                    ['city_id' => $cityIds]
                )]);
            }
        }

        // Handle age range filtering
        if ($request->has('filter.age_min') || $request->has('filter.age_max')) {
            $ageMin = $request->input('filter.age_min');
            $ageMax = $request->input('filter.age_max');
            
            // Calculate birth date range based on age
            $now = now();
            $minDate = $ageMax ? $now->copy()->subYears($ageMax) : null;
            $maxDate = $ageMin ? $now->copy()->subYears($ageMin) : null;
            
            // Add birth_date filters to the request
            $filter = $request->input('filter', []);
            if ($minDate) {
                $filter['birth_date_to'] = $minDate->format('Y-m-d');
            }
            if ($maxDate) {
                $filter['birth_date_from'] = $maxDate->format('Y-m-d');
            }
            $request->merge(['filter' => $filter]);
        }

        // Handle date range filtering
        if ($request->has('filter.created_at_from') || $request->has('filter.created_at_to')) {
            $filter = $request->input('filter', []);
            
            if ($request->has('filter.created_at_from')) {
                $filter['created_at_from'] = $request->input('filter.created_at_from');
            }
            if ($request->has('filter.created_at_to')) {
                $filter['created_at_to'] = $request->input('filter.created_at_to');
            }
            
            $request->merge(['filter' => $filter]);
        }
    }

    #[OA\Post(
        path: "/system/v1/get-users-bulk",
        summary: "Get list of users with UUIDs",
        description: "Get list of users with UUIDs.",
        tags: ["System: Bulk"],
        security: [],
        operationId: "system-v1-get-users-bulk",
            parameters: [
            new OA\Parameter(
                name: "uuids[]",
                description: "UUIDs",
                in: "query",
                required: true,
                schema: new OA\Schema(
                    type: "array",
                    items: new OA\Items(type: "string", format: "uuid", example: "9e2dac06-c128-45a6-bb9f-96089f33f85b")
                ),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(
                                property: "users",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "uuid", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                                        new OA\Property(property: "firstname", type: "string", example: "Mahdi"),
                                        new OA\Property(property: "lastname", type: "string", example: "Hosseini"),
                                        // new OA\Property(property: "gender", type: "string", example: "male"),
                                        // new OA\Property(property: "age", type: "integer", example: 30),
                                        // new OA\Property(property: "mobile", type: "string", example: "09123456789"),
                                    ]
                                ),
                            ),
                            // new OA\Property(
                            //     property: 'pagination',
                            //     type: 'object',
                            //     properties: [
                            //         new OA\Property(property: "current_page", type: "integer", example: 1),
                            //         new OA\Property(property: "per_page", type: "integer", example: 10),
                            //         new OA\Property(property: "total_count", type: "integer", example: 100),
                            //         new OA\Property(property: "last_page", type: "integer", example: 10),
                            //         new OA\Property(property: "has_more_pages", type: "boolean", example: false),
                            //     ]
                            // ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    #[OA\Post(
        path: "/admin/v1/users/bulk",
        summary: "Get list of users with UUIDs",
        description: "Get list of users with UUIDs.",
        tags: ["Admin: Users"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-users-bulk",
        parameters: [
            new OA\Parameter(
                name: "uuids[]",
                description: "UUIDs",
                in: "query",
                required: true,
                schema: new OA\Schema(
                    type: "array",
                    items: new OA\Items(type: "string", format: "uuid", example: "9e2dac06-c128-45a6-bb9f-96089f33f85b")
                ),
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(
                                property: "users",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "uuid", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                                        new OA\Property(property: "firstname", type: "string", example: "Mahdi"),
                                        new OA\Property(property: "lastname", type: "string", example: "Hosseini"),
                                        // new OA\Property(property: "gender", type: "string", example: "male"),
                                        // new OA\Property(property: "age", type: "integer", example: 30),
                                        // new OA\Property(property: "mobile", type: "string", example: "09123456789"),
                                    ]
                                ),
                            ),
                            // new OA\Property(
                            //     property: 'pagination',
                            //     type: 'object',
                            //     properties: [
                            //         new OA\Property(property: "current_page", type: "integer", example: 1),
                            //         new OA\Property(property: "per_page", type: "integer", example: 10),
                            //         new OA\Property(property: "total_count", type: "integer", example: 100),
                            //         new OA\Property(property: "last_page", type: "integer", example: 10),
                            //         new OA\Property(property: "has_more_pages", type: "boolean", example: false),
                            //     ]
                            // ),
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function userBulk(Request $request): JsonResponse {
        
        try{
            
            $request->validate([
                'uuids'   => ['required', 'array', 'min:1'], // Ensure it's an array with at least one item
                'uuids.*' => ['required', 'uuid'], 
            ], [
                'uuids.required' => 'وارد کردن شناسه uuid الزامی است.',
                'uuids.uuid' => 'فرمت شناسه uuid معتبر نیست.'
            ]);

            $uuids = $request->input('uuids'); // Get list of UUIDs

            $users = $this->userRepository->getUsersByUuids($uuids);
            return ApiResponseClass::sendResponse([
                'users' => UserBulkResource::collection($users),
            ]);

        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), 400);
        }
    }
    
    #[OA\Get(
        path: "/admin/v1/users/{uuid}",
        summary: "Get details of a single user",
        description: "Retrieves detailed information of a specific user.",
        tags: ["Admin: Users"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-users-single",
        parameters: [
            new OA\Parameter(name: "uuid", in: "path", required: true, schema: new OA\Schema(type: "string"), example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "id", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                        new OA\Property(property: "noor_id", type: "integer", nullable: true, example: 123),
                        new OA\Property(property: "firstname", type: "string", example: "Ali"),
                        new OA\Property(property: "lastname", type: "string", example: "Ahmadi"),
                        new OA\Property(property: "gender", type: "string", nullable: true, example: 'male'),
                        new OA\Property(property: "status", type: "string", nullable: true, example: 'active'),
                        new OA\Property(property: "age", type: "integer", nullable: true, example: 18),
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
                        new OA\Property(property: "is_trashed", type: "boolean", example: false),
                        new OA\Property(property: "is_authenticated", type: "boolean", example: false),
                        new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2025-02-10T11:57:32.000000Z"),
                        new OA\Property(property: "updated_at", type: "string", format: "date-time", example: "2025-02-10T11:57:32.000000Z"),
                        new OA\Property(property: "deleted_at", type: "string", format: "date-time", nullable: true, example: null),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]  

    public function single(string $uuid): JsonResponse {
        try {
            $user = $this->userRepository->getOrFailUserWithTrashedById($uuid);
            return ApiResponseClass::sendResponse(new UserResourceDetailed($user));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), $exception->getCode()?:404);
        }
    }

    public function groups_list(int $user_id): JsonResponse {

        $user = $this->userRepository->getOrFailUserById($user_id);
        $groups_for_user = $this->groupRepository->getAllGroupsForUserPaginated($user_id);

        $groups_info = $groups_for_user->map(function($group) use($user) {
            $pivot_info = $this->userRepository->getUserPivotInfoInGroup($user->id, $group->id);
            return [
                'id' => $group->id,
                'title' => $group->title,
                'type' => $group->type->key,
                'group_status' => $group->status->key,
                'created_at' => $group->created_at,
                'is_owner' => $group->owner_id === $user->id,
                'is_membership_verified' => !is_null($pivot_info->verified_at),
                'role' => $pivot_info->role ? [
                    'id' => $pivot_info->role->id,
                    'title' => $pivot_info->role->title,
                ] : Null,
            ];
        });

        return ApiResponseClass::sendResponse([
            'groups' => $groups_info,
            ...get_pagination_info($groups_for_user),
        ]);
    }

    #[OA\Post(
        path: "/admin/v1/users",
        summary: "Create a new user",
        description: "Creates a new user with validation and data processing.",
        tags: ["Admin: Users"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-users-create",
        parameters: [
            new OA\Parameter(name: "firstname", in: "query", required: false, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 50), example: "Mahdi"),
            new OA\Parameter(name: "lastname", in: "query", required: false, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 50), example: "Hosseini"),
            new OA\Parameter(name: "gender", in: "query", required: false, schema: new OA\Schema(type: "string", enum: ["male", "female", "unknown"]), example: "male"),
            new OA\Parameter(name: "status", in: "query", required: false, schema: new OA\Schema(type: "string", enum: ["active", "inactive", "pending", "suspended"]), example: "active"),
            new OA\Parameter(name: "mobile", in: "query", required: true, schema: new OA\Schema(type: "string", minLength: 11, maxLength: 11), example: "09123456789"),
            new OA\Parameter(name: "nationality", in: "query", required: false, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 2), example: "IR"),
            new OA\Parameter(name: "father_name", in: "query", required: false, schema: new OA\Schema(type: "string", maxLength: 50), example: "Mohammad"),
            new OA\Parameter(name: "national_code", in: "query", required: false, schema: new OA\Schema(type: "string"), example: "1234567890"),
            new OA\Parameter(name: "shenasnameh_number", in: "query", required: false, schema: new OA\Schema(type: "string", maxLength: 10), example: "123456"),
            new OA\Parameter(name: "birth_date", in: "query", required: false, schema: new OA\Schema(type: "string", format: "date"), example: "1400-01-01"),
            new OA\Parameter(name: "city_id", in: "query", required: false, schema: new OA\Schema(type: "integer"), example: 101),
            new OA\Parameter(name: "postal_code", in: "query", required: false, schema: new OA\Schema(type: "string", maxLength: 10), example: "1234567890"),
            new OA\Parameter(name: "address", in: "query", required: false, schema: new OA\Schema(type: "string", maxLength: 500), example: "Tehran, Valiasr St."),
        ],        
        responses: [
            new OA\Response(response: 200, description: "User created successfully"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]    
    
    public function store(Request $request): JsonResponse {
        try {
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::rollback($exception, $exception->getMessage(), $exception->getCode()?:500);
        }
    }

    #[OA\Put(
        path: "/admin/v1/users/{uuid}",
        summary: "Update an existing user",
        description: "Updates a user's details with validation and data processing.",
        tags: ["Admin: Users"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-users-update",
        parameters: [
            new OA\Parameter(name: "uuid", in: "path", required: true, schema: new OA\Schema(type: "string"), example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: "firstname", type: "string", minLength: 2, maxLength: 50, example: "Ali"),
                    new OA\Property(property: "lastname", type: "string", minLength: 2, maxLength: 50, example: "Ahmadi"),
                    new OA\Property(property: "gender", type: "string", enum: ["male", "female", "unknown"], example: "male"),
                    new OA\Property(property: "status", type: "string", enum: ["active", "inactive", "pending", "suspended"], example: "active"),
                    new OA\Property(property: "mobile", type: "string", minLength: 11, maxLength: 11, example: "09123456789"),
                    new OA\Property(property: "nationality", type: "string", minLength: 2, maxLength: 2, example: "IR"),
                    new OA\Property(property: "father_name", type: "string", maxLength: 50, example: "Mohammad"),
                    new OA\Property(property: "national_code", type: "string", example: "1234567890"),
                    new OA\Property(property: "shenasnameh_number", type: "string", maxLength: 10, example: "123456"),
                    new OA\Property(property: "birth_date", type: "string", format: "date", example: "1400-01-01"),
                    new OA\Property(property: "city_id", type: "integer", example: 101),
                    new OA\Property(property: "postal_code", type: "string", maxLength: 10, example: "1234567890"),
                    new OA\Property(property: "address", type: "string", maxLength: 500, example: "Tehran, Valiasr St."),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "User updated successfully"),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 400, description: "Validation error"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function update(Request $request, string $uuid): JsonResponse {
        try{
            $this->is_edit_mode = true;
            $this->user_id = $uuid;
            return $this->create_or_update($request);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), $exception->getCode()?:404);
        }
    }

    #[OA\Delete(
        path: "/admin/v1/users/{uuid}",
        summary: "Delete a user",
        description: "Deletes a specific user from the system.",
        tags: ["Admin: Users"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-users-delete",
        parameters: [
            new OA\Parameter(name: "uuid", in: "path", required: true, schema: new OA\Schema(type: "string"), example: '9e2dc8f3-db29-42bf-a364-4147c4be6236'),
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function delete(string $uuid): Response {
        try{
            $this->userRepository->deleteUser($uuid);
            return response()->noContent();
            return ApiResponseClass::sendResponse([], '', 200);
        }catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), $exception->getCode()?:404);
        }
    }

    #[OA\Patch(
        path: "/admin/v1/users/{uuid}/make-admin",
        summary: "Make user an admin",
        description: "Updates a user's user_type to 'admin' to grant them administrative privileges.",
        tags: ["Admin: Users"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-users-make-admin",
        parameters: [
            new OA\Parameter(name: "uuid", in: "path", required: true, schema: new OA\Schema(type: "string"), example: '9e2dc8f3-db29-42bf-a364-4147c4be6236'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "User successfully updated to admin",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: "id", type: "uuid", example: '9e2dc8f3-db29-42bf-a364-4147c4be6236'),
                            new OA\Property(property: "firstname", type: "string", example: "Mahdi"),
                            new OA\Property(property: "lastname", type: "string", example: "Hosseini"),
                            new OA\Property(property: "user_type", type: "string", example: "admin"),
                            new OA\Property(property: "is_active", type: "boolean", example: true),
                        ]),
                        new OA\Property(property: 'message', type: 'string', example: 'User successfully updated to admin'),
                    ],
                )
            ),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function makeAdmin(string $uuid): JsonResponse {
        try {
            // Check if user exists
            $user = $this->userRepository->getUserById($uuid);
            if (!$user) {
                return ApiResponseClass::sendResponse(
                    null, 
                    'User not found', 
                    404
                );
            }

            // Check if user is already an admin
            if ($user->user_type === 'admin') {
                return ApiResponseClass::sendResponse(
                    new UserResourceDetailed($user), 
                    'User is already an admin', 
                    200
                );
            }

            // Update user to admin
            $updatedUser = $this->userRepository->updateUser($uuid, [
                'user_type' => 'admin',
                'is_active' => true, // Ensure admin users are active
            ]);

            return ApiResponseClass::sendResponse(
                new UserResourceDetailed($updatedUser), 
                'User successfully updated to admin'
            );

        } catch (Exception $exception) {
            Log::error('Error making user admin: ' . $exception->getMessage(), [
                'user_uuid' => $uuid,
                'exception' => $exception
            ]);
            
            return ApiResponseClass::throw(
                $exception, 
                'Failed to update user to admin', 
                500
            );
        }
    }

    //================================

    private function create_or_update(Request $request): JsonResponse {

        try{

            $this->prepare_form_data($request);
            $validator = $this->validate_request();
            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
            }
            $user = $this->is_edit_mode
                ? $this->userRepository->updateUser($this->user_id, $this->form)
                : $this->userRepository->createUser($this->form);
                return ApiResponseClass::sendResponse(new UserResourceDetailed($user));

        }catch (InvalidUserInfoException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        }catch (ModelNotFoundException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => 'اطلاعات کاربر مورد نظر یافت نشد!',
            ], 404);
        }catch (Exception $exception) {
            Log::error($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'متاسفانه انجام فرایند درخواستی مشکلی بوجود آمد و عملیات ناموفق بود.',
                'exception' => $exception->getMessage(),
            ], $exception->getCode()?:500);
        }

    }

    private function prepare_form_data(Request $request): void {

        $request->merge([
            'status' => ucfirst(strtolower($request->status)), // Convert to proper case
            'gender' => ucfirst(strtolower($request->gender)), // Convert to proper case
        ]);

        if ($request->gender && !in_array($request->gender, UserGenderEnum::getKeys())) {
            throw new InvalidUserInfoException("جنسیت به درستی تعیین نشده است!");
        }
        
        $this->form['firstname'] = to_fa_letter($request->firstname);
        $this->form['lastname'] = to_fa_letter($request->lastname);
        
        $this->form['gender'] = UserGenderEnum::hasKey($request->gender) ? UserGenderEnum::fromKey($request->gender) : null;
        $this->form['status'] = UserStatusEnum::hasKey($request->status) ? UserStatusEnum::fromKey($request->status) : null;
        
        $this->form['mobile'] = to_en_numeric($request->mobile);
        $this->form['nationality'] = $request->nationality ? strtoupper($request->nationality) : NULL;
        $this->form['father_name'] = to_fa_letter($request->father_name);
        $this->form['national_code'] = to_en_numeric($request->national_code);
        $this->form['shenasnameh_number'] = to_en_numeric($request->shenasnameh_number);
        $this->form['birth_date'] = gregorian_date($request->birth_date);
        $this->form['city_id'] = $request->city_id;
        $this->form['postal_code'] = to_en_numeric($request->postal_code);
        $this->form['address'] = to_fa_letter(to_fa_numeric($request->address));

    }

    private function validate_request(): Validator {

        return ValidatorFacade::make($this->form, [
            'firstname' => ['required', 'min:2', 'max:50'],
            'lastname' => ['required', 'min:2', 'max:50'],
            'mobile' => ['required', 'size:13', Rule::unique('users', 'mobile')->ignore($this->user_id),],
            'nationality' => ['required', 'size:2'],
            'birth_date' => ['nullable', 'size:10'],
            'father_name' => ['nullable', 'max:50'],
            'shenasnameh_number' => ['nullable', 'max:10'],
            'city_id' => ['nullable', 'integer', Rule::exists('cities', 'id'),],
            'postal_code' => ['nullable', 'digits:10'],
            'address' => ['nullable', 'max:500'],
            'status' => [Rule::in(UserStatusEnum::getValues())],
            'national_code' => [
                'nullable',
//                'unique:App\Models\User,national_code,' . $this->user_id,
                function ($attribute, $value, $fail) {
                    if ($this->form['nationality'] === 'IR') {
                        if (!$this->validate_national_code($value)) {
                            $fail("کدملی وارد شده معتبر نمی‌باشد.");
                        }
                    }
                },
            ],
        ], [
            'mobile.digits' => 'شماره موبایل وارد شده نامعتبر است.',
            'national_code.unique' => 'کدملی وارد شده قبلا به ثبت رسیده است.',
            'status.invalid' => 'وضعیت وارد شده نامعتبر است.',
        ]);

    }

}
