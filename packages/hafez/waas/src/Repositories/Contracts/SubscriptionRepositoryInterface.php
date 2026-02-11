<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Subscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface SubscriptionRepositoryInterface
{
    public function getAllSubscriptions(Request $request): LengthAwarePaginator;

    public function getOrFailSubscriptionById(string $uuid): Subscription;

    public function createSubscription(array $data): Subscription;

    public function updateSubscription(string $uuid, array $data): Subscription;

    public function deleteSubscription(string $uuid): void;
}
