<?php

namespace Hafez\Waas\Models;

use Hafez\Waas\Enums\CustomerStatusEnum;
use Hafez\Waas\Enums\CustomerTypeEnum;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Customer extends Model
{
    use HasVersion4Uuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'waas_customers';

    protected $fillable = [
        'type',
        'description',
        'firstname',
        'lastname',
        'business_name',
        'display_name',
        'mobile',
        'authentication_methods',
        'access_levels',
        'password',
        'profile_image',
        'national_code',
        'economic_code',
        'birth_certificate_number',
        'country',
        'province_id',
        'city_id',
        'address',
        'postal_code',
        'phone',
        'email',
        'website',
        'birth_date',
        'membership_date',
        'status',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'type' => CustomerTypeEnum::class,
            'status' => CustomerStatusEnum::class,
            'password' => 'hashed',
            'authentication_methods' => 'array',
            'access_levels' => 'array',
            'birth_date' => 'date',
            'membership_date' => 'date',
            'province_id' => 'integer',
            'city_id' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
            if (empty($model->membership_date)) {
                $model->membership_date = now();
            }
        });
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(CustomerTag::class, 'waas_customer_tag_pivot', 'customer_id', 'tag_id');
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(CustomerAccount::class, 'customer_id');
    }
}
