<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** @mixin \Eloquent */
class AdminLogin extends Model {

    protected $guarded = ['id'];
    protected $table = "admin_logins";

    protected $fillable = [
        'iam_id',
        'admin_id',
        'login_type',
        'ip_address',
    ];

    protected $casts = [
        'scope' => 'array',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
