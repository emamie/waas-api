<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CustomerAccount extends Model
{
    use HasVersion4Uuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'waas_customer_accounts';

    protected $fillable = [
        'customer_id',
        'account_number',
        'account_type',
        'bank_name',
        'iban',
        'card_number',
        'is_default',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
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

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
