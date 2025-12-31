<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminRole extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'title',
        'description',
        'permissions',
        'created_by',
        'updated_by',
        'service_id',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function admins()
    {
        return $this->belongsToMany(Admin::class, 'admin_admin_role', 'admin_role_id', 'admin_id')
                    ->withPivot(['description', 'department_id', 'language_code', 'created_by', 'updated_by'])
                    ->withTimestamps();
    }
}