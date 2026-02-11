<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Subscription;
use Hafez\Waas\Repositories\Contracts\SubscriptionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class SubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function getAllSubscriptions(Request $request): LengthAwarePaginator
    {
        $query = Subscription::query();
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        return $query->paginate($request->get('per_page', 15));
    }

    public function getOrFailSubscriptionById(string $uuid): Subscription
    {
        return Subscription::findOrFail($uuid);
    }

    public function createSubscription(array $data): Subscription
    {
        return Subscription::create($data);
    }

    public function updateSubscription(string $uuid, array $data): Subscription
    {
        $subscription = $this->getOrFailSubscriptionById($uuid);
        $subscription->update($data);
        return $subscription->fresh();
    }

    public function deleteSubscription(string $uuid): void
    {
        $this->getOrFailSubscriptionById($uuid)->delete();
    }
}
