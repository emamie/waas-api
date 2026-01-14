<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PlanRepositoryInterface
{
    /**
     * Get all plans paginated
     */
    public function getAllPlans(Request $request): LengthAwarePaginator;

    /**
     * Get plan by ID
     */
    public function getPlanById(string $uuid): ?Plan;

    /**
     * Get plan by ID or fail
     */
    public function getOrFailPlanById(string $uuid): Plan;

    /**
     * Create a new plan
     */
    public function createPlan(array $planData): Plan;

    /**
     * Update plan
     */
    public function updatePlan(string $uuid, array $planData): Plan;

    /**
     * Delete plan (soft delete)
     */
    public function deletePlan(string $uuid): void;

    /**
     * Get plans by UUIDs
     */
    public function getPlansByUuids(array $uuids): Collection;
}
