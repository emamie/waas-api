<?php

namespace Hafez\Shop\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Hafez\Shop\Enums\PaymentMethodEnum;
use Hafez\Shop\Enums\TransactionStatusEnum;

class Transaction extends Model
{
    use HasFactory, SoftDeletes, HasVersion4Uuids;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = config('shop.database.connection', 'pgsql');
    }

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'shop_transactions';

    protected $fillable = [
        'transaction_number',
        'order_id',
        'payment_method',
        'amount',
        'status',
        'transaction_reference',
        'gateway_response',
        'processed_at',
        'refunded_at',
        'refund_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'payment_method' => PaymentMethodEnum::class,
            'status' => TransactionStatusEnum::class,
            'amount' => 'decimal:2',
            'gateway_response' => 'array',
            'processed_at' => 'datetime',
            'refunded_at' => 'datetime',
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
            if (empty($model->transaction_number)) {
                $model->transaction_number = 'TXN-' . strtoupper(Str::random(8)) . '-' . time();
            }
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
