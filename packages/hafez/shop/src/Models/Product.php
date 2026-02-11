<?php

namespace Hafez\Shop\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes, HasVersion4Uuids;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = config('shop.database.connection', 'pgsql');
    }

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'shop_products';

    protected $fillable = [
        'name',
        'description',
        'sku',
        'category_id',
        'unit_id',
        'tax_rate',
        'image_url',
        'track_inventory',
    ];

    protected function casts(): array
    {
        return [
            'tax_rate' => 'decimal:2',
            'track_inventory' => 'boolean',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function modifiers(): BelongsToMany
    {
        return $this->belongsToMany(
            Modifier::class,
            'shop_item_modifier_pivot',
            'product_id',
            'modifier_id'
        )->withPivot('is_required', 'sort_order')
          ->withTimestamps();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductTag::class,
            'shop_product_tag_pivot',
            'product_id',
            'product_tag_id'
        );
    }
}
