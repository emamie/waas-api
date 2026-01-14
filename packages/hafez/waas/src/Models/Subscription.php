<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Hafez\Waas\Enums\SubscriptionDurationEnum;
use Hafez\Waas\Enums\PaymentStatusEnum;

class Subscription extends Model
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
    protected $table = 'waas_subscriptions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'customer_id',
        'plan_id',
        'duration_days',
        'site_id',
        'start_date',
        'end_date',
        'amount',
        'payment_status',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'amount' => 'decimal:2',
            'payment_status' => PaymentStatusEnum::class,
            'is_active' => 'boolean',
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
            
            // Set start_date to today if not provided
            if (empty($model->start_date)) {
                $model->start_date = Carbon::now()->format('Y-m-d');
            }
            
            // Calculate end_date based on start_date and duration_days
            if ($model->start_date && $model->duration_days && empty($model->end_date)) {
                $model->end_date = Carbon::parse($model->start_date)
                    ->addDays($model->duration_days)
                    ->format('Y-m-d');
            }
        });

        static::updating(function ($model) {
            // Set start_date to today if it's null or empty
            if (is_null($model->start_date) || $model->start_date === '' || $model->start_date === '0000-00-00') {
                $model->start_date = Carbon::now()->format('Y-m-d');
            }
            
            // Calculate end_date based on start_date and duration_days
            // Always recalculate if start_date or duration_days changed, or if end_date is empty/null
            if ($model->start_date && $model->duration_days) {
                $needsRecalculation = $model->isDirty(['start_date', 'duration_days']) 
                    || is_null($model->end_date) 
                    || $model->end_date === '' 
                    || $model->end_date === '0000-00-00';
                    
                if ($needsRecalculation) {
                    $model->end_date = Carbon::parse($model->start_date)
                        ->addDays($model->duration_days)
                        ->format('Y-m-d');
                }
            }
        });
    }

    /**
     * Get the customer that owns the subscription
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the plan for this subscription
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    /**
     * Get the site for this subscription
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    /**
     * Get all payments for this subscription
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'subscription_id');
    }

    /**
     * Scope for active subscriptions
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for inactive subscriptions
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope for paid subscriptions
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', PaymentStatusEnum::Paid);
    }

    /**
     * Check if subscription is active
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Get duration enum value
     */
    public function getDurationEnumAttribute()
    {
        return SubscriptionDurationEnum::coerce($this->duration_days);
    }
}
