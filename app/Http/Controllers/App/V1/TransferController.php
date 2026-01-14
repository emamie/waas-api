<?php

namespace App\Http\Controllers\App\V1;

use App\Classes\ApiResponseClass;
use App\Models\User;
use Illuminate\Http\Request;
use App\Enums\UserGenderEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Http\JsonResponse;
use App\Services\SabtAhvalService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Traits\NationalCodeValidator;
use App\Exceptions\InvalidUserInfoException;
use App\Http\Resources\UserResourceDetailed;
use App\Exceptions\ConnectToSabtAhvalAPIException;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\AppAuthServerService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;
use Illuminate\Support\Str;
use App\Http\Requests\LoginNasimTokenRequest;
use App\Services\GapService;

class TransferController extends Controller {

    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly AppAuthServerService $appAuthServerService,
    ) {
    }

    #[OA\Post(
        path: "/app/v1/transfer/initiate",
        summary: "Transfer JWT token initiate",
        description: "Transfer JWT token initiate",
        tags: ["App: Users Auth"],
        security: [['AppToken' => []]],
        operationId: "app-v1-transfer-initiate",
        parameters: [
            new OA\Parameter(name: "refresh_token", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "q4kWQpfdlEP4sJwKGIDaAmPBxtXqGhg0v7gJV9Xrh8jQrW8Dfzs09wzX5bFgsaGp"),
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "transfer_key", type: "string", example: 'q4kWQpfdlEP4sJwKGIDaAmPBxtXqGhg0v7gJV9Xrh8jQrW8Dfzs09wzX5bFgsaGp'),
                        new OA\Property(property: 'expires_at', type: 'string', example: '2025-02-15 03:10:25'),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function initiate(Request $request): JsonResponse {
        try {

            $token = $request->bearerToken();

            if (!$token) {
                throw new Exception('Token is required', 400);
            }

            $request->validate([
                'refresh_token' => ['nullable', 'string', 'regex:/^[a-f0-9]{128}$/']
            ], [
                'refresh_token.string' => 'فرمت refresh_token معتبر نیست.',
                'refresh_token.regex' => 'فرمت refresh_token معتبر نیست.'
            ]);

            $refreshToken = $request->input('refresh_token', '');

            list($transferKey, $expiresAt) = $this->generateTransferKey($token, $refreshToken);
            
            return ApiResponseClass::sendResponse([
                'transfer_key' => $transferKey,
                'expires_at' => $expiresAt,
            ]);

        } catch (Exception $exception) {

            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));

        }
    }

    #[OA\Post(
        path: "/app/v1/transfer/initiate-nasim",
        summary: "Transfer JWT token initiate nasim",
        description: "Transfer JWT token initiate nasim",
        tags: ["App: Users Auth"],
        operationId: "app-v1-transfer-initiate-nasim",
        parameters: [
            new OA\Parameter(ref: "#/components/parameters/token"),
            new OA\Parameter(ref: "#/components/parameters/project"),
            new OA\Parameter(ref: "#/components/parameters/device"),
        ],
        responses: [
            new OA\Response(response: 200, ref: '#/components/responses/deprecated-return-tokens'),
            new OA\Response(response: 400, ref: '#/components/responses/deprecated-validation'),
            new OA\Response(response: 404, ref: '#/components/responses/deprecated-invalid'),
            new OA\Response(response: 500, ref: '#/components/responses/deprecated-server-error'),
        ]
    )]
    public function initiateNasimToken(LoginNasimTokenRequest $request): JsonResponse {
        try {

            $token = $request->validated('token');

            $mobile = GapService::getMobile($token);
    
            if (!$mobile) {
                return ApiResponseClass::throw('', 'Token is invalid', 404);
            }

            list($access_token, $refresh_token) = $this->appAuthServerService->createTokens($mobile, $request->validated('project'));

            list($transferKey, $expiresAt) = $this->generateTransferKey($access_token, $refresh_token);
            
            return ApiResponseClass::sendResponse([
                'transfer_key' => $transferKey,
                'expires_at' => $expiresAt,
            ]);

        } catch (Exception $exception) {

            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));

        }
    }

    #[OA\Post(
        path: "/app/v1/transfer/complete",
        summary: "Transfer JWT token complete",
        description: "Transfer JWT token complete",
        tags: ["App: Users Auth"],
        security: [[]],
        operationId: "app-v1-transfer-complete",
        parameters: [
            new OA\Parameter(name: "transfer_key", in: "query", required: true, schema: new OA\Schema(type: "string"), example: "q4kWQpfdlEP4sJwKGIDaAmPBxtXqGhg0v7gJV9Xrh8jQrW8Dfzs09wzX5bFgsaGp"),
        ], 
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "token", type: 'object', ref: "#/components/schemas/access_token"),
                        new OA\Property(property: "refresh_token", type: 'string', example: 'q4kWQpfdlEP4sJwKGIDaAmPBxtXqGhg0v7gJV9Xrh8jQrW8Dfzs09wzX5bFgsaGp'),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function complete(Request $request): JsonResponse {
        try{

            $transferKey = $request->input('transfer_key');

            if (!$transferKey) {
                throw new Exception('Transfer key is required', 400);
            }

            $token = Cache::get("waas_transfer:$transferKey");
            $refreshToken = Cache::get("waas_transfer:$transferKey:refresh_token");

            if (!$token) {
                throw new Exception('Invalid or expired transfer key', 404);
            }
        
            // حذف کلید از Cache (یک‌بار مصرف)
            Cache::forget("waas_transfer:$transferKey");
            Cache::forget("waas_transfer:$transferKey:refresh_token");
        
            return ApiResponseClass::sendResponse(['token' => $token, 'refresh_token' => $refreshToken]);

        } catch (Exception $exception) {

            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
            
        }
    }

    #[OA\Post(
        path: "/app/v1/transfer/khadem-app-login-initiate",
        summary: "Khadem App Login Initiate",
        description: "Khadem App Login Initiate",
        tags: ["App: Users Auth"],
        security: [['SystemToken' => []]],
        operationId: "app-v1-transfer-khadem-app-login-initiate",
        parameters: [
            new OA\Parameter(ref: "#/components/parameters/mobile"),
        ], 
        responses: [
            new OA\Response(response: 200, description: "Success", content: new OA\JsonContent(
                type: "object",
                properties: [
                    new OA\Property(property: 'status', type: 'string', example: 'success'),
                    new OA\Property(property: 'data', type: 'object', properties: [
                        new OA\Property(property: "transfer_key", type: "string", example: 'q4kWQpfdlEP4sJwKGIDaAmPBxtXqGhg0v7gJV9Xrh8jQrW8Dfzs09wzX5bFgsaGp'),
                        new OA\Property(property: 'expires_at', type: 'string', example: '2025-02-15 03:10:25'),
                    ])
                ],
            )),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function khademAppLoginInitiate(Request $request): JsonResponse {
        try{

            $request->validate([
                'mobile' => ['required', 'regex:/^(\+98|0)?9\d{9}$/']
            ], [
                'mobile.required' => 'وارد کردن شماره موبایل الزامی است.',
                'mobile.regex' => 'فرمت شماره موبایل معتبر نیست.'
            ]);

            list($access_token, $refresh_token) = $this->appAuthServerService->createTokens($request->mobile, 'khadem');

            if (!$access_token) {
                throw new Exception('Invalid or expired transfer key', 404);
            }
        
            list($transferKey, $expiresAt) = $this->generateTransferKey($access_token, $refresh_token);
            
            return ApiResponseClass::sendResponse([
                'transfer_key' => $transferKey,
                'expires_at' => $expiresAt,
            ]);

        } catch (Exception $exception) {

            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
            
        }
    }

    private function generateTransferKey(string $token, string $refreshToken="")
    {
        $ttl = 60;

        do{
            $transferKey = Str::random(64);
            $key = "waas_transfer:$transferKey";
        }
        while(Cache::has($key));
        
        Cache::put($key, $token, $ttl);
        Cache::put("{$key}:refresh_token", $refreshToken, $ttl);

        $expiresAt = Carbon::now()->timezone(config('app.timezone'))->addSeconds($ttl);

        $formattedExpiresAt = $expiresAt->format('Y-m-d H:i:s');

        return [$transferKey, $formattedExpiresAt];
    }

}
