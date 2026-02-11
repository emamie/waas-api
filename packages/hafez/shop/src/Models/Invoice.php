<?php

namespace Hafez\Shop\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Hafez\Shop\Enums\InvoiceStatusEnum;

class Invoice extends Model
{
    use HasFactory, SoftDeletes, HasVersion4Uuids;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = config('shop.database.connection', 'pgsql');
    }

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'shop_invoices';

    protected $fillable = [
        'invoice_number',
        'order_id',
        'status',
        'due_date',
        'issued_at',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatusEnum::class,
            'due_date' => 'date',
            'issued_at' => 'datetime',
            'paid_at' => 'datetime',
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
            if (empty($model->invoice_number)) {
                $model->invoice_number = 'INV-' . strtoupper(Str::random(8)) . '-' . time();
            }
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
