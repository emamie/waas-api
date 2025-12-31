<?php

namespace Emamie\Trader\Policies;

use Emamie\Trader\Models\Trade;
use Illuminate\Foundation\Auth\User;

class TradePolicy
{
    /**
     * Determine if the user can view any trades.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view the trade.
     */
    public function view(User $user, Trade $trade): bool
    {
        return $user->id === $trade->user_id;
    }

    /**
     * Determine if the user can create trades.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can update the trade.
     */
    public function update(User $user, Trade $trade): bool
    {
        return $user->id === $trade->user_id;
    }

    /**
     * Determine if the user can delete the trade.
     */
    public function delete(User $user, Trade $trade): bool
    {
        return $user->id === $trade->user_id;
    }
}

