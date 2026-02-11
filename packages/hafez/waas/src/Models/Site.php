<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Site extends Model
{
    use HasVersion4Uuids;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'waas_sites';

    protected $fillable = ['customer_id', 'subscription_id', 'domain', 'status', 'server_id'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
