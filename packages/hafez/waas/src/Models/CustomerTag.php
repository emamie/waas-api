<?php

namespace Hafez\Waas\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CustomerTag extends Model
{
    use HasVersion4Uuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'waas_customer_tags';

    protected $fillable = ['name', 'slug', 'color', 'description'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'waas_customer_tag_pivot', 'tag_id', 'customer_id');
    }
}
