<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** @mixin \Eloquent */
class RoleInGroup extends Model {

    protected $guarded = ['id'];
    protected $table = "roles_in_group";
    public $timestamps = false;
    protected $casts = [
        'is_active' => 'boolean',
    ];

    //============     Relations   ============
    public function members(): BelongsToMany {
        //i.e: عضوهایی که با این نقش عضو یک گروه هستند
        return $this->belongsToMany(User::class, 'group_user', 'role_id')
            ->whereNull('group_user.deleted_at');
    }

    //============     Scopes   ============
    public function scopeActive(Builder $query): Builder {
        //$this->active();
        return $query->where('is_active', true);
    }

    public function scopeDefaultOrder(Builder $query): Builder {
        //$this->defaultOrder();
        return $query->orderByRaw("CASE WHEN `is_active` = 1 THEN 1 ELSE 2 END")->orderBy('order_index');
    }

    public function scopeApplyFilters(Builder $query, array $filter=null): Builder {
        //$this->applyFilters();

        if (is_null($filter)) return $query;

        //is_active
        if (isset($filter['is_active'])) {
            $query->whereIn('is_active', $filter['is_active']);
        }

        //has_member
        if (isset($filter['has_member'])) {
            if ($filter['has_member']) $query->whereHas('members');
            else $query->whereDoesntHave('members');
        }

        return $query;

    }

    public function scopeApplySort(Builder $query, string $sort_by=null, $random_seed=null): Builder {
        //$this->applySort();

        if ($sort_by === 'random' && $random_seed) {
            return $query->inRandomOrder($random_seed);
        }

        if ($sort_by === 'title_asc') {
            return $query->orderBy('title', 'ASC');
        }

        if ($sort_by === 'title_desc') {
            return $query->orderBy('title', 'DESC');
        }

        if ($sort_by === 'status_asc') {
            return $query->orderBy('is_active', 'ASC');
        }

        if ($sort_by === 'status_desc') {
            return $query->orderBy('is_active', 'DESC');
        }

        if ($sort_by === 'order_index_asc') {
            return $query->orderBy('order_index', 'ASC');
        }

        if ($sort_by === 'order_index_desc') {
            return $query->orderBy('order_index', 'DESC');
        }

        if ($sort_by === 'members_count_asc') {
            return $query->withCount('members')->orderBy('members_count', 'ASC');
        }

        if ($sort_by === 'members_count_desc') {
            return $query->withCount('members')->orderBy('members_count', 'DESC');
        }

        return $query->defaultOrder();

    }

    public function scopeFilterSort(Builder $query, Request $request): Builder {
        //$this->filterSort()
        return $query
            ->applyFilters($request->filter)
            ->applySort($request->sort_by, $request->random_seed);
    }

}
