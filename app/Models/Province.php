<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** @mixin \Eloquent */
class Province extends Model {

    protected $table = 'provinces';
    public $timestamps = false;

    //============     Relationships   ============
    public function cities(): HasMany {
        return $this->hasMany(City::class);
    }

}
