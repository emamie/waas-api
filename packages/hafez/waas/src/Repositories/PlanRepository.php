<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Plan;
use Hafez\Waas\Repositories\Contracts\PlanRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class PlanRepository implements PlanRepositoryInterface
{
    public function getAllPlans(Request $request): LengthAwarePaginator
    {
        $query = Plan::query();
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        return $query->paginate($request->get('per_page', 15));
    }

    public function getOrFailPlanById(string $uuid): Plan
    {
        return Plan::findOrFail($uuid);
    }

    public function createPlan(array $data): Plan
    {
        return Plan::create($data);
    }

    public function updatePlan(string $uuid, array $data): Plan
    {
        $plan = $this->getOrFailPlanById($uuid);
        $plan->update($data);
        return $plan->fresh();
    }

    public function deletePlan(string $uuid): void
    {
        $this->getOrFailPlanById($uuid)->delete();
    }
}
