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
use App\Http\Resources\UserBulkResource;
use App\Repositories\Contracts\UserRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use OpenApi\Attributes as OA;

class ProfileController extends Controller {

    use NationalCodeValidator;

    private array $form = [];
    private User $authenticated_user;

    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {
    }


    #[OA\Get(
        path: "/app/v1/profile",
        summary: "Get user profile",
        description: "Get user profile",
        tags: ["App: Users Profile"],
        security: [['AppToken' => []]],
        operationId: "app-v1-profile",
        parameters: [
            
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", ref: "#/components/responses/app-user-profile-response"),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]  

    #[OA\Get(
        path: "/app/v1/user",
        summary: "Get user profile (Alias)",
        description: "Alias for /app/v1/profile",
        tags: ["App: Users Profile"],
        security: [['AppToken' => []]],
        operationId: "app-v1-get-user",
        parameters: [
            
        ],
        responses: [
            new OA\Response(response: 200, description: "Success", ref: "#/components/responses/app-user-profile-response"),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]  

    public function info(): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        return ApiResponseClass::sendResponse(new UserResourceDetailed($this->authenticated_user));
    }


    #[OA\Post(
        path: "/app/v1/users/bulk",
        summary: "Get list of users with UUIDs",
        description: "Get list of users with UUIDs.",
        tags: ["App: Users"],
        security: [['AppToken' => []]],
        operationId: "app-v1-users-bulk",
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
                                    ]
                                ),
                            ),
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


    #[OA\Post(
        path: "/system/v1/get-user-uuid",
        summary: "Get user profile by uuid",
        description: "Get user profile by uuid",
        tags: ["System: Users Profile"],
        security: [['SystemToken' => []]],
        operationId: "system-v1-get-user-uuid",
        parameters: [
            new OA\Parameter(ref: "#/components/parameters/uuid"),
        ], 
        responses: [
            new OA\Response(response: 200, description: "Success", ref: "#/components/responses/app-user-profile-response"),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )] 
    public function getUserByUuid(Request $request): JsonResponse {
        try{

            $request->validate([
                'uuid' => ['required', 'uuid']
            ], [
                'uuid.required' => 'وارد کردن شناسه uuid الزامی است.',
                'uuid.uuid' => 'فرمت شناسه uuid معتبر نیست.'
            ]);

            $user = $this->userRepository->getOrFailUserById($request->uuid);
            return ApiResponseClass::sendResponse(new UserResourceDetailed($user));

        } catch (Exception $exception) {

            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
            
        }
    }

    // @TODO remove this method
    public function register(Request $request): JsonResponse {

        try {

            $profile = $this->userRepository->getUserByMobile($request->gprofile['mobile']);
            $token = $request->header('Gtoken');

            if(!$profile){
                $this->prepare_form_data($request);
                $validator = $this->validate_request();
                if ($validator->fails()) {
                    $errors = [];
                    foreach ($validator->errors()->all() as $error) {
                        $errors[] = $error;
                    }
                    return ApiResponseClass::sendError('خطا در اعتبارسنجی داده‌ها', 422, $errors);
                }
                $this->form['mobile'] = $request->gprofile['mobile'];
                $this->form['status'] = UserStatusEnum::Active;
                $profile = $this->userRepository->createUser($this->form);
                // $token = $this->sessionRepository->renewTokenForUserWithMacAddress($profile->id, [
                //     'ip' => $request->ip(),
                //     'mac_address' => substr(exec('getmac'), 0, 17),
                // ]);
            }

            return ApiResponseClass::sendResponse([
                'gprofile' => $request->gprofile,
                'profile' => new UserResourceDetailed($profile),
                'token' => $token,
            ]);

        }catch (InvalidUserInfoException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        }catch (\Exception $exception) {
            Log::error($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'متاسفانه انجام فرایند درخواستی مشکلی بوجود آمد و عملیات ناموفق بود.',
            ], 400);
        }

    }

    #[OA\put(
        path: "/app/v1/profile",
        summary: "Update user profile",
        description: "Update user profile",
        tags: ["App: Users Profile"],
        security: [['AppToken' => []]],
        operationId: "app-v1-update-profile",
        parameters: [
            new OA\Parameter(name: "firstname", in: "query", required: false, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 50), example: "Mahdi"),
            new OA\Parameter(name: "lastname", in: "query", required: false, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 50), example: "Hosseini"),
            new OA\Parameter(name: "gender", in: "query", required: false, schema: new OA\Schema(type: "string", enum: ["male", "female", "unknown"]), example: "male"),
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
            new OA\Response(response: 200, description: "Success", ref: "#/components/responses/app-user-profile-response"),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )] 

    public function update(Request $request): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        try {

            $this->prepare_form_data($request);
            $validator = $this->validate_request();
            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
            }

            //Inquiry From Sabt Ahval:
            // $this->inquiry_info_from_sabtahval();

            $updated_user = $this->userRepository->updateUser($this->authenticated_user->id, $this->form);

            return ApiResponseClass::sendResponse(new UserResourceDetailed($updated_user));

        }catch (InvalidUserInfoException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        }catch (\Exception $exception) {
            Log::error($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'متاسفانه انجام فرایند درخواستی مشکلی بوجود آمد و عملیات ناموفق بود.',
            ], 400);
        }

    }

    #[OA\Get(
        path: "/app/v1/profile/fields",
        summary: "Get user profile fields (non-empty only)",
        description: "Get user profile with only non-empty fields",
        tags: ["App: Users Profile"],
        security: [['AppToken' => []]],
        operationId: "app-v1-profile-fields",
        parameters: [],
        responses: [
            new OA\Response(response: 200, description: "Success", ref: "#/components/responses/app-user-profile-response"),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function getProfileFields(): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        
        try {
            // Get only non-empty fields from user profile
            $profileFields = [];
            $userAttributes = $this->authenticated_user->getAttributes();
            
            // Define the fields we want to check
            $profileFieldNames = [
                'firstname', 'lastname', 'mobile', 'gender', 'nationality', 
                'father_name', 'national_code', 'shenasnameh_number', 
                'birth_date', 'city_id', 'postal_code', 'address', 
                'noor_id', 'is_authenticated'
            ];
            
            foreach ($profileFieldNames as $field) {
                if (isset($userAttributes[$field]) && !empty($userAttributes[$field])) {
                    $profileFields[$field] = $userAttributes[$field];
                }
            }
            
            // Add computed fields if they exist
            if ($this->authenticated_user->full_name) {
                $profileFields['full_name'] = $this->authenticated_user->full_name;
            }
            
            if ($this->authenticated_user->age) {
                $profileFields['age'] = $this->authenticated_user->age;
            }
            
            return ApiResponseClass::sendResponse($profileFields);
            
        } catch (Exception $exception) {
            Log::error($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'متاسفانه انجام فرایند درخواستی مشکلی بوجود آمد و عملیات ناموفق بود.',
            ], 500);
        }
    }

    #[OA\Put(
        path: "/app/v1/profile/fields",
        summary: "Update specific user profile fields",
        description: "Update one or multiple user profile fields without requiring all values",
        tags: ["App: Users Profile"],
        security: [['AppToken' => []]],
        operationId: "app-v1-update-profile-fields",
        parameters: [
            new OA\Parameter(name: "firstname", in: "query", required: false, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 50), example: "Mahdi"),
            new OA\Parameter(name: "lastname", in: "query", required: false, schema: new OA\Schema(type: "string", minLength: 2, maxLength: 50), example: "Hosseini"),
            new OA\Parameter(name: "gender", in: "query", required: false, schema: new OA\Schema(type: "string", enum: ["male", "female", "unknown"]), example: "male"),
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
            new OA\Response(response: 200, description: "Success", ref: "#/components/responses/app-user-profile-response"),
            new OA\Response(response: 404, description: "User not found"),
            new OA\Response(response: 500, ref: "#/components/responses/500"),
        ]
    )]

    public function updateProfileFields(Request $request): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        
        try {
            // Get only the fields that are present in the request
            $updateData = $request->only([
                'firstname', 'lastname', 'gender', 'nationality', 'father_name',
                'national_code', 'shenasnameh_number', 'birth_date', 'city_id',
                'postal_code', 'address'
            ]);
            
            // Remove empty values
            $updateData = array_filter($updateData, function($value) {
                return $value !== null && $value !== '';
            });
            
            if (empty($updateData)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'هیچ فیلد معتبری برای به‌روزرسانی ارسال نشده است.',
                ], 400);
            }
            
            // Prepare and validate the data
            $this->prepare_form_data_for_fields($request, $updateData);
            $validator = $this->validate_request_for_fields($updateData);
            
            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
            }
            
            // Update the user with only the provided fields
            $updated_user = $this->userRepository->updateUser($this->authenticated_user->id, $this->form);
            
            return ApiResponseClass::sendResponse(new UserResourceDetailed($updated_user));
            
        } catch (InvalidUserInfoException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        } catch (Exception $exception) {
            Log::error($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'متاسفانه انجام فرایند درخواستی مشکلی بوجود آمد و عملیات ناموفق بود.',
            ], 500);
        }
    }

    public function join(Request $request): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $mobile = to_en_numeric($request->mobile);
        $code = to_en_numeric($request->code);
        $profile = $this->userRepository->getUserByMobile($request->gprofile['mobile']);

        if ($profile) {
            return ApiResponseClass::sendError('اتصال به پروفایل کاربری قبلا انجام شده است', 400);
        }

        $token = "";
        $profile = $this->userRepository->getJoinUser($code, $mobile);

        if(!$profile) {
            return ApiResponseClass::sendError('اطلاعات عضو یافت نشد', 400);
        }

        $profile->mobile = $request->gprofile['mobile'];
        $profile = $this->userRepository->updateUser($profile->id, $profile->toArray());
        $token = $this->sessionRepository->renewTokenForUserWithMacAddress($profile->id, [
            'ip' => $request->ip(),
            'mac_address' => substr(exec('getmac'), 0, 17),
        ]);

        return ApiResponseClass::sendResponse([
            'gprofile' => $request->gprofile,
            'profile' => new UserResourceDetailed($profile),
            'token' => $token,
        ]);
    }

    public function switch_user(Request $request): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $requested_user = $this->userRepository->getOrFailUserById($request->user_id);

        //Validation:
        if (!$this->authenticated_user->hasCommonGroupWithUser($requested_user)) {
            return response()->json([
                'status' => 'error',
                'message' => 'اطلاعات کاربر مورد نظر یافت نشد!',
            ], 404);
        }

        $token = str_replace('Bearer ', '', $request->header('Authorization'));

        // $token = $this->sessionRepository->renewTokenForUserWithMacAddress($requested_user->id, [
        //     'ip' => $request->ip(),
        //     'mac_address' => substr(exec('getmac'), 0, 17),
        // ]);

        return response()->json([
            'status' => 'ok',
            'token' => $token,
            'user' => new UserResourceDetailed($requested_user),
        ]);

    }

    //================================

    private function prepare_form_data(Request $request): void {
        
        $request->merge([
            'firstname' => $request->firstname?:$request->first_name, // Convert to proper case
            'lastname' => $request->lastname?:$request->last_name, // Convert to proper case
        ]);

        if (!$request->gender || !in_array($request->gender, UserGenderEnum::getKeys())) {
            throw new InvalidUserInfoException("جنسیت به درستی تعیین نشده است!");
        }

        $this->form['firstname'] = to_fa_letter($request->firstname);
        $this->form['lastname'] = to_fa_letter($request->lastname);
        $this->form['gender'] = UserGenderEnum::fromKey($request->gender);
        $this->form['nationality'] = strtoupper($request->nationality);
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
            'gender' => ['required'],
            'nationality' => ['required', 'size:2'],
            'birth_date' => ['nullable', 'size:10'],
            'father_name' => ['nullable', 'max:50'],
            'shenasnameh_number' => ['nullable', 'max:10'],
            'city_id' => ['nullable', 'integer', 'exists:App\Models\City,id'],
            'postal_code' => ['nullable', 'digits:10'],
            'address' => ['nullable', 'max:500'],
            'national_code' => [
                'required',
//                'unique:App\Models\User,national_code,' . $this->authenticated_user->id,
                function ($attribute, $value, $fail) {
                    if ($this->form['nationality'] === 'IR') {
                        if (!$this->validate_national_code($value)) {
                            $fail("کدملی وارد شده معتبر نمی‌باشد.");
                        }
                    }
                },
            ],
        ], [
            'national_code.unique' => 'کدملی وارد شده تکراری است.',
        ]);

    }

    private function inquiry_info_from_sabtahval(): void {

        $birth_date = $this->form['birth_date'];
        $national_code = $this->form['national_code'];

        if (!$birth_date || !$national_code) {
            $this->form['is_authenticated'] = false;
            return;
        }

        try {

            $is_authenticated = (new SabtAhvalService)->check($national_code, $birth_date);

            if ($is_authenticated) {
                $this->form['is_authenticated'] = true;
            }else {
                throw new InvalidUserInfoException("طبق استعلام از ثبت احوال، کدملی و یا تاریخ تولد ثبت شده صحیح نمی‌باشند!");
            }

        }catch (ConnectToSabtAhvalAPIException $exception) {
            Log::error("ارتباط با ثبت احوال برقرار نشد!");
            // ارتباط با سرویس ثبت احوال برقرار نشده است!
            //فلذا اقدام خاصی انجام نمی‌دهیم و فیلد احراز هویت شده هم تغییر نمی‌کند.
        }

    }

    private function prepare_form_data_for_fields(Request $request, array $updateData): void {
        $this->form = [];
        
        // Handle firstname/lastname aliases
        if (isset($updateData['firstname']) || isset($updateData['first_name'])) {
            $this->form['firstname'] = to_fa_letter($updateData['firstname'] ?? $updateData['first_name']);
        }
        
        if (isset($updateData['lastname']) || isset($updateData['last_name'])) {
            $this->form['lastname'] = to_fa_letter($updateData['lastname'] ?? $updateData['last_name']);
        }
        
        // Handle gender validation
        if (isset($updateData['gender'])) {
            if (!in_array($updateData['gender'], UserGenderEnum::getKeys())) {
                throw new InvalidUserInfoException("جنسیت به درستی تعیین نشده است!");
            }
            $this->form['gender'] = UserGenderEnum::fromKey($updateData['gender']);
        }
        
        // Handle other fields
        if (isset($updateData['nationality'])) {
            $this->form['nationality'] = strtoupper($updateData['nationality']);
        }
        
        if (isset($updateData['father_name'])) {
            $this->form['father_name'] = to_fa_letter($updateData['father_name']);
        }
        
        if (isset($updateData['national_code'])) {
            $this->form['national_code'] = to_en_numeric($updateData['national_code']);
        }
        
        if (isset($updateData['shenasnameh_number'])) {
            $this->form['shenasnameh_number'] = to_en_numeric($updateData['shenasnameh_number']);
        }
        
        if (isset($updateData['birth_date'])) {
            $this->form['birth_date'] = gregorian_date($updateData['birth_date']);
        }
        
        if (isset($updateData['city_id'])) {
            $this->form['city_id'] = $updateData['city_id'];
        }
        
        if (isset($updateData['postal_code'])) {
            $this->form['postal_code'] = to_en_numeric($updateData['postal_code']);
        }
        
        if (isset($updateData['address'])) {
            $this->form['address'] = to_fa_letter(to_fa_numeric($updateData['address']));
        }
    }

    private function validate_request_for_fields(array $updateData): Validator {
        $rules = [];
        
        // Only validate fields that are being updated
        if (isset($updateData['firstname']) || isset($updateData['first_name'])) {
            $rules['firstname'] = ['required', 'min:2', 'max:50'];
        }
        
        if (isset($updateData['lastname']) || isset($updateData['last_name'])) {
            $rules['lastname'] = ['required', 'min:2', 'max:50'];
        }
        
        if (isset($updateData['gender'])) {
            $rules['gender'] = ['required'];
        }
        
        if (isset($updateData['nationality'])) {
            $rules['nationality'] = ['required', 'size:2'];
        }
        
        if (isset($updateData['birth_date'])) {
            $rules['birth_date'] = ['nullable', 'size:10'];
        }
        
        if (isset($updateData['father_name'])) {
            $rules['father_name'] = ['nullable', 'max:50'];
        }
        
        if (isset($updateData['shenasnameh_number'])) {
            $rules['shenasnameh_number'] = ['nullable', 'max:10'];
        }
        
        if (isset($updateData['city_id'])) {
            $rules['city_id'] = ['nullable', 'integer', 'exists:App\Models\City,id'];
        }
        
        if (isset($updateData['postal_code'])) {
            $rules['postal_code'] = ['nullable', 'digits:10'];
        }
        
        if (isset($updateData['address'])) {
            $rules['address'] = ['nullable', 'max:500'];
        }
        
        if (isset($updateData['national_code'])) {
            $rules['national_code'] = [
                'required',
                function ($attribute, $value, $fail) {
                    if (isset($this->form['nationality']) && $this->form['nationality'] === 'IR') {
                        if (!$this->validate_national_code($value)) {
                            $fail("کدملی وارد شده معتبر نمی‌باشد.");
                        }
                    }
                },
            ];
        }
        
        return ValidatorFacade::make($this->form, $rules, [
            'national_code.unique' => 'کدملی وارد شده تکراری است.',
        ]);
    }

}
