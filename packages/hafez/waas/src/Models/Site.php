<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Hafez\Waas\Enums\SiteStatusEnum;

class Site extends Model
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
    protected $table = 'waas_sites';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'site_title',
        'subdomain',
        'domain',
        'customer_id',
        'subscription_id',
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
            'status' => SiteStatusEnum::class,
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
     * Get the customer that owns the site
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the subscription for this site
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }

    /**
     * Scope for active sites
     */
    public function scopeActive($query)
    {
        return $query->where('status', SiteStatusEnum::Active);
    }

    /**
     * Scope for under construction sites
     */
    public function scopeUnderConstruction($query)
    {
        return $query->where('status', SiteStatusEnum::UnderConstruction);
    }

    /**
     * Scope for suspended sites
     */
    public function scopeSuspended($query)
    {
        return $query->where('status', SiteStatusEnum::Suspended);
    }

    /**
     * Check if site is active
     */
    public function isActive(): bool
    {
        return $this->status === SiteStatusEnum::Active;
    }
}
