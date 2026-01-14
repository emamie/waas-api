<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Hafez\Waas\Enums\PaymentMethodEnum;
use Hafez\Waas\Enums\PaymentStatusEnum;

class Payment extends Model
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
    protected $table = 'waas_payments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'subscription_id',
        'customer_id',
        'payment_method',
        'amount',
        'status',
        'transaction_ref',
        'gateway_response',
        'paid_at',
        'description',
        'payment_data',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_method' => PaymentMethodEnum::class,
            'status' => PaymentStatusEnum::class,
            'gateway_response' => 'array',
            'payment_data' => 'array',
            'paid_at' => 'datetime',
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
            
            // Auto-set customer_id from subscription if not provided
            if (empty($model->customer_id) && $model->subscription_id) {
                $subscription = Subscription::find($model->subscription_id);
                if ($subscription && $subscription->customer_id) {
                    $model->customer_id = $subscription->customer_id;
                }
            }
        });
    }

    /**
     * Get the subscription that owns the payment
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }

    /**
     * Get the customer that made the payment
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', PaymentStatusEnum::Pending);
    }

    /**
     * Scope for paid payments
     */
    public function scopePaid($query)
    {
        return $query->where('status', PaymentStatusEnum::Paid);
    }

    /**
     * Scope for failed payments
     */
    public function scopeFailed($query)
    {
        return $query->where('status', PaymentStatusEnum::Failed);
    }

    /**
     * Scope for refunded payments
     */
    public function scopeRefunded($query)
    {
        return $query->where('status', PaymentStatusEnum::Refunded);
    }

    /**
     * Scope for cash payments
     */
    public function scopeCash($query)
    {
        return $query->where('payment_method', PaymentMethodEnum::Cash);
    }

    /**
     * Scope for card to card payments
     */
    public function scopeCardToCard($query)
    {
        return $query->where('payment_method', PaymentMethodEnum::CardToCard);
    }

    /**
     * Scope for gateway payments
     */
    public function scopeGateway($query)
    {
        return $query->whereNotIn('payment_method', [
            PaymentMethodEnum::Cash,
            PaymentMethodEnum::CardToCard
        ]);
    }

    /**
     * Check if payment is paid
     */
    public function isPaid(): bool
    {
        return $this->status === PaymentStatusEnum::Paid;
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->status === PaymentStatusEnum::Pending;
    }

    /**
     * Check if payment is failed
     */
    public function isFailed(): bool
    {
        return $this->status === PaymentStatusEnum::Failed;
    }

    /**
     * Check if payment is refunded
     */
    public function isRefunded(): bool
    {
        return $this->status === PaymentStatusEnum::Refunded;
    }
}
