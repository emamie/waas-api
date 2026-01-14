<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Support\Str;
use Hafez\Waas\Enums\ServerStatusEnum;
use Hafez\Waas\Enums\DatacenterEnum;

class Server extends Model
{
    use HasFactory, SoftDeletes, HasVersion4Uuids;

    /**
     * Disable auto-incrementing as UUIDs are not auto-incremented
     */
    public $incrementing = false;

    /**
     * Set the key type to 'string' since UUIDs are strings
     */
    protected $keyType = 'string';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'waas_servers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'server_name',
        'ip_address',
        'datacenter',
        'connection_key',
        'upload_file',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datacenter' => DatacenterEnum::class,
            'status' => ServerStatusEnum::class,
        ];
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Scope for active servers
     */
    public function scopeActive($query)
    {
        return $query->where('status', ServerStatusEnum::Active);
    }

    /**
     * Scope for inactive servers
     */
    public function scopeInactive($query)
    {
        return $query->where('status', ServerStatusEnum::InActive);
    }

    /**
     * Check if server is active
     */
    public function isActive(): bool
    {
        return $this->status === ServerStatusEnum::Active;
    }
}
