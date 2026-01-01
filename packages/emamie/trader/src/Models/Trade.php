<?php

namespace Emamie\Trader\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Emamie\Trader\Enums\TradeStatusEnum;
use Emamie\Trader\Enums\TradeTypeEnum;
use Emamie\Trader\Models\Site;

class Trade extends Model
{
    use HasFactory, SoftDeletes, HasVersion4Uuids;

    /**
     * Create a new model instance.
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = config('trader.database.connection', 'pgsql');
    }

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
    protected $table = 'trader_trades';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'site_id',
        'user_id',
        'symbol',
        'type',
        'status',
        'quantity',
        'price',
        'total_amount',
        'fee',
        'notes',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'deleted_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => TradeTypeEnum::class,
            'status' => TradeStatusEnum::class,
            'quantity' => 'decimal:8',
            'price' => 'decimal:8',
            'total_amount' => 'decimal:8',
            'fee' => 'decimal:8',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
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
                $model->{$model->getKeyName()} = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    /**
     * Get the site that owns the trade
     */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    /**
     * Get the user that owns the trade
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(config('trader.user_model', 'App\Models\User'), 'user_id');
    }
}

