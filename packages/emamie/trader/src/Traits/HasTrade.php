<?php

namespace Emamie\Trader\Traits;

use Emamie\Trader\Models\Trade;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasTrade
{
    /**
     * Get all trades for this model
     */
    public function trades(): HasMany
    {
        return $this->hasMany(Trade::class, 'user_id');
    }

    /**
     * Get active trades
     */
    public function activeTrades(): HasMany
    {
        return $this->trades()->where('status', 2); // Active status
    }

    /**
     * Get completed trades
     */
    public function completedTrades(): HasMany
    {
        return $this->trades()->where('status', 3); // Completed status
    }
}

