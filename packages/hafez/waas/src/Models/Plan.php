<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Support\Str;
use Hafez\Waas\Enums\PlanStatusEnum;

class Plan extends Model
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
    protected $table = 'waas_plans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'plan_name',
        'plan_logo',
        'price_30_days',
        'price_90_days',
        'price_180_days',
        'price_365_days',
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
            'status' => PlanStatusEnum::class,
            'price_30_days' => 'decimal:2',
            'price_90_days' => 'decimal:2',
            'price_180_days' => 'decimal:2',
            'price_365_days' => 'decimal:2',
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
     * Scope for active plans
     */
    public function scopeActive($query)
    {
        return $query->where('status', PlanStatusEnum::Active);
    }

    /**
     * Scope for inactive plans
     */
    public function scopeInactive($query)
    {
        return $query->where('status', PlanStatusEnum::InActive);
    }
}
