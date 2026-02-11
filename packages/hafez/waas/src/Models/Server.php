<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Server extends Model
{
    use HasVersion4Uuids;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'waas_servers';

    protected $fillable = ['name', 'host', 'ip', 'status', 'configuration'];

    protected function casts(): array
    {
        return ['configuration' => 'array'];
    }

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
