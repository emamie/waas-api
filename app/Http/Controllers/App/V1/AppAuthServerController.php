<?php

namespace App\Http\Controllers\App\V1;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Classes\ApiResponseClass;
use App\Http\Requests\LoginOtpRequest;
use App\Http\Requests\LoginNasimTokenRequest;
use App\Http\Requests\LoginShadTokenRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Http\Resources\OtpResource;
use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Services\Contracts\OtpServiceInterface;
use App\Services\Contracts\SendSmsServiceInterface;
use App\Services\DynamicSmsServiceFactory;
use App\Services\GapService;
use App\Services\ShadService;
use Illuminate\Support\Facades\DB;
use \Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Services\AppAuthServerService;
use InvalidArgumentException;

class AppAuthServerController extends Controller
{

    private OtpRepositoryInterface $otpRepositoryInterface;
    private AppAuthServerService $appAuthServerService;
    private ShadService $shadService;
    
    public function __construct(
        OtpRepositoryInterface $otpRepositoryInterface, 
        AppAuthServerService $appAuthServerService,
        ShadService $shadService
    )
    {
        $this->otpRepositoryInterface = $otpRepositoryInterface;
        $this->appAuthServerService = $appAuthServerService;
        $this->shadService = $shadService;
    }

    #[OA\Get(
        path: "/app/v1/keys",
        summary: "Auth Keys",
        description: "Auth Keys",
        tags: ["App: Users Auth"],
        operationId: "app-v1-keys",
        parameters: [
            new OA\Parameter(ref: "#/components/parameters/key_type"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                            new OA\Property(property: 'keys', type: 'array', items: new OA\Items(type: 'object', properties: [
                                new OA\Property(property: 'kty', type: 'string', example: 'RSA'),
                                new OA\Property(property: 'alg', type: 'string', example: 'RS256'),
                                new OA\Property(property: 'use', type: 'string', example: 'sig'),
                                new OA\Property(property: 'kid', type: 'string', example: '1b7xxxxxxxxxxba'),
                                new OA\Property(property: 'n', type: 'string', example: 'nZZC9Ity0SxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxfvJu6QOl6U'),
                                new OA\Property(property: 'e', type: 'string', example: 'AQAB'),
                            ])),
                        ]),
                    ],
                )
            ),
            new OA\Response(
                response: 201,
                description: 'Public Key Response',
                content: new OA\MediaType(
                    mediaType: 'text/plain',
                    example: "-----BEGIN PUBLIC KEY-----\nMxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxa\nMxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxa\nMxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxa\nMxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxa\nMxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxa\nMxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxaAAQ==\n-----END PUBLIC KEY-----"
                )
            ),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]

    public function keys(Request $request) 
    {
        try {

            $keyType = $request->input('key_type', 'jwk');

            throw_if(empty($keyType), \InvalidArgumentException::class, 'key_type نباید خالی باشد.');
            throw_if(!in_array($keyType, ['jwk', 'pem']), \InvalidArgumentException::class, 'key_type باید یکی از مقادیر "jwk" یا "pem" باشد.');

            $keys = Cache::remember('waas_user_keys_'.$keyType, 3600, function () use ($keyType) {

                $publicKeyPem = base64_decode(config('auth.app.public_key'));
                
                if($keyType=='jwk'){

                    $key = openssl_get_publickey($publicKeyPem);

                    throw_if(
                        !$key instanceof \OpenSSLAsymmetricKey, 
                        InvalidArgumentException::class, 
                        'Public key is not valid'
                    );

                    $details = openssl_pkey_get_details($key);

                    throw_if(
                        !is_array($details), 
                        InvalidArgumentException::class, 
                        'Public key details are not valid'
                    );

                    $keys = ['keys'=>[[
                        'kty' => 'RSA',
                        'alg' => 'RS256',
                        'use' => 'sig',
                        'kid' => sha1($publicKeyPem),
                        'n'   => strtr(rtrim(base64_encode($details['rsa']['n']), '='), '+/', '-_'),
                        'e'   => strtr(rtrim(base64_encode($details['rsa']['e']), '='), '+/', '-_'),
                    ]]];

                    return $keys;
                } else if($keyType=='pem'){
                    return $publicKeyPem;
                }
            });

            if($keyType=='pem'){
                echo $keys;
                exit;
            }
            
            return ApiResponseClass::sendResponse($keys, '', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex, $ex->getMessage());
        }
    }

    #[OA\Post(
        path: "/app/v1/login",
        summary: "login",
        description: "Send otp code to mobile number",
        tags: ["App: Users Auth"],
        operationId: "app-v1-login",
        parameters: [
            new OA\Parameter(ref: "#/components/parameters/mobile"),
            new OA\Parameter(ref: "#/components/parameters/project"),
            new OA\Parameter(ref: "#/components/parameters/device"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', properties: [
                        ]),
                    ],
                )
            ),
            new OA\Response(response: 422, ref: '#/components/responses/422'),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]

    public function login(LoginOtpRequest $request, OtpServiceInterface $otpService)
    {
        DB::beginTransaction();
        try {

            if (!$this->otpRepositoryInterface->allowSendOtp($request->validated('mobile'))) {
                throw new \Exception("Otp code has already been sent");
            }

            $ip = $request->getClientIp();

            $code = $otpService->generate();

            $this->otpRepositoryInterface->store($request->validated(), $code, $ip);

            // Get project from request and create appropriate SMS service
            $project = $request->validated('project');
            $sender = DynamicSmsServiceFactory::create($project);
            
            // Generate project-specific message
            $message = DynamicSmsServiceFactory::generateMessage($project, $code);

            $sender->send($request->validated('mobile'), $message);

            DB::commit();

            return ApiResponseClass::sendResponse($request->validated(), 'Otp Create Successful', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex, $ex->getMessage());
        }
    }

    #[OA\Post(
        path: "/app/v1/verify",
        summary: "verify",
        description: "Verify otp code",
        tags: ["App: Users Auth"],
        operationId: "app-v1-verify",
        parameters: [
            new OA\Parameter(ref: "#/components/parameters/mobile"),
            new OA\Parameter(ref: "#/components/parameters/code"),
            new OA\Parameter(ref: "#/components/parameters/project"),
            new OA\Parameter(ref: "#/components/parameters/device"),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'success'),
                        new OA\Property(property: 'data', type: 'object', ref: "#/components/schemas/tokens"),
                    ],
                )
            ),
            new OA\Response(response: 404, ref: '#/components/responses/404'),
            new OA\Response(response: 422, ref: '#/components/responses/422'),
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]

    public function verify(VerifyOtpRequest $request)
    {

        $ip = $request->getClientIp();

        $is_verified = $this->otpRepositoryInterface->verify($request->validated(), $ip);

        if ($is_verified) {
            return $this->createTokens($request->validated('mobile'), $request->validated('project'));
        }

        return ApiResponseClass::throw('', 'Otp Code is invalid', 200);
    }

    #[OA\Post(
        path: "/app/v1/login-nasim",
        summary: "login_nasim",
        description: "login with nasimrezvan token",
        tags: ["App: Users Auth"],
        operationId: "app-v1-login-nasim",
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

    public function loginNasimToken(LoginNasimTokenRequest $request)
    {
        $token = $request->validated('token');

        $mobile = GapService::getMobile($token);

        if ($mobile) {
            return $this->createTokens($mobile, $request->validated('project'));
        }

        return ApiResponseClass::throw('', 'Token is invalid', 404);
    }

    #[OA\Post(
        path: "/app/v1/login-shad",
        summary: "login_shad",
        description: "login with shad token",
        tags: ["App: Users Auth"],
        operationId: "app-v1-login-shad",
        parameters: [
            new OA\Parameter(
                name: 'userId',
                description: 'User Hash ID from Shad',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'string'),
            ),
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

    public function loginShadToken(LoginShadTokenRequest $request)
    {
        try {
            $userId = $request->validated('userId');

            // Get JWT token (cached)
            $token = $this->shadService->getJwtToken();
            
            if (!$token) {
                return ApiResponseClass::throw('', 'Failed to get Shad authentication token', 200);
            }

            // Get user info from Shad API
            $userInfo = $this->shadService->getUserInfo($token, $userId);
            
            if (!isset($userInfo['mobile'])) {
                return ApiResponseClass::throw('', 'User mobile not found', 200);
            }

            // Fix mobile format
            $mobile = fixMobile($userInfo['mobile']);

            if (!$mobile) {
                return ApiResponseClass::throw('', 'Invalid mobile number', 200);
            }

            return $this->createTokens($mobile, $request->validated('project'));
        } catch (\Exception $ex) {
            return ApiResponseClass::throw('', $ex->getMessage(), 200);
        }
    }

    private function createTokens($mobile, $project)
    {
        list($access_token, $refresh_token) = $this->appAuthServerService->createTokens($mobile, $project);
        return $this->respondWithToken($access_token, $refresh_token);
    }

    #[OA\Post(
        path: "/app/v1/refresh",
        summary: "Refresh jwt tokens",
        description: "Refresh jwt tokens",
        tags: ["App: Users Auth"],
        operationId: "app-v1-refresh",
        parameters: [
            new OA\Parameter(
                name: 'refresh_token',
                description: 'Refresh Token',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'string'),
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'status', example: 'success'),
                new OA\Property(property: 'data', type: 'object', properties: [
                    new OA\Property(property: 'access_token', type: 'string', example: 'eyJxxxxxxxxxxiJ9.eyJxxxxxxxxxxCJ9.glhxxxxxxxxxxzlI'),
                    // new OA\Property(property: 'refresh_token', type: 'string', example: 'eyJxxxxxxxxxxiJ9.eyJxxxxxxxxxxIn0.rNjxxxxxxxxxxbbc'),
                    new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
                    new OA\Property(property: 'expires_in', type: 'integer', example: 3600),
                    new OA\Property(
                        property: 'scope',
                        type: 'array',
                        items: new OA\Items(type: 'string'),
                        example: ['auth:admin', 'ziarat:admin', 'cms:admin', 'noor:admin', 'competition:admin', 'profile']
                    )
                ]),
            ])),
            new OA\Response(response: 500, ref: '#/components/responses/500')
        ]
    )]

    public function refreshTokens(Request $request)
    {
        $refreshToken = $request->input('refresh_token');
    
        try {
            throw_if(empty($refreshToken), \InvalidArgumentException::class, 'refresh_token نباید خالی باشد.');

            // Use Redis-based refresh token validation
            $tokenResponse = $this->appAuthServerService->generateAccessTokenFromRefreshToken($refreshToken);

            if (!$tokenResponse) {
                throw new \Exception('Invalid or expired refresh token', 401);
            }

            // Get admin data for logging
            // $userData = $this->appAuthServerService->validateRefreshToken($refreshToken);
            
            // if ($adminData) {
            //     $logAdminData = [
            //         'iam_id' => '',
            //         'admin_id' => $adminData['admin_id'],
            //         'ip_address' => $request->ip(),
            //         'login_type' => 'refresh_token',
            //     ];

            //     // Save log
            //     $this->adminLoginRepository->logAdminLogin($logAdminData);
            // }

            return ApiResponseClass::sendResponse($tokenResponse, '', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::throw($ex, $ex->getMessage());
        }
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken(string $access_token, string $refresh_token)
    {
        # This function is used to make JSON response with new
        # access token of current user
        $response = [
            'access_token' => $access_token,
            'refresh_token' => $refresh_token,
            'token_type' => 'Bearer',
            'expires_in' => (int)config('auth.app.jwt_ttl')
        ];

        return ApiResponseClass::sendResponse($response, '', 200);
    }

    #[OA\Post(
        path: "/app/v1/logout",
        summary: "Logout user and invalidate refresh tokens",
        description: "Logout user and invalidate all refresh tokens",
        tags: ["App: Users Auth"],
        operationId: "app-v1-logout",
        parameters: [
            new OA\Parameter(
                name: 'refresh_token',
                description: 'Refresh Token to revoke (optional)',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string'),
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'status', example: 'success'),
                new OA\Property(property: 'message', example: 'Successfully logged out'),
            ])),
            new OA\Response(response: 500, ref: '#/components/responses/500')
        ]
    )]

    public function logout(Request $request)
    {
        try {
            $refreshToken = $request->input('refresh_token');
            
            if ($refreshToken) {
                // Revoke specific refresh token
                $userData = $this->appAuthServerService->validateRefreshToken($refreshToken);
                if ($userData) {
                    $this->appAuthServerService->revokeRefreshToken($refreshToken);
                }
            } else {
                // If no specific token provided, you might want to get user ID from JWT token
                // For now, we'll just return success
            }

            return ApiResponseClass::sendResponse([], 'Successfully logged out', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::throw($ex, $ex->getMessage());
        }
    }

    #[OA\Post(
        path: "/app/v1/logout-all",
        summary: "Logout user from all devices by revoking all refresh tokens",
        description: "Logout user from all devices by revoking all refresh tokens",
        tags: ["App: Users Auth"],
        operationId: "app-v1-logout-all",
        security: [['AppToken' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'status', example: 'success'),
                new OA\Property(property: 'message', example: 'Successfully logged out from all devices'),
            ])),
            new OA\Response(response: 500, ref: '#/components/responses/500')
        ]
    )]

    public function logoutAll(Request $request)
    {
        try {
            $userId = $request->attributes->get('waas_uuid');
            
            throw_if(empty($userId), \InvalidArgumentException::class, 'waas_uuid نباید خالی باشد.');

            $this->appAuthServerService->revokeAllUserRefreshTokens($userId);

            return ApiResponseClass::sendResponse([], 'Successfully logged out from all devices', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::throw($ex, $ex->getMessage());
        }
    }

}
