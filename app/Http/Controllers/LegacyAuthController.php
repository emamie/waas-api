<?php

namespace App\Http\Controllers;

use App\Models\Otp;
use App\Classes\LegacyApiResponseClass AS ApiResponseClass;
use App\Http\Requests\LoginOtpRequest;
use App\Http\Requests\LoginNasimTokenRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Http\Resources\OtpResource;
use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\OtpServiceInterface;
use App\Services\Contracts\SendSmsServiceInterface;
use App\Services\GapService;
use Illuminate\Support\Facades\DB;
use \Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;
use Illuminate\Support\Facades\Cache;

class LegacyAuthController extends Controller
{

    private OtpRepositoryInterface $otpRepositoryInterface;
    private UserRepositoryInterface $userRepositoryInterface;

    public function __construct(OtpRepositoryInterface $otpRepositoryInterface, UserRepositoryInterface $userRepositoryInterface)
    {
        $this->otpRepositoryInterface = $otpRepositoryInterface;
        $this->userRepositoryInterface = $userRepositoryInterface;
    }

    #[OA\Post(
        path: "/api/auth/login",
        summary: "login",
        description: "Send otp code to mobile number",
        tags: ["Legacy"],
        deprecated: true,
        operationId: "login",
        parameters: [
            new OA\Parameter(ref: "#/components/parameters/mobile"),
            new OA\Parameter(ref: "#/components/parameters/project"),
            new OA\Parameter(ref: "#/components/parameters/device"),
        ],
        responses: [
            new OA\Response(response: 201, ref: '#/components/responses/deprecated-send-otp'),
            new OA\Response(response: 400, ref: '#/components/responses/deprecated-validation'),
            new OA\Response(response: 500, ref: '#/components/responses/deprecated-server-error'),
        ]
    )]

    public function login(LoginOtpRequest $request, OtpServiceInterface $otpService, SendSmsServiceInterface $sender)
    {
        DB::beginTransaction();
        try {

            if (!$this->otpRepositoryInterface->allowSendOtp($request->validated('mobile'))) {
                throw new \Exception("Otp code has already been sent");
            }

            $ip = $request->getClientIp();

            $code = $otpService->generate();

            $this->otpRepositoryInterface->store($request->validated(), $code, $ip);

            $sender->send($request->validated('mobile'), "محرمانه\nکد ورود به سامانه: {$code}\nحرم مطهر رضوی");

            DB::commit();

            return ApiResponseClass::sendResponse($request->validated(), 'Otp Create Successful', 201);
        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex, $ex->getMessage());
        }
    }

    #[OA\Post(
        path: "/api/auth/verify",
        summary: "verify",
        description: "Verify otp code",
        tags: ["Legacy"],
        deprecated: true,
        operationId: "verify",
        parameters: [
            new OA\Parameter(ref: "#/components/parameters/mobile"),
            new OA\Parameter(ref: "#/components/parameters/code"),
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

    public function verify(VerifyOtpRequest $request)
    {

        $ip = $request->getClientIp();

        $is_verified = $this->otpRepositoryInterface->verify($request->validated(), $ip);

        if ($is_verified) {
            return $this->createTokens($request->validated('mobile'));
        }

        return ApiResponseClass::throw('', 'Otp Code is invalid', 200);
    }

    #[OA\Post(
        path: "/api/auth/login_nasim",
        summary: "login_nasim",
        description: "login with nasimrezvan token",
        tags: ["Legacy"],
        deprecated: true,
        operationId: "login_nasim",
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
            return $this->createTokens($mobile);
        }

        return ApiResponseClass::throw('', 'Token is invalid', 200);
    }

    private function createTokens($mobile)
    {
        $user = $this->userRepositoryInterface->firstOrCreate($mobile);

        # @TODO add kid to header
        $kid = Cache::remember('waas_user_kid', 3600, function () {

            $publicKeyPem = base64_decode(config('auth.app.public_key'));
            return sha1($publicKeyPem);

        });

        $refresh_token = auth()->setTTL(config('jwt.refresh_ttl'))->claims(['mobile' => $user->mobile, 'refresh' => 1])->login($user);

        $access_token = auth()->setTTL(config('jwt.ttl'))->claims(['mobile' => $user->mobile, 'name' => $user->firstname . ' ' . $user->lastname, 'refresh' => 0])->login($user);

        return $this->respondWithToken($access_token, $refresh_token);
    }

    public function logout()
    {
        // Auth::logout();
        // return response()->json([
        //     'status' => 'success',
        //     'message' => 'Successfully logged out',
        // ]);
    }

    public function refresh(LoginOtpRequest $request)
    {

        // @TODO
        //$token = $request->bearerToken();
        //$pay = auth()->payload();
        // $pay = auth()->setToken($token)->payload();
        // dd($token, $pay->getClaims(),$pay->get('exp'), $pay->get('refresh'), auth()->check());
        // $refresh_token = auth()->setTTL(config('jwt.refresh_ttl'))->claims(['refresh' => 1])->login($user);

        // return response()->json([
        //     'status' => 'success',
        //     'user' => Auth::user(),
        //     'authorisation' => [
        //         'token' => Auth::refresh(),
        //         'type' => 'bearer',
        //     ]
        // ]);
        return $this->respondWithToken(auth()->refresh());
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

}
