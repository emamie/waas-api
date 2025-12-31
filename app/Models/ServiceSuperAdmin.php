<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceSuperAdmin extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'description',
        'admin_id',
        'service_id',
        'channel_id',
        'created_by',
        'updated_by',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }
}