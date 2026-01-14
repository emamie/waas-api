<?php

namespace Hafez\Waas\Repositories;

use Hafez\Waas\Models\Plan;
use Hafez\Waas\Repositories\Contracts\PlanRepositoryInterface;
use Hafez\Waas\Enums\PlanStatusEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class PlanRepository implements PlanRepositoryInterface
{
    /**
     * Get all plans paginated
     */
    public function getAllPlans(Request $request): LengthAwarePaginator
    {
        $query = Plan::query();

        // Apply filters
        if ($request->filled('status')) {
            $statusValue = (int) $request->status;
            $status = PlanStatusEnum::coerce($statusValue);
            if ($status) {
                $query->where('status', $status->value);
            }
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('title', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('plan_name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        if ($request->filled('plan_name')) {
            $query->where('plan_name', 'ILIKE', '%' . $request->plan_name . '%');
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get plan by ID
     */
    public function getPlanById(string $uuid): ?Plan
    {
        return Plan::find($uuid);
    }

    /**
     * Get plan by ID or fail
     */
    public function getOrFailPlanById(string $uuid): Plan
    {
        return Plan::findOrFail($uuid);
    }

    /**
     * Create a new plan
     */
    public function createPlan(array $planData): Plan
    {
        DB::beginTransaction();

        try {
            $plan = Plan::create($planData);

            DB::commit();
            return $plan->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update plan
     */
    public function updatePlan(string $uuid, array $planData): Plan
    {
        DB::beginTransaction();

        try {
            $plan = $this->getOrFailPlanById($uuid);
            $plan->update($planData);

            DB::commit();
            return $plan->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete plan (soft delete)
     */
    public function deletePlan(string $uuid): void
    {
        $plan = $this->getOrFailPlanById($uuid);
        $plan->delete();
    }

    /**
     * Get plans by UUIDs
     */
    public function getPlansByUuids(array $uuids): Collection
    {
        return Plan::whereIn('id', $uuids)->get();
    }
}
