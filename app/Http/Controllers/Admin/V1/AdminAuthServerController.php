<?php

namespace App\Http\Controllers\Admin\V1;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Classes\ApiResponseClass;
use App\Http\Requests\LoginOtpRequest;
use App\Http\Requests\LoginNasimTokenRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Http\Resources\OtpResource;
use App\Repositories\Contracts\AdminLoginRepositoryInterface;
use App\Repositories\Contracts\AdminRepositoryInterface;
use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\AdminAuthIamService;
use App\Services\AdminAuthServerService;
use App\Services\Contracts\OtpServiceInterface;
use App\Services\Contracts\SendSmsServiceInterface;
use App\Services\GapService;
use Illuminate\Support\Facades\DB;
use \Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Illuminate\Support\Facades\Cache;

class AdminAuthServerController extends Controller
{

    private $authIamService;
    private OtpRepositoryInterface $otpRepositoryInterface;
    private UserRepositoryInterface $userRepositoryInterface;
    private AdminLoginRepositoryInterface $adminLoginRepository;
    private AdminRepositoryInterface $adminRepository;
    private AdminAuthServerService $adminAuthServerService;

    public function __construct(AdminAuthIamService $authIamService, OtpRepositoryInterface $otpRepositoryInterface, UserRepositoryInterface $userRepositoryInterface, AdminRepositoryInterface $adminRepository, AdminLoginRepositoryInterface $adminLoginRepository, AdminAuthServerService $adminAuthServerService)
    {
        $this->authIamService = $authIamService;
        $this->otpRepositoryInterface = $otpRepositoryInterface;
        $this->userRepositoryInterface = $userRepositoryInterface;
        $this->adminRepository = $adminRepository;
        $this->adminLoginRepository = $adminLoginRepository;
        $this->adminAuthServerService = $adminAuthServerService;
    }

