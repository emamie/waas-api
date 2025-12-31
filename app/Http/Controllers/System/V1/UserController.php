<?php

namespace App\Http\Controllers\System\V1;

use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Http\Requests\System\V1\User\CreateRequest;
use OpenApi\Attributes as OAT;

class UserController extends Controller {


    public function __construct(

        private readonly UserRepositoryInterface $userRepository,
    ) {
        
    }

 
    #[OAT\Post(
        path: "/system/v1/users/",
        summary: "add user by mobile number",
        description: "add user by mobile number",
        tags: ["System: Users"],
        security: [['SystemToken' => []]],
           parameters: [
            new OAT\Parameter(
                name: 'mobile',
                in: 'query',
                description: 'عنوان ایده (حداکثر 255 کاراکتر)',
                required: true,
                schema: new OAT\Schema(type: 'string', maxLength: 20, example: 'شماره همراه')
            ),
        ],
        responses: [
            new OAT\Response(
                response: 200,
                description: "Success",
                content: new OAT\JsonContent(
                    type: "object",
                    properties: [
                        new OAT\Property(property: 'status', type: 'string', example: 'success'),
                        new OAT\Property(property: 'data', type: 'object', properties: [
                            new OAT\Property(
                                property: "users",
                                type: "array",
                                items: new OAT\Items(
                                    type: "object",
                                    properties: [
                                        new OAT\Property(property: "uuid", type: "uuid", example: '9e2dac06-c128-45a6-bb9f-96089f33f85b'),
                                        new OAT\Property(property: "firstname", type: "string", example: "Mahdi"),
                                        new OAT\Property(property: "lastname", type: "string", example: "Hosseini"),
                                    ]
                                ),
                            ),
                        ]),
                    ],
                )
            ),
            new OAT\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function create_user_by_mobile(CreateRequest $request): JsonResponse {
        $data = $request->validated();
        $user = $this->userRepository->firstOrCreate($data['mobile']);
        return ApiResponseClass::sendResponse(['user' => $user]);
  
        
    }



}
