<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Subscription;
use Hafez\Waas\Repositories\Contracts\SubscriptionRepositoryInterface;
use Hafez\Waas\Enums\SubscriptionDurationEnum;
use Hafez\Waas\Enums\PaymentStatusEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class SubscriptionRepository implements SubscriptionRepositoryInterface
{
    /**
     * Get all subscriptions paginated
     */
    public function getAllSubscriptions(Request $request): LengthAwarePaginator
    {
        $query = Subscription::with(['customer', 'plan', 'site']);

        // Apply filters
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        if ($request->filled('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        if ($request->filled('duration_days')) {
            $durationValue = (int) $request->duration_days;
            $duration = SubscriptionDurationEnum::coerce($durationValue);
            if ($duration) {
                $query->where('duration_days', $duration->value);
            }
        }

        if ($request->filled('payment_status')) {
            $paymentStatusValue = (int) $request->payment_status;
            $paymentStatus = PaymentStatusEnum::coerce($paymentStatusValue);
            if ($paymentStatus) {
                $query->where('payment_status', $paymentStatus->value);
            }
        }

        if ($request->filled('is_active')) {
            $isActive = filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN);
            $query->where('is_active', $isActive);
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('title', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get subscription by ID
     */
    public function getSubscriptionById(string $uuid): ?Subscription
    {
        return Subscription::with(['customer', 'plan', 'site'])->find($uuid);
    }

    /**
     * Get subscription by ID or fail
     */
    public function getOrFailSubscriptionById(string $uuid): Subscription
    {
        return Subscription::with(['customer', 'plan', 'site'])->findOrFail($uuid);
    }

    /**
     * Create a new subscription
     */
    public function createSubscription(array $subscriptionData): Subscription
    {
        DB::beginTransaction();

        try {
            $subscription = Subscription::create($subscriptionData);

            // Update site's subscription_id if site_id is provided
            if (isset($subscriptionData['site_id']) && $subscriptionData['site_id']) {
                $site = \Hafez\Waas\Models\Site::find($subscriptionData['site_id']);
                if ($site) {
                    $site->update(['subscription_id' => $subscription->id]);
                }
            }

            DB::commit();
            return $subscription->fresh(['customer', 'plan', 'site']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update subscription
     */
    public function updateSubscription(string $uuid, array $subscriptionData): Subscription
    {
        DB::beginTransaction();

        try {
            $subscription = $this->getOrFailSubscriptionById($uuid);
            
            // If start_date is null or empty, set it to today
            if (isset($subscriptionData['start_date']) && (is_null($subscriptionData['start_date']) || $subscriptionData['start_date'] === '')) {
                $subscriptionData['start_date'] = Carbon::now()->format('Y-m-d');
            }
            
            // If end_date is null or empty, calculate it based on start_date and duration_days
            if (isset($subscriptionData['end_date']) && (is_null($subscriptionData['end_date']) || $subscriptionData['end_date'] === '')) {
                $startDate = $subscriptionData['start_date'] ?? $subscription->start_date ?? Carbon::now()->format('Y-m-d');
                $durationDays = $subscriptionData['duration_days'] ?? $subscription->duration_days;
                
                if ($startDate && $durationDays) {
                    $subscriptionData['end_date'] = Carbon::parse($startDate)
                        ->addDays($durationDays)
                        ->format('Y-m-d');
                }
            }
            
            $subscription->update($subscriptionData);

            // Update site's subscription_id if site_id is provided
            if (isset($subscriptionData['site_id']) && $subscriptionData['site_id']) {
                $site = \Hafez\Waas\Models\Site::find($subscriptionData['site_id']);
                if ($site) {
                    $site->update(['subscription_id' => $subscription->id]);
                }
            }

            DB::commit();
            return $subscription->fresh(['customer', 'plan', 'site']);
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete subscription (soft delete)
     */
    public function deleteSubscription(string $uuid): void
    {
        $subscription = $this->getOrFailSubscriptionById($uuid);
        $subscription->delete();
    }

    /**
     * Get subscriptions by UUIDs
     */
    public function getSubscriptionsByUuids(array $uuids): Collection
    {
        return Subscription::whereIn('id', $uuids)->get();
    }

    /**
     * Get subscriptions by customer ID
     */
    public function getSubscriptionsByCustomerId(string $customerId): Collection
    {
        return Subscription::where('customer_id', $customerId)->get();
    }

    /**
     * Get subscriptions by site ID
     */
    public function getSubscriptionsBySiteId(string $siteId): Collection
    {
        return Subscription::where('site_id', $siteId)->get();
    }
}
