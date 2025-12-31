<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @mixin \Eloquent */
class City extends Model {

    protected $table = 'cities';
    public $timestamps = false;

    //============     Relationships   ============
    public function province(): BelongsTo {
        return $this->belongsTo(Province::class);
    }

    public function members(): HasMany {
        return $this->hasMany(User::class);
    }

    //============     Scopes   ============
    public function scopeApplyFilters(Builder $query, array $filter=null): Builder {
        //$this->applyFilters();

        if (is_null($filter)) return $query;

        //Province
        if (isset($filter['province'])) {
            $query->whereIn('province_id', $filter['province']);
        }

        return $query;

    }

    public function scopeApplySort(Builder $query, string $sort_by=null, $random_seed=null): Builder {
        //$this->applySort();

        if (is_null($sort_by)) return $query->orderBy('id');

        if ($sort_by === 'random' && $random_seed) {
            return $query->inRandomOrder($random_seed);
        }

        if ($sort_by === 'title_asc') {
            return $query->orderBy('title', 'ASC');
        }

        if ($sort_by === 'title_desc') {
            return $query->orderBy('title', 'DESC');
        }

        return $query->orderBy('id');

    }

    public function scopeApplySearch(Builder $query, string $search_by=null, string $search_value=null): Builder {
        //$this->applySearch();

        if (is_null($search_by) || is_null($search_value)) return $query;

        $search_value = to_fa_letter($search_value);

        if ($search_by === 'title') {
            return $query->where('title', 'LIKE', "%{$search_value}%");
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
