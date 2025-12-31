<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupUser extends Pivot {

    protected $table = 'group_user';

    protected $casts = [
        'verified_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    //============     Relationships   ============
    public function role(): BelongsTo {
        return $this->belongsTo(RoleInGroup::class, 'role_id');
    }

}
