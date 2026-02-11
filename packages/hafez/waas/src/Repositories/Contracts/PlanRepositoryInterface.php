<?php

namespace Hafez\Waas\Repositories\Contracts;

use Hafez\Waas\Models\Plan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface PlanRepositoryInterface
{
    public function getAllPlans(Request $request): LengthAwarePaginator;

    public function getOrFailPlanById(string $uuid): Plan;

    public function createPlan(array $data): Plan;

    public function updatePlan(string $uuid, array $data): Plan;

    public function deletePlan(string $uuid): void;
}
