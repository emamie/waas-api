<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface SubscriptionRepositoryInterface
{
    /**
     * Get all subscriptions paginated
     */
    public function getAllSubscriptions(Request $request): LengthAwarePaginator;

    /**
     * Get subscription by ID
     */
    public function getSubscriptionById(string $uuid): ?Subscription;

    /**
     * Get subscription by ID or fail
     */
    public function getOrFailSubscriptionById(string $uuid): Subscription;

    /**
     * Create a new subscription
     */
    public function createSubscription(array $subscriptionData): Subscription;

    /**
     * Update subscription
     */
    public function updateSubscription(string $uuid, array $subscriptionData): Subscription;

    /**
     * Delete subscription (soft delete)
     */
    public function deleteSubscription(string $uuid): void;

    /**
     * Get subscriptions by UUIDs
     */
    public function getSubscriptionsByUuids(array $uuids): Collection;

    /**
     * Get subscriptions by customer ID
     */
    public function getSubscriptionsByCustomerId(string $customerId): Collection;

    /**
     * Get subscriptions by site ID
     */
    public function getSubscriptionsBySiteId(string $siteId): Collection;
}
