<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\UserGenderEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;
use \Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasApiTokens, HasVersion4Uuids, SoftDeletes;

    // Disable auto-incrementing as UUIDs are not auto-incremented
    public $incrementing = false;

    // Set the key type to 'string' since UUIDs are strings
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'firstname',
    //     'lastname',
    //     'mobile',
    // ];
    protected $guarded = ['id'];

    // Admin-specific fillable fields
    protected $fillable = [
        'firstname',
        'lastname',
        'mobile',
        'password',
        'is_active',
        'created_by',
        'updated_by',
        'user_type',
        'first_project',
        'noor_id',
        'gender',
        'status',
        'is_authenticated',
        'nationality',
        'father_name',
        'national_code',
        'shenasnameh_number',
        'birth_date',
        'city_id',
        'postal_code',
        'address',
        // - Admin Fields -
        // 'user_type',
        // 'scope',
        // 'iam_id',
        // 'username',
        // 'can_login_with_mobile',
        // 'can_login_with_username',
        // 'can_login_with_sso',
        
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The "booting" function of model
     *
     * @return void
     */
    public static function boot() {
        parent::boot();
        // Auto generate UUID when creating data User
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
                $model->noor_id = self::generateNewNoorId();
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mobile_verified_at' => 'datetime',
            'password' => 'hashed',
            'noor_id' => 'integer',
            'city_id' => 'integer',
            'birth_date' => 'date',
            'is_authenticated' => 'boolean',
            'gender' => UserGenderEnum::class,
            'status' => UserStatusEnum::class,
            // 'scope' => 'array',
            // 'can_login_with_mobile' => 'boolean',
            // 'can_login_with_username' => 'boolean',
            // 'can_login_with_sso' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->id;
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [
            // Here you will put claims for your JWT: ip, device, permissions
        ];
    }

    //============     Relationships   ============
    public function city(): BelongsTo {
        return $this->belongsTo(City::class);
    }

    public function groups(): BelongsToMany {
        //i.e: گروه‌هایی که کاربر عضو آن می‌باشد.
        return $this->belongsToMany(Group::class)
            ->using(GroupUser::class)
            ->whereNull('group_user.deleted_at');
    }

    public function groups_with_trashed() {
        //i.e: گروه‌هایی که کاربر عضو آن می‌باشد (یا قبلا بوده است).
        return $this->belongsToMany(Group::class);
    }

    public function groups_with_pivot(): BelongsToMany {
        return $this->belongsToMany(Group::class)
            ->using(GroupUser::class)
            ->withPivot(['role_id', 'verified_at', 'verified_by', 'deleted_at'])
            ->whereNull('group_user.deleted_at');
    }

    public function groups_with_trashed_with_pivot(): BelongsToMany {
        return $this->belongsToMany(Group::class)
            ->using(GroupUser::class)
            ->withPivot(['role_id', 'verified_at', 'verified_by', 'deleted_at']);
    }

    public function groups_with_owner_role(): HasMany {
        //i.e: گروه‌هایی که کاربر مالک آن می‌باشد.
        return $this->hasMany(Group::class, 'owner_id');
    }

    //============     Accessors   ============
    public function getFullNameAttribute(): string {
        //$this->full_name
        return $this->firstname . ' ' . $this->lastname;
    }

    public function getAgeAttribute(): ?int {
        //$this->age
        return $this->birth_date
            ? $this->birth_date->age
            : null;
    }

    public function getGroupIdsArrayAttribute(): array {
        //$this->group_ids_array
        return $this->groups()->pluck('groups.id')->toArray();
    }

    public function getIsConvertedAttribute(): bool {
        //$this->is_converted;
        //آیا کاربر عضو قدیمی نورالهدی بوده و از سامانه قبلی انتقال داده شده است یا خیر؟
        return ($this->noor_id>=10000) && ($this->noor_id<=644550);
    }

    public function getAgeGroupAttribute(): ?AgeGroup {
        //$this->age_group;
        if (!$this->age) return null;
        return AgeGroup::where('age_start', '<=', $this->age)->where('age_end', '>=', $this->age)->first();
    }

    //============     Scopes   ============
    public function scopeActive(Builder $query): Builder {
        //$this->active();
        return $query->where('status', UserStatusEnum::Active());
    }

    public function scopeConverted(Builder $query): Builder {
        //$this->converted();
        //حساب کاربرانی که مربوط به سامانه قبلی بوده و در فرایند انتقال به سامانه جدید انتقال داده شده‌اند.
        return $query->whereBetween('noor_id', [10000, 644550]);
    }

    public function scopeApplyFilters(Builder $query, array $filter=null): Builder {
        //$this->applyFilters();

        if (is_null($filter)) return $query;

        //Gender
        if (isset($filter['gender'])) {
            $query->where('gender', UserGenderEnum::coerce($filter['gender'])?->value);
        }

        //Status
        if (isset($filter['status'])) {
            $filtered_status = collect($filter['status'])
                ->map(fn($status) => UserStatusEnum::coerce($status)?->value)
                ->toArray();
            $query->whereIn('status', $filtered_status);
        }

        //IsAuthenticated
        if (isset($filter['is_authenticated'])) {
            $query->where('is_authenticated', filter_var($filter['is_authenticated'], FILTER_VALIDATE_BOOLEAN));
        }

        //User Type
        if (isset($filter['user_type'])) {
            $query->where('user_type', $filter['user_type']);
        }

        //Is Active
        if (isset($filter['is_active'])) {
            $query->where('is_active', filter_var($filter['is_active'], FILTER_VALIDATE_BOOLEAN));
        }

        //City
        if (isset($filter['city_id'])) {
            if (is_array($filter['city_id'])) {
                $query->whereIn('city_id', $filter['city_id']);
            } else {
                $query->where('city_id', $filter['city_id']);
            }
        }

        //Birth Date Range (for age filtering)
        if (isset($filter['birth_date_from'])) {
            $query->where('birth_date', '>=', $filter['birth_date_from']);
        }
        if (isset($filter['birth_date_to'])) {
            $query->where('birth_date', '<=', $filter['birth_date_to']);
        }

        //Created At Range
        if (isset($filter['created_at_from'])) {
            $query->where('created_at', '>=', $filter['created_at_from'] . ' 00:00:00');
        }
        if (isset($filter['created_at_to'])) {
            $query->where('created_at', '<=', $filter['created_at_to'] . ' 23:59:59');
        }

        //Noor ID Range
        if (isset($filter['noor_id_min'])) {
            $query->where('noor_id', '>=', $filter['noor_id_min']);
        }
        if (isset($filter['noor_id_max'])) {
            $query->where('noor_id', '<=', $filter['noor_id_max']);
        }

        //National Code
        if (isset($filter['national_code'])) {
            $query->where('national_code', $filter['national_code']);
        }

        //Firstname
        if (isset($filter['firstname'])) {
            $query->where('firstname', 'LIKE', '%' . $filter['firstname'] . '%');
        }

        //Lastname
        if (isset($filter['lastname'])) {
            $query->where('lastname', 'LIKE', '%' . $filter['lastname'] . '%');
        }

        //Mobile
        if (isset($filter['mobile'])) {
            $query->where('mobile', 'LIKE', '%' . $filter['mobile'] . '%');
        }

        //Shenasnameh Number
        if (isset($filter['shenasnameh_number'])) {
            $query->where('shenasnameh_number', 'LIKE', '%' . $filter['shenasnameh_number'] . '%');
        }

        //Search query (q) - searches in firstname, lastname, and mobile
        if (isset($filter['q']) && !empty($filter['q'])) {
            $searchTerm = $filter['q'];
            $query->where(function($q) use ($searchTerm) {
                $q->where('firstname', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('lastname', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('mobile', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        //Trash
        if (!empty($filter['with_trashed'])) {
            $query->withTrashed();
        }
        if (!empty($filter['only_trashed'])) {
            $query->onlyTrashed();
        }

        return $query;

    }

    public function scopeApplySort(Builder $query, string $sort_by=null, $random_seed=null): Builder {
        //$this->applySort();

        if (is_null($sort_by)) return $query->latest('updated_at');

        if ($sort_by === 'random' && $random_seed) {
            return $query->inRandomOrder($random_seed);
        }

        if ($sort_by === 'firstname_asc') {
            return $query->orderBy('firstname', 'ASC');
        }

        if ($sort_by === 'firstname_desc') {
            return $query->orderBy('firstname', 'DESC');
        }

        if ($sort_by === 'lastname_asc') {
            return $query->orderBy('lastname', 'ASC');
        }

        if ($sort_by === 'lastname_desc') {
            return $query->orderBy('lastname', 'DESC');
        }

        if ($sort_by === 'mobile_asc') {
            return $query->orderByRaw("CASE WHEN `mobile` IS NULL THEN 2 ELSE 1 END")->orderBy('mobile', 'ASC');
        }

        if ($sort_by === 'mobile_desc') {
            return $query->orderByRaw("CASE WHEN `mobile` IS NULL THEN 2 ELSE 1 END")->orderBy('mobile', 'DESC');
        }

        if ($sort_by === 'city_asc') {
            return $query->orderByRaw("CASE WHEN `city` IS NULL THEN 2 ELSE 1 END")->orderBy('city_id', 'ASC');
        }

        if ($sort_by === 'city_desc') {
            return $query->orderByRaw("CASE WHEN `city` IS NULL THEN 2 ELSE 1 END")->orderBy('city_id', 'DESC');
        }

        if ($sort_by === 'age_asc') {
            return $query->orderByRaw("CASE WHEN `birth_date` IS NULL THEN 2 ELSE 1 END")->orderBy('birth_date', 'DESC');
        }

        if ($sort_by === 'age_desc') {
            return $query->orderByRaw("CASE WHEN `birth_date` IS NULL THEN 2 ELSE 1 END")->orderBy('birth_date', 'ASC');
        }

        if ($sort_by === 'birth_date_asc') {
            return $query->orderByRaw("CASE WHEN `birth_date` IS NULL THEN 2 ELSE 1 END")->orderBy('birth_date', 'ASC');
        }

        if ($sort_by === 'birth_date_desc') {
            return $query->orderByRaw("CASE WHEN `birth_date` IS NULL THEN 2 ELSE 1 END")->orderBy('birth_date', 'DESC');
        }

        if ($sort_by === 'created_at_asc') {
            return $query->oldest();
        }

        if ($sort_by === 'created_at_desc') {
            return $query->latest();
        }

        if ($sort_by === 'updated_at_asc') {
            return $query->oldest('updated_at');
        }

        if ($sort_by === 'updated_at_desc') {
            return $query->latest('updated_at');
        }

        if ($sort_by === 'noor_id_asc') {
            return $query->orderByRaw("CASE WHEN `noor_id` IS NULL THEN 2 ELSE 1 END")->orderBy('noor_id', 'ASC');
        }

        if ($sort_by === 'noor_id_desc') {
            return $query->orderByRaw("CASE WHEN `noor_id` IS NULL THEN 2 ELSE 1 END")->orderBy('noor_id', 'DESC');
        }

        if ($sort_by === 'national_code_asc') {
            return $query->orderByRaw("CASE WHEN `national_code` IS NULL THEN 2 ELSE 1 END")->orderBy('national_code', 'ASC');
        }

        if ($sort_by === 'national_code_desc') {
            return $query->orderByRaw("CASE WHEN `national_code` IS NULL THEN 2 ELSE 1 END")->orderBy('national_code', 'DESC');
        }

        return $query->latest('updated_at');

    }

    // Admin-specific scopes
    public function scopeAdmins(Builder $query): Builder {
        return $query->where('user_type', 'admin');
    }


    public function scopeActiveAdmins(Builder $query): Builder {
        return $query->where('user_type', 'admin')->where('is_active', true);
    }

    public function scopeCanLoginWithMobile(Builder $query): Builder {
        return $query->where('can_login_with_mobile', true);
    }

    public function scopeCanLoginWithUsername(Builder $query): Builder {
        return $query->where('can_login_with_username', true);
    }

    public function scopeCanLoginWithSso(Builder $query): Builder {
        return $query->where('can_login_with_sso', true);
    }

    public function scopeFilterSearchSort(Builder $query, Request $request): Builder {
        //$this->filterSearchSort()
        return $query
            ->when($request->filter, fn($q) => $q->applyFilters($request->filter))
            ->applySort($request->sort_by, $request->random_seed);
    }

    //============     Helpers   ============
    public function hasCommonGroupWithUser(?User $another_member): bool {
        if (!$another_member) return false;
        $current_member_group_ids_array = $this->group_ids_array;
        $another_member_group_ids_array = $another_member->group_ids_array;
        foreach ($current_member_group_ids_array as $id) {
            if (in_array($id, $another_member_group_ids_array)) return true;
        }
        return false;
    }

    public function isUserOfGroup(Group $group): bool {
        return in_array($group->id, $this->group_ids_array);
    }

    // Admin-specific helper methods
    public function isAdmin(): bool {
        return in_array($this->user_type, ['admin', 'super_admin']);
    }

    public function isActiveAdmin(): bool {
        return $this->isAdmin() && $this->is_active;
    }


    public static function generateNewNoorId(): string {
        $last_member = self::query()
            ->withTrashed()
            ->whereNotNull('noor_id')
            ->orderByDesc('noor_id')
            ->first(['noor_id']);
        return $last_member
            ?  (string)(((int)$last_member->noor_id) + 1)
            : "10001";
    }
}
