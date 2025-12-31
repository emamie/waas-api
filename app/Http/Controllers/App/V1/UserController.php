<?php

namespace App\Http\Controllers\App\V1;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Enums\UserGenderEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Validator;
use App\Traits\NationalCodeValidator;
use App\Repositories\Contracts\GroupRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Exceptions\InvalidUserInfoException;
use App\Http\Resources\UserForGroupResource;
use App\Http\Resources\UserForGroupResourceDetailed;
use Illuminate\Support\Facades\Validator as ValidatorFacade;

class UserController extends Controller {

    use NationalCodeValidator;

    private array $form = [];
    private ?int $member_id = null;
    private ?int $group_id = null;
    private bool $is_edit_mode = false;
    private User $authenticated_user;

    public function __construct(
        private readonly GroupRepositoryInterface $groupRepository,
        private readonly UserRepositoryInterface $userRepository,
    ) {
        
    }

    public function list(int $group_id): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $this->authorize_user($group_id);
        $members = $this->userRepository->getUsersForGroup($group_id);
        return response()->json(UserForGroupResource::collection($members));
    }

    public function single(int $group_id, int $member_id): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $this->authorize_user($group_id);
        $member = $this->userRepository->getUserForGroup($group_id, $member_id);
        return response()->json(new UserForGroupResourceDetailed($member));
    }

    public function store(Request $request, int $group_id): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $this->authorize_user($group_id);
        return $this->create_or_update($request);
    }

    public function update(Request $request, int $group_id, int $member_id): JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $this->authorize_user($group_id);
        $group = $this->groupRepository->getOrFailGroupById($group_id);
        $member = $this->userRepository->getOrFailUserById($member_id);
        abort_if(!$member->isUserOfGroup($group), 404);
        $this->is_edit_mode = true;
        $this->member_id = $member_id;
        return $this->create_or_update($request);
    }

    public function delete(int $group_id, int $member_id): Response|JsonResponse {
        $this->authenticated_user = request()->attributes->get('waas_user');
        $group = $this->groupRepository->getOrFailGroupById($group_id);
        if ($group->owner_id !== $this->authenticated_user->id) {
            return response()->json(['status' => 'error', 'message' => 'امکان حذف عضو، فقط در اختیار مدیر گروه می‌باشد!'], 403);
        }
        $this->userRepository->deleteUser($member_id);
        return response()->noContent();
    }

    //================================

    private function authorize_user(int $group_id): void {
        $group = $this->groupRepository->getOrFailGroupById($group_id);
        abort_if(!$this->authenticated_user->isUserOfGroup($group), 404);
        $this->group_id = $group_id;
    }

    private function create_or_update(Request $request): JsonResponse {
        //اضافه کردن عضو زیرمجموعه به یک گروه یا ویرایش اطلاعات یکی از اعضای زیرمجموعه گروه
        
        try{
            $this->prepare_form_data($request);
            $validator = $this->validate_request();
            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'messages' => $validator->errors()], 400);
            }

            $member = $this->is_edit_mode
                ? $this->userRepository->updateUserForGroup($this->member_id, $this->form, $this->form['meta'])
                : $this->userRepository->createUserForGroup($this->group_id, $this->form, $this->form['meta']);

            return response()->json(new UserForGroupResourceDetailed($member));

        }catch (InvalidUserInfoException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        }catch (Exception $exception) {
            Log::error($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'متاسفانه انجام فرایند درخواستی مشکلی بوجود آمد و عملیات ناموفق بود.',
            ], 400);
        }

    }

    private function prepare_form_data(Request $request): void {

        $request->merge([
            'firstname' => $request->firstname?:$request->first_name, // Convert to proper case
            'lastname' => $request->lastname?:$request->last_name, // Convert to proper case
            'status' => ucfirst(strtolower($request->status)), // Convert to proper case
            'gender' => ucfirst(strtolower($request->gender)), // Convert to proper case
        ]);

        if ($request->gender && !in_array($request->gender, UserGenderEnum::getKeys())) {
            throw new InvalidUserInfoException("جنسیت به درستی تعیین نشده است!");
        }

        $this->form['firstname'] = to_fa_letter($request->firstname);
        $this->form['lastname'] = to_fa_letter($request->lastname);
        $this->form['gender'] = $request->gender ? UserGenderEnum::fromKey($request->gender) : UserGenderEnum::Unknown();
        $this->form['status'] = UserStatusEnum::Pending();
        // $this->form['mobile'] = to_en_numeric($request->mobile);
        $this->form['nationality'] = $request->nationality ? strtoupper($request->nationality) : NULL;
        $this->form['father_name'] = to_fa_letter($request->father_name);
        $this->form['national_code'] = to_en_numeric($request->national_code);
        $this->form['shenasnameh_number'] = to_en_numeric($request->shenasnameh_number);
        $this->form['birth_date'] = gregorian_date($request->birth_date);
        $this->form['city_id'] = $request->city_id;
        $this->form['postal_code'] = to_en_numeric($request->postal_code);
        $this->form['address'] = to_fa_letter(to_fa_numeric($request->address));
        $this->form['meta'] = [
            'group_id' => $this->group_id,
            'role_id' => to_fa_letter($request->role_id),
        ];

    }

    private function validate_request(): Validator {

        return ValidatorFacade::make($this->form, [
            'firstname' => ['required', 'min:2', 'max:50'],
            'lastname' => ['required', 'min:2', 'max:50'],
            'gender' => ['required'],
            // 'mobile' => ['nullable', 'digits:11'],
            'nationality' => ['required', 'size:2'],
            'birth_date' => ['nullable', 'size:10'],
            'father_name' => ['nullable', 'max:50'],
            'shenasnameh_number' => ['nullable', 'max:10'],
            'city_id' => ['nullable', 'integer', 'exists:App\Models\City,id'],
            'postal_code' => ['nullable', 'digits:10'],
            'address' => ['nullable', 'max:500'],
            'meta.role_id' => ['nullable', 'integer', 'exists:App\Models\RoleInGroup,id'],
            'national_code' => [
                'required',
//                'unique:App\Models\User,national_code,' . $this->member_id,
                function ($attribute, $value, $fail) {
                    if ($this->form['nationality'] === 'IR') {
                        if (!$this->validate_national_code($value)) {
                            $fail("کدملی وارد شده معتبر نمی‌باشد.");
                        }
                    }
                },
            ],
        ], [
//            'mobile.digits' => 'شماره موبایل وارد شده نامعتبر است.',
            'national_code.unique' => 'کدملی وارد شده قبلا به ثبت رسیده است.',
            'city_id.exists' => 'شهر انتخاب شده معتبر نمی‌باشد.',
            'meta.role_id.exists' => 'نقش تعیین شده معتبر نمی‌باشد.',
        ]);

    }

}