    #[OA\Get(
        path: "/admin/v1/keys",
        summary: "Auth Keys",
        description: "Auth Keys",
        tags: ["Admin: Admins Auth"],
        operationId: "admin-v1-keys",
        parameters: [],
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
            new OA\Response(response: 500, ref: '#/components/responses/500'),
        ]
    )]

    public function keys(Request $request) 
    {
        try {

            $keyType = $request->input('key_type', 'jwk');

            throw_if(empty($keyType), \InvalidArgumentException::class, 'key_type نباید خالی باشد.');
            throw_if(!in_array($keyType, ['jwk', 'pem']), \InvalidArgumentException::class, 'key_type باید یکی از مقادیر "jwk" یا "pem" باشد.');

            $keys = Cache::remember('waas_admin_server_keys_'.$keyType, 3600, function () use ($keyType) {

                $publicKeyPem = base64_decode(config('auth.admin.public_key'));
                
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
        path: "/admin/v1/waas-iam-login",
        summary: "Get sso redirect uri",
        description: "Get sso redirect uri to login admin user",
        tags: ["Admin: Admins Auth"],
        operationId: "admin-v1-login-uri",
        parameters: [
            new OA\Parameter(
                name: 'redirect_uri',
                description: 'Redirect Uri',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'http://localhost:3000/auth/callback'),
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'status', example: 'success'),
                new OA\Property(property: 'data', type: 'object', properties: [
                    new OA\Property(property: 'uri', type: 'string', example: 'https://login.razavi.ir/openidauthorize?client_id=YOUR_CLIENT_ID&redirect_uri=https://YOUR_APP/callback&scope=openid profile&response_type=code&state=YOUR_STATE&claims={"id_token":{"YOUR_REQUESTED_CLAIM1":null,"YOUR_REQUESTED_CLAIM2":null}}'),
                    new OA\Property(property: 'state', type: 'string', example: 'ieWsKvZGnKsS1nwQjB4H7BmMx8MxOXXX33HgwOsb')
                ]),
            ])),
        ]
    )]

    public function getIamLoginLink(Request $request)
    {
        try {
                
            $redirectUri = $request->input('redirect_uri');

            throw_if(empty($redirectUri), \InvalidArgumentException::class, 'redirect_uri نباید خالی باشد.');

            $response = $this->authIamService->getRedirectUri($redirectUri);

            return ApiResponseClass::sendResponse($response, '', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::throw($ex, $ex->getMessage());
        }
    }

    #[OA\Post(
        path: "/admin/v1/waas-iam-tokens",
        summary: "Get sso jwt tokens",
        description: "Get sso jwt tokens",
        tags: ["Admin: Admins Auth"],
        operationId: "admin-v1-waas-tokens",
        parameters: [
            new OA\Parameter(
                name: 'code',
                description: 'Authorization Code',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'string'),
            ),
            new OA\Parameter(
                name: 'redirect_uri',
                description: 'Redirect Uri',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'http://localhost:3000/auth/callback'),
            ),
            new OA\Parameter(
                name: 'state',
                description: 'Authorization State',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string'),
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'status', example: 'success'),
                new OA\Property(property: 'data', type: 'object', properties: [
                    new OA\Property(property: 'access_token', type: 'string', example: 'eyJxxxxxxxxxxiJ9.eyJxxxxxxxxxxCJ9.glhxxxxxxxxxxzlI'),
                    new OA\Property(property: 'refresh_token', type: 'string', example: 'eyJxxxxxxxxxxiJ9.eyJxxxxxxxxxxIn0.rNjxxxxxxxxxxbbc'),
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

    public function getIamTokens(Request $request)
    {
        $authorizationCode = $request->input('code');
        $redirectUri = $request->input('redirect_uri');
        $state = $request->input('state', '');

        try {

            throw_if(empty($authorizationCode), \InvalidArgumentException::class, 'Authorization Code نباید خالی باشد.');
            throw_if(empty($redirectUri), \InvalidArgumentException::class, 'redirect_uri نباید خالی باشد.');

            $tokenResponse = $this->authIamService->getAccessToken($authorizationCode, $redirectUri);

            $accessToken = $tokenResponse['access_token'];
            $idToken = $tokenResponse['id_token'];
            unset($tokenResponse['id_token']);

            $payload = $this->authIamService->validateToken($accessToken);
            $idPayload = $this->authIamService->validateToken($idToken);

            $tokenResponse['scope'] = isset($payload['scope']) ? explode(' ', $payload['scope']) : [];

            throw_if(empty($idPayload['username']), \InvalidArgumentException::class, 'username خالی است');

            if(empty($idPayload['username'])){
                throw new \Exception('Username is empty', 404);
            }

            $user_admin = $this->adminRepository->getAdminCanSsoLogin($idPayload['username']);
            
            
            if(empty($user_admin)){
                throw new \Exception('User not found', 401);
            }

            $adminData = [
                'iam_id' => $payload['sub'],
                'username' => $idPayload['username'],
            ];
            
            $logAdminData = [
                'login_type' => 'sso',
                'iam_id' => $payload['sub'],
                'admin_id' => $user_admin->id,
                // 'firstname' => $idPayload['firstname'] ?? '',
                // 'lastname' => $idPayload['lastname'] ?? '',
                // 'national_code' => $idPayload['national_code'] ?? '',
                // 'scope' => $tokenResponse['scope'],
                'ip_address' => $request->ip(),
                // 'grant_type' => 'authorization_code',
            ];

            // update admin data
            $this->adminRepository->upsertAdmin($adminData);
            // save log of login
            $this->adminLoginRepository->logAdminLogin($logAdminData);

            return $this->createTokens($user_admin);
            
        } catch (\Exception $ex) {
            return ApiResponseClass::throw($ex, $ex->getMessage(), 401);
        }
    }

    #[OA\Post(
        path: "/admin/v1/waas-otp-login",
        summary: "login with otp",
        description: "Send otp code to mobile number",
        tags: ["Admin: Admins Auth"],
        operationId: "admin-v1-waas-otp-login",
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

    public function otpLogin(LoginOtpRequest $request, OtpServiceInterface $otpService, SendSmsServiceInterface $sender)
    {
        DB::beginTransaction();
        try {

            $mobile = $request->validated('mobile');

            $user_admin = $this->adminRepository->getAdminCanOtpLogin($mobile);

            if(empty($user_admin)){
                throw new \Exception('User not found', 401);
            }

            if (!$this->otpRepositoryInterface->allowSendOtp($mobile)) {
                throw new \Exception("Otp code has already been sent");
            }

            $ip = $request->getClientIp();

            $code = $otpService->generate();

            $this->otpRepositoryInterface->store($request->validated(), $code, $ip);

            $sender->send($mobile, "محرمانه\nکد ورود به سامانه: {$code}\nحرم مطهر رضوی");

            DB::commit();

            return ApiResponseClass::sendResponse($request->validated(), 'Otp Create Successful', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex, $ex->getMessage());
        }
    }

    #[OA\Post(
        path: "/admin/v1/waas-otp-verify",
        summary: "verify otp",
        description: "Verify otp code",
        tags: ["Admin: Admins Auth"],
        operationId: "admin-v1-waas-otp-verify",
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

    public function otpVerify(VerifyOtpRequest $request)
    {
        try {
            $mobile = $request->validated('mobile');

            $ip = $request->getClientIp();

            $is_verified = $this->otpRepositoryInterface->verify($request->validated(), $ip);

            if ($is_verified) {

                $user_admin = $this->adminRepository->getAdminCanOtpLogin($mobile);

                if(empty($user_admin)){
                    throw new \Exception('User not found', 401);
                }

                $logAdminData = [
                    'login_type' => 'mobile',
                    'iam_id' => '',
                    'admin_id' => $user_admin->id,
                    // 'firstname' => $idPayload['firstname'] ?? '',
                    // 'lastname' => $idPayload['lastname'] ?? '',
                    // 'national_code' => $idPayload['national_code'] ?? '',
                    // 'scope' => $tokenResponse['scope'],
                    'ip_address' => $request->ip(),
                    // 'grant_type' => 'authorization_code',
                ];

                // save log of login
                $this->adminLoginRepository->logAdminLogin($logAdminData);

                return $this->createTokens($user_admin);
            }

            throw new \Exception('Otp Code is invalid', 404);

        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex, $ex->getMessage());
        }
    }

    #[OA\Post(
        path: "/admin/v1/waas-refresh",
        summary: "Refresh jwt tokens",
        description: "Refresh jwt tokens",
        tags: ["Admin: Admins Auth"],
        operationId: "admin-v1-waas-refresh",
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
            $tokenResponse = $this->adminAuthServerService->generateAccessTokenFromRefreshToken($refreshToken);

            if (!$tokenResponse) {
                throw new \Exception('Invalid or expired refresh token', 401);
            }

            // Get admin data for logging
            $adminData = $this->adminAuthServerService->validateRefreshToken($refreshToken);
            
            if ($adminData) {
                $logAdminData = [
                    'iam_id' => '',
                    'admin_id' => $adminData['admin_id'],
                    'ip_address' => $request->ip(),
                    'login_type' => 'refresh_token',
                ];

                // Save log
                $this->adminLoginRepository->logAdminLogin($logAdminData);
            }

            return ApiResponseClass::sendResponse($tokenResponse, '', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::throw($ex, $ex->getMessage());
        }
    }

    private function createTokens($admin)
    {

        $access_token = $this->adminAuthServerService->createToken($admin);
        $refresh_token = $this->adminAuthServerService->createRefreshToken($admin);

        return $this->respondWithToken($access_token, $refresh_token);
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
            'expires_in' => (int)config('auth.admin.jwt_ttl')
        ];

        return ApiResponseClass::sendResponse($response, '', 200);
    }

    #[OA\Post(
        path: "/admin/v1/waas-logout",
        summary: "Logout admin and invalidate refresh tokens",
        description: "Logout admin and invalidate all refresh tokens",
        tags: ["Admin: Admins Auth"],
        operationId: "admin-v1-waas-logout",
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
                $adminData = $this->adminAuthServerService->validateRefreshToken($refreshToken);
                if ($adminData) {
                    $this->adminAuthServerService->revokeRefreshToken($refreshToken);
                }
            } else {
                // If no specific token provided, you might want to get admin ID from JWT token
                // For now, we'll just return success
            }

            return ApiResponseClass::sendResponse([], 'Successfully logged out', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::throw($ex, $ex->getMessage());
        }
    }

    #[OA\Post(
        path: "/admin/v1/waas-logout-all",
        summary: "Logout admin from all devices by revoking all refresh tokens",
        description: "Logout admin from all devices by revoking all refresh tokens",
        tags: ["Admin: Admins Auth"],
        security: [['AdminToken' => []]],
        operationId: "admin-v1-waas-logout-all",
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
            $adminId = $request->attributes->get('waas_uuid');
            
            throw_if(empty($adminId), \InvalidArgumentException::class, 'admin_id نباید خالی باشد.');

            $this->adminAuthServerService->revokeAllAdminRefreshTokens($adminId);

            return ApiResponseClass::sendResponse([], 'Successfully logged out from all devices', 200);
        } catch (\Exception $ex) {
            return ApiResponseClass::throw($ex, $ex->getMessage());
        }
    }
}
