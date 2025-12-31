<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** @mixin \Eloquent */
class Admin extends Model {

    use HasFactory;

    // Point to users table instead of admins table
    protected $table = 'users';
    
    protected $keyType = 'string';
    public $incrementing = false;

    protected $hidden = [
        'password',
    ];

    protected $fillable = [
        'id',
        'iam_id',
        'username',
        'firstname',
        'lastname',
        'mobile',
        'scope',
        'password',
        'can_login_with_mobile',
        'can_login_with_username',
        'can_login_with_sso',
        'is_active',
        'created_by',
        'updated_by',
        'user_type',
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
    ];
    
    protected $casts = [
        'scope' => 'array',
        'can_login_with_mobile' => 'boolean',
        'can_login_with_username' => 'boolean',
        'can_login_with_sso' => 'boolean',
        'is_active' => 'boolean',
        'noor_id' => 'integer',
        'gender' => 'integer',
        'status' => 'integer',
        'is_authenticated' => 'boolean',
        'birth_date' => 'date',
        'city_id' => 'integer',
    ];

    /**
     * Boot the model and add global scope for admin users
     */
    protected static function boot()
    {
        parent::boot();
        
        // Global scope to only return admin users
        static::addGlobalScope('admin_users', function ($query) {
            $query->where('user_type', 'admin');
        });

        // Ensure user_type is set to 'admin' when creating
        static::creating(function ($model) {
            $model->user_type = 'admin';
        });
    }

    // Relationships
    public function adminRoles()
    {
        return $this->hasMany(AdminAdminRole::class, 'admin_id');
    }

    public function serviceSuperAdmins()
    {
        return $this->hasMany(ServiceSuperAdmin::class, 'admin_id');
    }

    public function adminLogins()
    {
        return $this->hasMany(AdminLogin::class, 'admin_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_user', 'user_id', 'group_id')
                    ->using(GroupUser::class)
                    ->whereNull('group_user.deleted_at');
    }

    // Admin-specific helper methods
    public function isAdmin(): bool {
        return in_array($this->user_type, ['admin', 'super_admin']);
    }

    public function isActiveAdmin(): bool {
        return $this->isAdmin() && $this->is_active;
    }

    // Accessors
    public function getFullNameAttribute(): string
    {
        return $this->firstname . ' ' . $this->lastname;
    }
}
