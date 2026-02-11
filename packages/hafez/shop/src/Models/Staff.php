<?php

namespace Hafez\Shop\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Hafez\Shop\Enums\StaffStatusEnum;

class Staff extends Model
{
    use HasFactory, SoftDeletes, HasVersion4Uuids;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = config('shop.database.connection', 'pgsql');
    }

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'shop_staff';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'role_id',
        'hourly_rate',
        'status',
        'hire_date',
        'termination_date',
        'employee_id',
        'address',
        'emergency_contact',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => StaffStatusEnum::class,
            'hourly_rate' => 'decimal:2',
            'hire_date' => 'date',
            'termination_date' => 'date',
            'emergency_contact' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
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

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function timecards(): HasMany
    {
        return $this->hasMany(Timecard::class, 'staff_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'staff_id');
    }
}
