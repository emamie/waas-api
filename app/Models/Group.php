<?php

namespace App\Models;

use App\Enums\GroupTypeEnum;
use Illuminate\Http\Request;
use App\Enums\GroupStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** @mixin \Eloquent */
class Group extends Model {

    use HasFactory;

    protected $table = 'groups';
    protected $guarded = ['id'];
    protected $casts = [
        'type' => GroupTypeEnum::class,
        'status' => GroupStatusEnum::class,
    ];

    //============     Relationships   ============
    public function owner(): BelongsTo {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): BelongsToMany {
        return $this->belongsToMany(User::class)
            ->whereNull('group_user.deleted_at');
    }

    public function members_with_trashed(): BelongsToMany {
        //i.e: اعضایی که عضو این گروه هستند (یا قبلا بوده‌اند).
        return $this->belongsToMany(User::class);
    }

    public function members_with_pivot(): BelongsToMany {
        return $this->belongsToMany(User::class)
            ->using(GroupUser::class)
            ->withPivot(['role_id', 'verified_at', 'verified_by', 'deleted_at'])
            ->whereNull('group_user.deleted_at');
    }

    public function members_with_trashed_with_pivot(): BelongsToMany {
        //i.e: اعضایی که عضو این گروه هستند (یا قبلا بوده‌اند).
        return $this->belongsToMany(User::class)
            ->using(GroupUser::class)
            ->withPivot(['role_id', 'verified_at', 'verified_by', 'deleted_at']);
    }

    //============     Scopes   ============
    public function scopeActive(Builder $query): Builder {
        //$this->active();
        return $query->where('status', GroupStatusEnum::Active());
    }

    public function scopeApplyFilters(Builder $query, array $filter=null): Builder {
        //$this->applyFilters();

        if (is_null($filter)) return $query;

        //Owner
        if (isset($filter['owner'])) {
            $query->whereIn('owner_id', $filter['owner']);
        }

        //Type
        if (isset($filter['type'])) {
            $filtered_type = collect($filter['type'])
                ->map(fn($type) => GroupTypeEnum::coerce($type)?->value)
                ->toArray();
            $query->whereIn('type', $filtered_type);
        }

        //Status
        if (isset($filter['status'])) {
            $filtered_status = collect($filter['status'])
                ->map(fn($status) => GroupStatusEnum::coerce($status)?->value)
                ->toArray();
            $query->whereIn('status', $filtered_status);
        }

        return $query;

    }

    public function scopeApplySort(Builder $query, string $sort_by=null, $random_seed=null): Builder {
        //$this->applySort();

        if (is_null($sort_by)) return $query->latest('updated_at');

        if ($sort_by === 'random' && $random_seed) {
            return $query->inRandomOrder($random_seed);
        }

        if ($sort_by === 'title_asc') {
            return $query->orderBy('title', 'ASC');
        }

        if ($sort_by === 'title_desc') {
            return $query->orderBy('title', 'DESC');
        }

        if ($sort_by === 'owner_asc') {
            return $query->orderBy('owner_id', 'ASC');
        }

        if ($sort_by === 'owner_desc') {
            return $query->orderBy('owner_id', 'DESC');
        }

        if ($sort_by === 'type_asc') {
            return $query->orderBy('type', 'ASC');
        }

        if ($sort_by === 'type_desc') {
            return $query->orderBy('type', 'DESC');
        }

        if ($sort_by === 'status_asc') {
            return $query->orderBy('status', 'ASC');
        }

        if ($sort_by === 'status_desc') {
            return $query->orderBy('status', 'DESC');
        }

        if ($sort_by === 'members_count_asc') {
            return $query->withCount('members')->orderBy('members_count', 'ASC');
        }

        if ($sort_by === 'members_count_desc') {
            return $query->withCount('members')->orderBy('members_count', 'DESC');
        }

        if ($sort_by === 'created_at_asc') {
            return $query->oldest();
        }

        if ($sort_by === 'created_at_desc') {
            return $query->latest();
        }

        if ($sort_by === 'updated_at_asc') {
            return $query->oldest('updated_at');
        }

        if ($sort_by === 'updated_at_desc') {
            return $query->latest('updated_at');
        }

        return $query->latest('updated_at');

    }

    public function scopeApplySearch(Builder $query, string $search_by=null, string $search_value=null): Builder {
        //$this->applySearch();

        if (is_null($search_by) || is_null($search_value)) return $query;

        $search_value = to_fa_letter($search_value);

        if ($search_by === 'title') {
            return $query->where('title', 'LIKE', "%{$search_value}%");
        }

        if ($search_by === 'owner_lastname') {
            return $query->whereHas('owner', fn($pq) => $pq->where('lastname', 'LIKE', "%{$search_value}%"));
        }

        if ($search_by === 'owner_mobile') {
            return $query->whereHas('owner', fn($pq) => $pq->where('mobile', $search_value));
        }

        if ($search_by === 'owner_national_code') {
            return $query->whereHas('owner', fn($pq) => $pq->where('national_code', $search_value));
        }

        return $query;

    }

    public function scopeFilterSearchSort(Builder $query, Request $request): Builder {
        //$this->filterSearchSort()
        return $query
            ->when($request->filter, fn($q) => $q->applyFilters($request->filter))
            ->when($request->search_by, fn($q) => $q->applySearch($request->search_by, $request->search_value))
            ->applySort($request->sort_by, $request->random_seed);
    }

}
