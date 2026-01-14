<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Hafez\Waas\Enums\CustomerTypeEnum;
use Hafez\Waas\Enums\CustomerStatusEnum;

class Customer extends Model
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
    protected $table = 'waas_customers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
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

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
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
            if (empty($model->membership_date)) {
                $model->membership_date = now();
            }
        });
    }

    /**
     * Get the province that owns the customer
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Province::class, 'province_id');
    }

    /**
     * Get the city that owns the customer
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(\App\Models\City::class, 'city_id');
    }

    /**
     * Get all tags for this customer
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(CustomerTag::class, 'waas_customer_tag', 'customer_id', 'tag_id')
            ->withTimestamps();
    }

    /**
     * Get all accounts for this customer
     */
    public function accounts(): HasMany
    {
        return $this->hasMany(CustomerAccount::class, 'customer_id');
    }

    /**
     * Get the default account
     */
    public function defaultAccount(): HasMany
    {
        return $this->hasMany(CustomerAccount::class, 'customer_id')
            ->where('is_default', true);
    }

    /**
     * Get all payments for this customer
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'customer_id');
    }

    /**
     * Scope for active customers
     */
    public function scopeActive($query)
    {
        return $query->where('status', CustomerStatusEnum::Active);
    }

    /**
     * Scope for inactive customers
     */
    public function scopeInactive($query)
    {
        return $query->where('status', CustomerStatusEnum::InActive);
    }

    /**
     * Scope for natural persons
     */
    public function scopeNatural($query)
    {
        return $query->where('type', CustomerTypeEnum::Natural);
    }

    /**
     * Scope for legal persons
     */
    public function scopeLegal($query)
    {
        return $query->where('type', CustomerTypeEnum::Legal);
    }

    /**
     * Check if customer is active
     */
    public function isActive(): bool
    {
        return $this->status === CustomerStatusEnum::Active;
    }

    /**
     * Check if customer is natural person
     */
    public function isNatural(): bool
    {
        return $this->type === CustomerTypeEnum::Natural;
    }

    /**
     * Check if customer is legal person
     */
    public function isLegal(): bool
    {
        return $this->type === CustomerTypeEnum::Legal;
    }
}

