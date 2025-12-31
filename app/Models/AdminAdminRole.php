<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminAdminRole extends Model
{
    use HasFactory;

    protected $table = 'admin_admin_role';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'description',
        'admin_id',
        'admin_role_id',
        'department_id',
        'language_code',
        'created_by',
        'updated_by',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function adminRole()
    {
        return $this->belongsTo(AdminRole::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}